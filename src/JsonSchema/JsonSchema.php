<?php

declare(strict_types=1);

namespace Asika\PromptBuilder\JsonSchema;

/**
 * Builds the common subset of JSON Schema for the `json_schema` field of AI APIs.
 *
 * Every method returns a plain array. Add other keywords with the array union operator, for example
 * `JsonSchema::TYPE_STRING + ['description' => 'The title']`.
 */
class JsonSchema
{
    public const array TYPE_STRING = ['type' => 'string'];
    public const array TYPE_INTEGER = ['type' => 'integer'];
    public const array TYPE_NUMBER = ['type' => 'number'];
    public const array TYPE_BOOLEAN = ['type' => 'boolean'];
    public const array TYPE_NULL = ['type' => 'null'];

    public static function stringType(?string $description = null): array
    {
        return static::describe(self::TYPE_STRING, $description);
    }

    public static function integerType(?string $description = null): array
    {
        return static::describe(self::TYPE_INTEGER, $description);
    }

    public static function numberType(?string $description = null): array
    {
        return static::describe(self::TYPE_NUMBER, $description);
    }

    public static function booleanType(?string $description = null): array
    {
        return static::describe(self::TYPE_BOOLEAN, $description);
    }

    public static function nullType(?string $description = null): array
    {
        return static::describe(self::TYPE_NULL, $description);
    }

    /**
     * @param class-string<\UnitEnum>|array<\UnitEnum|string|int|float|bool|null> $cases
     *                                                                                   An enum class or a list of values. A backed enum gives its values, a pure
     *                                                                                   enum gives its names.
     */
    public static function enumType(string|array $cases): array
    {
        if (is_string($cases)) {
            if (!is_subclass_of($cases, \UnitEnum::class)) {
                throw new \InvalidArgumentException(sprintf('"%s" is not an enum class.', $cases));
            }

            $cases = $cases::cases();
        }

        $values = array_values(
            array_map(
                static fn(mixed $case) => match (true) {
                    $case instanceof \BackedEnum => $case->value,
                    $case instanceof \UnitEnum => $case->name,
                    default => $case,
                },
                $cases,
            ),
        );

        if ($values === []) {
            throw new \InvalidArgumentException('Enum cases cannot be empty.');
        }

        // Some APIs require the type, it can only be told if all values share one.
        $types = array_map(get_debug_type(...), $values)
            |> array_unique(...)
            |> array_values(...);
        $type = count($types) === 1
            ? match ($types[0]) {
                'string' => 'string',
                'int' => 'integer',
                default => null,
            }
        : null;

        return $type === null ? ['enum' => $values] : ['type' => $type, 'enum' => $values];
    }

    public static function arrayType(array $items): array
    {
        return [
            'type' => 'array',
            'items' => $items,
        ];
    }

    public static function scalarsType(string $type): array
    {
        return ['type' => $type];
    }

    /**
     * An object which accepts only the listed properties. Pass the properties as named arguments, or unpack an
     * array of `name => schema`. All are required unless wrapped by optional().
     */
    public static function objectType(array|OptionalWrapper ...$properties): array
    {
        return static::buildObject($properties, false);
    }

    /**
     * Same as objectType() but also accepts additional properties. Strict modes of AI APIs usually reject this.
     */
    public static function dynamicObjectType(array|OptionalWrapper ...$properties): array
    {
        return static::buildObject($properties, true);
    }

    /**
     * Accept any of the schemas. Plain types are merged to `{"type": [...]}`, others use `anyOf`.
     */
    public static function union(array ...$schemas): array
    {
        if ($schemas === []) {
            throw new \InvalidArgumentException('Union requires at least one schema.');
        }

        $schemas = array_values($schemas);

        $plain = array_all(
            $schemas,
            static fn(array $schema) => array_keys($schema) === ['type'] && is_string($schema['type']),
        );

        if (!$plain) {
            return ['anyOf' => $schemas];
        }

        return ['type' => array_column($schemas, 'type') |> array_unique(...) |> array_values(...)];
    }

    /**
     * Mark an object property as not required.
     */
    public static function optional(array $schema): OptionalWrapper
    {
        return new OptionalWrapper($schema);
    }

    protected static function describe(array $schema, ?string $description): array
    {
        return $description === null ? $schema : $schema + ['description' => $description];
    }

    /**
     * @param array<array|OptionalWrapper> $properties
     */
    protected static function buildObject(array $properties, bool $additionalProperties): array
    {
        $schemas = [];
        $required = [];

        foreach ($properties as $name => $schema) {
            if ($schema instanceof OptionalWrapper) {
                $schema = $schema->schema;
            } else {
                $required[] = (string) $name;
            }

            $schemas[$name] = $schema;
        }

        return [
            'type' => 'object',
            // An empty array would be encoded as a JSON array.
            'properties' => $schemas === [] ? new \stdClass() : $schemas,
            'required' => $required,
            'additionalProperties' => $additionalProperties,
        ];
    }
}

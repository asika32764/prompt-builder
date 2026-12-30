<?php

declare(strict_types=1);

namespace Asika\PromptBuilder\Tests;

use Asika\PromptBuilder\JsonSchema\JsonSchema;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

enum Color: string
{
    case Red = 'r';
    case Blue = 'b';
}

class JsonSchemaTest extends TestCase
{
    #[Test]
    public function objectRequiresAllButOptionalProperties(): void
    {
        self::assertSame(
            [
                'type' => 'object',
                'properties' => [
                    'title' => ['type' => 'string'],
                    'tags' => ['type' => 'array', 'items' => ['type' => 'string']],
                ],
                'required' => ['title'],
                'additionalProperties' => false,
            ],
            JsonSchema::objectType(
                title: JsonSchema::TYPE_STRING,
                tags: JsonSchema::optional(JsonSchema::arrayType(JsonSchema::TYPE_STRING)),
            ),
        );
        self::assertStringContainsString('"properties":{}', json_encode(JsonSchema::objectType()));
    }

    #[Test]
    public function describedScalarKeepsDescriptionInUnion(): void
    {
        $title = ['type' => 'string', 'description' => 'Title'];

        self::assertSame(JsonSchema::TYPE_STRING, JsonSchema::stringType());
        self::assertSame(
            ['anyOf' => [$title, ['type' => 'null']]],
            JsonSchema::union(JsonSchema::stringType('Title'), JsonSchema::nullType()),
        );
    }

    #[Test]
    public function enumTypeFollowsValues(): void
    {
        self::assertSame(['type' => 'string', 'enum' => ['r', 'b']], JsonSchema::enumType(Color::class));
        self::assertSame(['type' => 'integer', 'enum' => [1, 2]], JsonSchema::enumType([1, 2]));
        self::assertSame(['enum' => ['a', null]], JsonSchema::enumType(['a', null]));
    }

    #[Test]
    public function unionKeepsComplexSchemas(): void
    {
        self::assertSame(
            ['type' => ['string', 'null']],
            JsonSchema::union(JsonSchema::TYPE_STRING, JsonSchema::TYPE_NULL),
        );

        $list = JsonSchema::arrayType(JsonSchema::TYPE_STRING);

        self::assertSame(
            ['anyOf' => [$list, ['type' => 'null']]],
            JsonSchema::union($list, JsonSchema::TYPE_NULL),
        );
    }
}

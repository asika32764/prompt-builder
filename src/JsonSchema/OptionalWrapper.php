<?php

declare(strict_types=1);

namespace Asika\PromptBuilder\JsonSchema;

/**
 * Marks a property which is not required, see JsonSchema::optional().
 */
class OptionalWrapper
{
    public function __construct(public readonly array $schema) {}
}

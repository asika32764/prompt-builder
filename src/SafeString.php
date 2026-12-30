<?php

declare(strict_types=1);

namespace Asika\PromptBuilder;

/**
 * Text which is already safe to put into a prompt. Never wrap raw user input with it.
 *
 * Templates do not treat it specially, print it with `{!! !!}` in Edge.
 */
class SafeString implements \Stringable
{
    public function __construct(private readonly string $value) {}

    #[\Override]
    public function __toString(): string
    {
        return $this->value;
    }
}

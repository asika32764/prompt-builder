<?php

declare(strict_types=1);

namespace Asika\PromptBuilder\Edge;

use Asika\PromptBuilder\PromptBuilderInterface;
use Asika\PromptBuilder\PromptEscaper;
use Windwalker\Edge\Edge;
use Windwalker\Utilities\Wrapper\RawWrapper;

/**
 * Edge engine which escapes `{{ }}` for prompts rather than for HTML.
 */
class PromptEdge extends Edge
{
    #[\Override]
    public function escape(mixed $string): string
    {
        if ($string instanceof RawWrapper) {
            return $string->get();
        }

        // Already escaped by itself.
        if ($string instanceof PromptBuilderInterface) {
            return (string) $string;
        }

        return PromptEscaper::inline((string) $string, false);
    }
}

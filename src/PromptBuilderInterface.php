<?php

declare(strict_types=1);

namespace Asika\PromptBuilder;

/**
 * A prompt which can be printed.
 *
 * The output is used as is, without escaping it or replacing variables, so implementations must escape any
 * untrusted value by themselves.
 */
interface PromptBuilderInterface extends \Stringable {}

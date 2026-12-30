<?php

declare(strict_types=1);

namespace Asika\PromptBuilder;

/**
 * Assembles a Markdown prompt. Nothing is rendered, the output is plain text.
 *
 * The builder is immutable: every method returns a new instance, so always use the returned value.
 *
 * Text passed to heading(), line(), link(), list(), table() and the questions or instructions is trusted
 * Markdown. Pass untrusted values through bind(), safeUserInputBlock(), codeBlock() or selectOptions().
 */
class PromptBuilder implements PromptBuilderInterface
{
    /** @var list<\Closure(PromptBuilder): string>  Receives the builder being printed, for its bindings. */
    protected array $blocks = [];

    /** @var array<string, string> */
    protected array $bindings = [];

    /**
     * Bind untrusted values to `:name` variables. Values are escaped, the last value of a name wins and unbound
     * variables are kept as is. Use `\:name` to print a literal `:name`.
     *
     * @param string|array<string, string|\Stringable|int|float|null> $name
     */
    #[\NoDiscard]
    public function bind(string|array $name, string|\Stringable|int|float|null $value = null): static
    {
        $new = clone $this;

        foreach (is_array($name) ? $name : [$name => $value] as $key => $item) {
            $new->bindings[(string) $key] = (string) $item;
        }

        return $new;
    }

    #[\NoDiscard]
    public function heading(string|\Stringable $text, int $level = 2): static
    {
        if ($level < 1 || $level > 6) {
            throw new \InvalidArgumentException('Heading level must be between 1 and 6.');
        }

        return $this->addBlock(
            static fn(self $builder) => str_repeat('#', $level) . ' '
                . str_replace(["\r", "\n"], ' ', $builder->resolve($text)),
        );
    }

    #[\NoDiscard]
    public function heading1(string|\Stringable $text): static
    {
        return $this->heading($text, 1);
    }

    #[\NoDiscard]
    public function heading2(string|\Stringable $text): static
    {
        return $this->heading($text, 2);
    }

    #[\NoDiscard]
    public function heading3(string|\Stringable $text): static
    {
        return $this->heading($text, 3);
    }

    #[\NoDiscard]
    public function heading4(string|\Stringable $text): static
    {
        return $this->heading($text, 4);
    }

    #[\NoDiscard]
    public function heading5(string|\Stringable $text): static
    {
        return $this->heading($text, 5);
    }

    #[\NoDiscard]
    public function heading6(string|\Stringable $text): static
    {
        return $this->heading($text, 6);
    }

    /**
     * Add a paragraph of Markdown.
     */
    #[\NoDiscard]
    public function line(string|\Stringable $text): static
    {
        return $this->addBlock(static fn(self $builder) => $builder->resolve($text));
    }

    /**
     * Add a heading followed by the blocks built in the callback.
     *
     * The callback receives an empty builder and must return the built one. It shares the bindings of this builder,
     * its own bindings win inside the section.
     *
     * @param \Closure(PromptBuilder): PromptBuilder $callback
     *
     * @throws \LogicException If the callback does not return a builder.
     */
    #[\NoDiscard]
    public function section(string|\Stringable $title, \Closure $callback, int $level = 2): static
    {
        $sub = $callback(clone($this, ['blocks' => [], 'bindings' => []]));

        if (!$sub instanceof self) {
            throw new \LogicException('The section callback must return the builder it built.');
        }

        return $this->heading($title, $level)->addBlock(
            static fn(self $builder) => (string) clone($sub, ['bindings' => $sub->bindings + $builder->bindings]),
        );
    }

    /**
     * Pass the builder to a callback and return its result, to add blocks conditionally without breaking the chain.
     *
     * @param callable(static): static $callback
     */
    #[\NoDiscard]
    public function pipe(callable $callback): static
    {
        return $callback($this);
    }

    /**
     * Same as pipe(), but picks the callback by a condition. Returns this builder if there is nothing to run.
     *
     * @param callable(static): static        $callback  Runs if the condition is truthy.
     * @param (callable(static): static)|null $otherwise Runs if the condition is falsy.
     */
    #[\NoDiscard]
    public function pipeIf(mixed $condition, callable $callback, ?callable $otherwise = null): static
    {
        $callback = $condition ? $callback : $otherwise;

        return $callback === null ? $this : $this->pipe($callback);
    }

    #[\NoDiscard]
    public function link(string|\Stringable $text, string|\Stringable $url): static
    {
        return $this->addBlock(
            static fn(self $builder) => sprintf(
                '[%s](%s)',
                $builder->resolve($text),
                $builder->resolveUrl((string) $url),
            ),
        );
    }

    /**
     * Add a list. A nested array becomes a sub list, its string key is used as the parent item.
     *
     * @param array<int|string, string|\Stringable|int|float|array> $items
     */
    #[\NoDiscard]
    public function list(array $items, bool $ordered = false): static
    {
        return $this->addBlock(static fn(self $builder) => $builder->formatList($items, $ordered));
    }

    #[\NoDiscard]
    public function orderedList(array $items): static
    {
        return $this->list($items, true);
    }

    /**
     * @param array<array<int|string, string|\Stringable|int|float|null>> $rows
     * @param list<string>|null                                           $headers Default is keys of first row.
     */
    #[\NoDiscard]
    public function table(array $rows, ?array $headers = null): static
    {
        $headers ??= array_keys(array_first($rows) ?? []);

        if ($headers === []) {
            throw new \InvalidArgumentException('Table requires headers or at least one row.');
        }

        // Rows with string keys are matched by header name, lists are matched by position.
        $keys = $rows !== [] && !array_is_list(array_first($rows)) ? $headers : array_keys($headers);

        return $this->addBlock(
            static function (self $builder) use ($rows, $headers, $keys) {
                $lines = [
                    $builder->formatRow($headers),
                    $builder->formatRow(array_fill(0, count($headers), '---')),
                ];

                foreach ($rows as $row) {
                    $lines[] = $builder->formatRow(array_map(fn($key) => $row[$key] ?? '', $keys));
                }

                return implode("\n", $lines);
            },
        );
    }

    /**
     * Ask the model to choose from options and reply with JSON. Options may contain untrusted text.
     *
     * A list uses each item as the value, otherwise the array is `value => label`.
     *
     * @param array<int|string, string|\Stringable|int|float> $options
     * @param string|\Stringable|null                         $instruction Replaces the default reply instruction.
     */
    #[\NoDiscard]
    public function selectOptions(
        string|\Stringable $question,
        array $options,
        bool $multiple = false,
        string|\Stringable|null $instruction = null,
    ): static {
        if ($options === []) {
            throw new \InvalidArgumentException('Options cannot be empty.');
        }

        $isList = array_is_list($options);
        $items = [];

        foreach ($options as $key => $label) {
            $label = PromptEscaper::sanitize((string) $label);
            $value = $isList ? $label : PromptEscaper::sanitize((string) $key);

            $items[] = $value === $label ? ['value' => $value] : ['value' => $value, 'label' => $label];
        }

        $instruction ??= $multiple
            ? 'Choose one or more of the following options. Reply with JSON only, using the exact `value` strings, '
                . 'in this format: `{"selected": ["<value>"]}`'
            : 'Choose exactly one of the following options. Reply with JSON only, using the exact `value` string, '
                . 'in this format: `{"selected": "<value>"}`';

        $json = $this->encodeJson($items);

        return $this->addBlock(
            static fn(self $builder) => implode(
                "\n\n",
                [$builder->resolve($question), $builder->resolve($instruction), PromptEscaper::fence($json, 'json')],
            ),
        );
    }

    /**
     * Show the model an example of the JSON to reply. This is a plain example, not a JSON Schema.
     */
    #[\NoDiscard]
    public function jsonExample(
        mixed $example,
        string|\Stringable $instruction = 'Reply with JSON only, following the structure of this example:',
    ): static {
        $json = $this->encodeJson($example);

        return $this->addBlock(
            static fn(self $builder) => $builder->resolve($instruction) . "\n\n"
                . PromptEscaper::fence($json, 'json'),
        );
    }

    /**
     * Add untrusted content between boundaries. Variables inside it are not replaced.
     *
     * @see PromptEscaper::safeUserInputBlock()
     */
    #[\NoDiscard]
    public function safeUserInputBlock(
        string $label,
        string|\Stringable $content,
        string|int|null $boundaryId = null,
    ): static {
        $block = (string) PromptEscaper::safeUserInputBlock($label, $content, $boundaryId);

        return $this->addBlock(static fn() => $block);
    }

    #[\NoDiscard]
    public function codeBlock(string|\Stringable $code, string $language = ''): static
    {
        $block = (string) PromptEscaper::fence($code, $language);

        return $this->addBlock(static fn() => $block);
    }

    /**
     * Add trusted content as is, without replacing variables.
     */
    #[\NoDiscard]
    public function raw(string|\Stringable $content): static
    {
        return $this->addBlock(static fn() => (string) $content);
    }

    #[\Override]
    public function __toString(): string
    {
        $blocks = array_map(fn(\Closure $block) => $block($this), $this->blocks);

        return implode("\n\n", array_filter($blocks, fn(string $block) => $block !== ''));
    }

    /**
     * Return a copy of this builder with one more block.
     *
     * @param \Closure(PromptBuilder): string $block
     */
    #[\NoDiscard]
    protected function addBlock(\Closure $block): static
    {
        return clone($this, ['blocks' => [...$this->blocks, $block]]);
    }

    protected function resolve(string|\Stringable $text): string
    {
        // A builder has already resolved its own variables, resolving again would touch its untrusted content.
        if ($text instanceof PromptBuilderInterface || $text instanceof SafeString) {
            return (string) $text;
        }

        return (string) preg_replace_callback(
            PromptEscaper::VARIABLE_PATTERN,
            function (array $matches) {
                [$match, $backslash, $name] = $matches;

                if ($backslash !== '') {
                    return ':' . $name;
                }

                return isset($this->bindings[$name])
                    ? PromptEscaper::inline($this->bindings[$name], false)
                    : $match;
            },
            (string) $text,
        );
    }

    protected function resolveUrl(string $url): string
    {
        $url = (string) preg_replace_callback(
            PromptEscaper::VARIABLE_PATTERN,
            function (array $matches) {
                [$match, $backslash, $name] = $matches;

                if ($backslash !== '') {
                    return ':' . $name;
                }

                return isset($this->bindings[$name]) ? rawurlencode($this->bindings[$name]) : $match;
            },
            $url,
        );

        return (string) preg_replace_callback(
            '/[\x00-\x20\x7F()<>]/',
            fn(array $matches) => rawurlencode($matches[0]),
            $url,
        );
    }

    protected function formatList(array $items, bool $ordered, string $indent = ''): string
    {
        $lines = [];
        $number = 0;

        foreach ($items as $key => $item) {
            if (is_array($item)) {
                if (is_string($key)) {
                    $lines[] = $this->formatItem($key, $ordered, ++$number, $indent);
                }

                // Nested lists must start at the content column of the parent item.
                $width = $ordered ? strlen(max($number, 1) . '. ') : 2;
                $lines[] = $this->formatList($item, $ordered, $indent . str_repeat(' ', $width));

                continue;
            }

            $lines[] = $this->formatItem(
                $item instanceof \Stringable ? $item : (string) $item,
                $ordered,
                ++$number,
                $indent,
            );
        }

        return implode("\n", $lines);
    }

    protected function formatItem(string|\Stringable $text, bool $ordered, int $number, string $indent): string
    {
        $marker = $ordered ? $number . '. ' : '- ';
        $text = str_replace("\n", "\n" . $indent . str_repeat(' ', strlen($marker)), $this->resolve($text));

        return $indent . $marker . $text;
    }

    protected function formatRow(array $cells): string
    {
        $cells = array_map(
            function (mixed $cell) {
                $cell = $this->resolve($cell instanceof \Stringable ? $cell : (string) $cell);

                // Escape pipes which are not already escaped.
                $cell = (string) preg_replace('/(?<!\\\\)((?:\\\\\\\\)*)\|/', '$1\\|', $cell);

                return str_replace(["\r\n", "\r", "\n"], ' ', $cell);
            },
            $cells,
        );

        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function encodeJson(mixed $value): string
    {
        return json_encode(
            $value,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR,
        );
    }
}

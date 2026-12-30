---
name: php-prompt-builder
description: Build AI prompts in PHP with the asika/prompt-builder package, escaping untrusted input. Use when writing or reviewing PHP code that assembles LLM prompts, renders prompt templates, or builds JSON schemas for structured replies with PromptBuilder, PromptEscaper, PromptRenderer or JsonSchema.
---

# PHP AI Prompt Builder

`asika/prompt-builder` only builds text. Send it with the project's AI client.

## Install

Check the project's PHP version first. PHP 8.5+ uses `^0.2.0`, PHP 8.2 - 8.4 uses `^0.1.0`. This skill describes
`^0.2.0`; with another version, verify the API in `vendor/asika/prompt-builder/`.

```sh
composer require asika/prompt-builder
```

Templates also need `windwalker/renderer` and one engine: `windwalker/edge` (default), `illuminate/view`, `twig/twig`,
`mustache/mustache` or `league/plates`.

## Security Rules

Text passed to `heading()`, `line()`, `section()`, `link()`, `list()`, `table()`, `raw()` and all questions and
instructions is **trusted Markdown**. Never concatenate or interpolate user input into it.

| Untrusted value | Use |
| --- | --- |
| Short value in a sentence, list or table | `bind()` with a `:name` variable |
| Long or multiline text | `safeUserInputBlock()` |
| Code | `codeBlock()` |
| Option values and labels | `selectOptions()` |

This reduces prompt injection risk but cannot prevent it. Validate replies in code, give the model only the data and
tools it needs, and require human confirmation for destructive or externally visible actions.

## PromptBuilder

The builder is immutable: chain calls or assign the result.

```php
use Asika\PromptBuilder\PromptBuilder;

$prompt = new PromptBuilder()
    ->heading('Task', 1)
    ->line('Classify the ticket sent by :user.')
    ->bind('user', $userName)
    ->safeUserInputBlock('ticket', $ticketBody)
    ->selectOptions('Which category?', ['bug' => 'Bug report', 'billing' => 'Billing']);

$text = (string) $prompt;
```

| Method | Notes |
| --- | --- |
| `heading($text, $level = 2)`, `heading1()` - `heading6()` | Markdown heading |
| `line($text)`, `raw($content)` | `raw()` does not replace `:variables` |
| `section($title, $callback, $level = 2)` | The callback receives an empty builder and must return the built one |
| `pipe($callback)`, `pipeIf($condition, $callback, $otherwise = null)` | Callbacks must return a builder |
| `list($items)`, `orderedList($items)` | A nested array is a sub list, a string key is its parent item |
| `table($rows, $headers = null)` | Headers default to the keys of the first row |
| `link($text, $url)` | Bound values in the URL are URL encoded |
| `selectOptions($question, $options, multiple: false, instruction: null)` | A list (keys `0, 1, 2...`) uses items as values |
| `jsonExample($data)` | Shows the expected reply shape |
| `bind($name, $value)` or `bind([...])` | `\:name` prints a literal `:name` |
| `safeUserInputBlock($label, $content)` | Keep the default content hash boundary, it keeps prompt caches valid |
| `codeBlock($code, $language)` | The fence cannot be closed by the content |

Type hint `PromptBuilderInterface` where only the printed prompt is needed. Own implementations must escape untrusted
values themselves.

## PromptRenderer

```php
use Asika\PromptBuilder\PromptRenderer;

$renderer = new PromptRenderer(__DIR__ . '/prompts', ['cache_path' => __DIR__ . '/cache']);

echo $renderer->render('ticket.classify', ['user' => $userName, 'ticket' => $ticketBody]);
```

`prompts/ticket/classify.edge.php`:

```
Classify the ticket sent by {{ $user }}.

{!! $escaper->safeUserInputBlock('ticket', $ticket) !!}
```

- `{{ }}` escapes for prompts and prints a `PromptBuilderInterface` as is.
- `{!! !!}` prints as is. Use it only for trusted content and the `SafeString` of `$escaper->safeUserInputBlock()` or
  `$escaper->fence()`.
- Other engines injected with the `renderer:` argument keep their own (usually HTML) escaping. Set them up to escape for
  prompts, or print raw and escape with `$escaper`. See the
  [README](https://github.com/asika32764/prompt-builder#print-safestring-with--).

## JsonSchema

Returns plain arrays for the `json_schema` option of AI APIs. It does not validate data.

```php
use Asika\PromptBuilder\JsonSchema\JsonSchema;

$schema = JsonSchema::objectType(
    title: JsonSchema::stringType('Short title'),
    category: JsonSchema::enumType(['bug', 'billing']),
    tags: JsonSchema::arrayType(JsonSchema::TYPE_STRING),
    assignee: JsonSchema::union(JsonSchema::TYPE_STRING, JsonSchema::TYPE_NULL),
);
```

Also: `integerType()`, `numberType()`, `booleanType()`, `nullType()`, `dynamicObjectType()` and `optional()`.

Strict modes (like OpenAI `'strict' => true`) require all properties and no additional ones: use `union()` with
`TYPE_NULL` instead of `optional()`, and do not use `dynamicObjectType()`.

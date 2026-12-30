# Copilot Instructions

## Project summary

This is a small PHP library package (`asika/prompt-builder`) targeting PHP 8.2+ which builds AI prompts with escaping for untrusted input. Composer maps `Asika\PromptBuilder\` to `src/` and `Asika\PromptBuilder\Tests\` to `tests/`. There is no application framework or runtime entry point.

- `PromptBuilder` assembles Markdown; `PromptBuilderInterface` is the marker interface for DI.
- `PromptEscaper` escapes and spotlights untrusted input, returning `SafeString` for blocks.
- `PromptRenderer` renders templates with a Windwalker renderer, `EdgeRenderer` with `Edge\PromptEdge` by default.
- `JsonSchema\JsonSchema` builds OpenAI compatible JSON schemas.

## Setup and commands

Assume a Linux or macOS environment by default. Write filesystem paths with `/` and use POSIX shell commands unless the user specifies another environment.

But if you are on Windows, adjust the commands accordingly, for example using PowerShell or Git Bash.

Install dependencies with Composer:

```sh
composer install
```

Run the code-style check:

```sh
composer cs-check
```

Apply code-style fixes:

```sh
composer cs-fix
```

The finder in `.php-cs-fixer.dist.php` covers `src/` and `tests/`, excluding Edge and Blade templates.

Run the test suite (configured by `phpunit.dist.xml`):

```sh
vendor/bin/phpunit
```

Run one test class or file with:

```sh
vendor/bin/phpunit tests/PromptBuilderTest.php
```

There is no separate build command.

Release tooling is destructive and must be previewed first:

```sh
php bin/release.php patch --dry-run --from=0.1.0
```

The supported release targets are `major`, `minor`, `patch`, or an explicit version. `alpha`, `beta`, and `rc` set the corresponding suffix. `--from` is mandatory. Without `--dry-run`, the script writes `VERSION`, commits, tags, and pushes.

## Conventions

- Start PHP source files with `declare(strict_types=1);`.
- Use the existing PER Coding Style rules enforced by `.php-cs-fixer.dist.php`: short arrays, single-quoted strings, alphabetical imports, trailing commas in multiline arrays/arguments/parameters, and fully multiline method argument lists.
- Keep PSR-4 class placement aligned with `Asika\PromptBuilder\`; do not introduce an additional namespace or autoload mapping unless `composer.json` is updated.
- Write PHP 8.2 syntax only in `src/` and `tests/`. Do not use anything from PHP 8.3 or later, such as typed class constants, `#[\Override]`, `json_validate()`, property hooks, asymmetric visibility, `new Foo()->bar()` without parentheses (write `(new Foo())->bar()`), `array_find()`/`array_any()`, `mb_trim()`, or the pipe operator. `#[\NoDiscard]` is the exception, older versions ignore it. This also applies to README examples. `bin/` still uses newer syntax; do not copy its style.
- Keep `new_expression_parentheses` set to `['use_parentheses' => true]` in `.php-cs-fixer.dist.php`; the default removes the parentheses and breaks PHP 8.2.
- Passing tests on a newer PHP does not prove PHP 8.2 compatibility. `.github/workflows/tests.yml` runs the suite on 8.2 and later; locally, lint with a PHP 8.2 binary (`php -l`) when one is available.
- Keep maintenance utilities independent of Composer package dependencies unless the dependency is intentional: `bin/release.php` explicitly loads `bin/Console.php` instead of using Composer autoloading.
- Store PHPUnit tests in `tests/` and test templates in `tests/views/`.
- Pre-commit hooks can be enabled with `composer prepare-hooks` and removed with `composer remove-hooks`; the hook formats staged PHP files with `vendor/bin/php-cs-fixer` and restages them.

## Guidance document directory

Read the relevant document before working in its area.

| Task | Instructions | Docs |
| --- | --- | --- |
| Placing files and namespaces | [architecture](./instructions/architecture.instructions.md) | [package organization](./docs/php/organization.md) |
| Writing PHP | [PHP](./instructions/php.instructions.md) | [coding standards](./docs/php/coding-standards.md) |
| Code style | [code style](./instructions/cs.instructions.md) | [coding standards](./docs/php/coding-standards.md) |
| Testing | [testing](./instructions/test.instructions.md) | [PHPUnit](./docs/php/testing.md) |
| Code review | [review](./instructions/review.instructions.md) | [quality and review](./docs/php/code-review.md) |
| Quality expectations | [quality](./instructions/quality.instructions.md) | |
| Designing services | [services](./instructions/services.instructions.md) | [package organization](./docs/php/organization.md) |
| Working in a git worktree | [worktree](./instructions/worktree.instructions.md) | |
| Editing instructions or docs | [writing instructions](./instructions/instruction.instructions.md) | [docs index](./docs/index.md) |

Public usage is documented in [README.md](../README.md).

## Design rules

- `require` in `composer.json` contains only PHP. `PromptBuilder`, `PromptEscaper` and `JsonSchema` must work without any package; template engine packages belong in `require-dev` and `suggest`. When they change, update the per-engine install commands in `README.md`.
- `PromptBuilder` is immutable. Methods that add or change something return a new instance, are marked `#[\NoDiscard]`, and add blocks through `addBlock()`. Block closures are `static` and use the builder passed to them, not `$this`, so bindings of the printed instance apply. `section()` callbacks must return the builder.
- Flow control is only `pipe()`, do not add a flow control trait dependency.
- Builder text arguments are trusted Markdown. Untrusted values go through `bind()`, `safeUserInputBlock()`, `codeBlock()` or `selectOptions()`.
- Boundary IDs default to a content hash so that prompt caches stay valid; do not make them random.
- `PromptEdge` prints `PromptBuilderInterface` as is, but escapes `SafeString` with `{{ }}`; it is printed with `{!! !!}`. Implementations of the interface must escape untrusted values themselves.
- `PromptRenderer` does not use `CompositeRenderer`; other engines are injected as their own Windwalker renderer and keep their own escaping.

# Copilot Instructions

## Project summary

This is a small PHP library package (`asika/prompt-builder`) targeting PHP 8.2+. Composer maps `Asika\PromptBuilder\` to `src/`; the public library implementation should therefore be added under `src/` as PSR-4 classes. The package currently has no application framework, runtime entry point, or populated `src/` and `tests/` directories.

## Setup and commands

Assume a Linux or macOS environment by default. Write filesystem paths with `/` and use POSIX shell commands unless the user specifies another environment.

But if you are on Windows, adjust the commands accordingly, for example using PowerShell or Git Bash.

Install dependencies with Composer:

```sh
composer install
```

Run the code-style check:

```powershell
composer cs-check
```

At present, this check may fail because `.php-cs-fixer.dist.php` includes `etc/`, `resources/`, `routes/`, and `tests/` directories that do not yet exist. Update the finder configuration when those directories are restored or created.

Apply code-style fixes:

```sh
composer cs-fix
```

PHPUnit is a development dependency. Once tests exist, run the suite with:

```sh
vendor/bin/phpunit
```

Run one test class or file with:

```sh
vendor/bin/phpunit tests/ExampleTest.php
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
- Write PHP 8.2 syntax only in `src/` and `tests/`. Do not use anything from PHP 8.3 or later, such as typed class constants, `#[\Override]`, `json_validate()`, property hooks, asymmetric visibility, `new Foo()->bar()` without parentheses (write `(new Foo())->bar()`), `array_find()`/`array_any()`, `mb_trim()`, or the pipe operator. This also applies to README examples. `bin/` still uses newer syntax; do not copy its style.
- Keep `new_expression_parentheses` set to `['use_parentheses' => true]` in `.php-cs-fixer.dist.php`; the default removes the parentheses and breaks PHP 8.2.
- Passing tests on a newer PHP does not prove PHP 8.2 compatibility. `.github/workflows/tests.yml` runs the suite on 8.2 and later; locally, lint with a PHP 8.2 binary (`php -l`) when one is available.
- Keep maintenance utilities independent of Composer package dependencies unless the dependency is intentional: `bin/release.php` explicitly loads `bin/Console.php` instead of using Composer autoloading.
- Store test configuration and PHPUnit tests in the roots already covered by `.php-cs-fixer.dist.php`: `tests/` and `phpunit.xml`.
- Pre-commit hooks can be enabled with `composer prepare-hooks` and removed with `composer remove-hooks`; the hook formats staged PHP files and restages them.

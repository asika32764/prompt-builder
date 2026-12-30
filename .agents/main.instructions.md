# Copilot Instructions

## Project summary

This is a small PHP library package (`asika/prompt-builder`) targeting PHP 8.2+. Composer maps `Asika\PromptBuilder\` to `src/`; the public library implementation should therefore be added under `src/` as PSR-4 classes. The package currently has no application framework, runtime entry point, or populated `src/` and `tests/` directories.

The repository also contains project maintenance tooling:

- `bin/Console.php` is a bundled, standalone implementation of `Asika\SimpleConsole.Console` for argument parsing, help text, prompts, and process execution.
- `bin/release.php` extends that console, updates `VERSION`, creates a git commit/tag, and pushes both. It requires `bin/Console.php` and is run directly with PHP.
- `VERSION` is the current release version and is read and rewritten by `bin/release.php`.

## Setup and commands

Install dependencies with Composer:

```powershell
composer install
```

Run the code-style check:

```powershell
composer cs-check
```

At present, this check may fail because `.php-cs-fixer.dist.php` includes `etc/`, `resources/`, `routes/`, and `tests/` directories that do not yet exist. Update the finder configuration when those directories are restored or created.

Apply code-style fixes:

```powershell
composer cs-fix
```

PHPUnit is a development dependency, but there is currently no PHPUnit configuration or test directory. Once tests exist, run the suite on Windows with:

```powershell
vendor\bin\phpunit.bat
```

Run one test class or file with:

```powershell
vendor\bin\phpunit.bat tests\ExampleTest.php
```

There is no separate build command.

Release tooling is destructive and must be previewed first:

```powershell
php bin/release.php patch --dry-run --from=0.1.0
```

The supported release targets are `major`, `minor`, `patch`, or an explicit version. `alpha`, `beta`, and `rc` set the corresponding suffix. `--from` is mandatory. Without `--dry-run`, the script writes `VERSION`, commits, tags, and pushes.

## Conventions

- Start PHP source files with `declare(strict_types=1);`.
- Use the existing PER Coding Style rules enforced by `.php-cs-fixer.dist.php`: short arrays, single-quoted strings, alphabetical imports, trailing commas in multiline arrays/arguments/parameters, and fully multiline method argument lists.
- Keep PSR-4 class placement aligned with `Asika\PromptBuilder\`; do not introduce an additional namespace or autoload mapping unless `composer.json` is updated.
- Use property hooks and constructor promotion where they match the existing PHP 8.2+ style in `bin/Console.php`; keep compatibility with the declared PHP 8.2 minimum.
- Keep maintenance utilities independent of Composer package dependencies unless the dependency is intentional: `bin/release.php` explicitly loads `bin/Console.php` instead of using Composer autoloading.
- Store test configuration and PHPUnit tests in the roots already covered by `.php-cs-fixer.dist.php`: `tests/` and `phpunit.xml`.
- Pre-commit hooks can be enabled with `composer prepare-hooks` and removed with `composer remove-hooks`; the hook formats staged PHP files and restages them.

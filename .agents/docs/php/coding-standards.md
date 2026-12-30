# PHP coding standards

## Standard

Use PER Coding Style as the baseline. This repository's `.php-cs-fixer.dist.php` enforces PER-CS plus these project conventions:

- Declare strict types in PHP source files.
- Use short array syntax, single-quoted strings, and alphabetically ordered imports.
- Include trailing commas in multiline arrays, arguments, and parameters.
- Keep multiline method arguments fully multiline.
- Use one space around concatenation operators.
- Keep PHPDoc aligned and remove unused imports.

The fixer configuration is authoritative if this document and the configuration differ.

## Readability

- Leave a blank line before `return`.
- Prefer strict comparisons (`===` / `!==`) unless loose comparison is intentional.
- Use `$value === []` to check for an empty array and `$value === null` to check for null.
- Wrap long declarations and calls for readability, placing each argument on its own line when appropriate.

## Linting

Run `composer cs-check` to check the configured PHP files and `composer cs-fix` to apply fixes. Review the resulting diff and run the check again after fixing.

---
applyTo: "src/**/**"
---

# PHP Development Guide

This package requires PHP `^8.2`. Use PHP 8.2 syntax and functions only: no typed class constants, property hooks, asymmetric visibility, `new Foo()->bar()` without parentheses, or other PHP 8.3+ features.

- Start PHP source files with `declare(strict_types=1);`.
- Place public library classes under `./../../src/` and use the `Asika\PromptBuilder\` namespace mapping.
- Use explicit parameter and return types; add PHPDoc when it provides type information that PHP signatures cannot express.
- Follow `./../docs/php/coding-standards.md` for formatting and linting.
- Do not add framework-specific conventions or dependencies unless the package explicitly adopts them.

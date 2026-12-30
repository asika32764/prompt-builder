# PHP quality and code review

Review changes in this order:

1. Correctness, edge cases, and preservation of existing behavior.
2. Security, including validation, authorization, injection risks, and accidental exposure of sensitive information.
3. Type safety and maintainability.
4. Project conventions and file placement.
5. Relevant tests and code style.

## PHP quality

- Prefer explicit parameter and return types; use PHPDoc shapes or generics when signatures alone do not describe structured arrays or collections.
- Avoid losing type information through untyped variables, `compact()`, serialization, or dynamically shaped data.
- Keep values and collaborators explicit instead of compressing unrelated retrieval and transformation into deeply nested calls.
- Avoid generic service classes that accumulate unrelated responsibilities.
- Do not introduce a framework API or dependency that is not declared by this package.

## Review boundaries

- Report actionable findings with file and line references.
- Do not report formatting-only issues handled by PHP-CS-Fixer.
- Do not make unrelated changes or alter behavior as part of a quality fix.
- Check that tests cover changed behavior and do not test trivial getters, setters, or pure proxy methods in isolation.
- Flag committed credentials, tokens, or changes to local environment files.

# PHP package organization

## Package structure

- Composer maps `Asika\PromptBuilder\` to `src/`; public library classes belong under `src/` and follow that namespace mapping.
- Keep test-only code under `tests/` and align its namespace with the test autoload mapping when configured.
- Keep standalone maintenance tools in `bin/` independent of Composer autoloading when they are intended to run directly.
- Do not add a framework, runtime entry point, or extra namespace mapping without an explicit package requirement.

## Services

If the library grows services, give each class one clear role and use a descriptive role suffix where useful, such as `Finder`, `Writer`, `Resolver`, `Formatter`, or `Runner`. Split classes when responsibilities become unrelated; avoid a generic service becoming a catch-all.

Use names that describe behavior and returned values. Keep simple operations in the caller when a wrapper adds no meaningful policy, and place shared, stateless helpers separately from domain-specific behavior when the package structure warrants it.

# PHPUnit testing

This package uses PHPUnit 13.5 or later. Consult the current PHPUnit documentation when an API's behavior is uncertain.

## Test methods and lifecycle

- Prefer `#[Test]` from `PHPUnit\Framework\Attributes` with descriptive method names; do not use the `@test` docblock annotation.
- Prefer PHPUnit lifecycle attributes such as `#[Before]` and `#[After]` for new code. Keep existing consistent `setUp()` / `tearDown()` patterns when changing only a few methods.
- Document test-only fixtures and integration targets, including the behavior they support and when they can be removed.

## Test doubles and coverage

- Use `createStub()` when only return values are needed and `createMock()` when verifying interactions with `expects()`.
- Use test doubles for unrelated collaborators; use real resources only when their integration behavior is under test.
- Do not add tests solely for trivial getters, setters, or proxy methods. Test them through meaningful behavior or exclude them from coverage if that is the project's established policy.
- For exception messages, use PHPUnit 13's `expectExceptionMessageIsOrContains()`, `expectExceptionMessageIs()`, or `expectExceptionMessageMatches()` rather than deprecated `expectExceptionMessage()`.
- Use `$this->once()`, `$this->never()`, and related invocation matchers on PHPUnit mocks, not `self::`.

Run all tests with `vendor/bin/phpunit`, or pass a test file path such as `tests/ExampleTest.php`.

# Code review guidance

- Review PHP changes using the [PHP quality and review guide](./../docs/php/code-review.md).
- Check file placement against the [PHP package organization guide](./../docs/php/organization.md).
- Verify behavior is preserved and relevant tests still pass. Report findings with file and line references; do not make unrelated fixes.
- Use `composer cs-check` for style issues instead of treating formatting as a review finding.

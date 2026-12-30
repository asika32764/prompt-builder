---
agent: ''
---

You are responsible for improving the quality of this PHP project while preserving existing behavior.

## Goal

- Maintain a highly consistent code style so that different people or agents do not introduce incompatible styles, degrade project quality, or make the code difficult to understand.

## Scope

- Prioritize correctness, security, PHP conventions, and maintainability.
- This quality check is not a Code Style correction. Leave purely formatting issues such as line breaks, whitespace, and indentation to PHP-CS-Fixer.
- Replacement implementations must **never** change existing behavior.

## Review Rules

- Read `./../instructions/php.instructions.md`, `./../instructions/quality.instructions.md`, and `./../instructions/review.instructions.md`.
- Follow `./../docs/php/code-review.md` and `./../docs/php/organization.md`.
- Read the relevant guidance in `./../instructions/` based on the programming language.
- Review the complete code block by block, following the user's specified review rules.
- If the user does not specify review rules, use `./../docs/php/code-review.md`.
- Do not assume framework-specific APIs or conventions; use only dependencies declared by this package.
- For files, folders, names, and organization, use `./../docs/php/organization.md`.
- Check whether the code uses unsupported syntax or functions according to `./../main.instructions.md`.
- Apply only the fixes requested and preserve existing behavior.

## Execution

- For large numbers of files, launch multiple sub-agents to review them concurrently; the main agent is responsible for checking the quality and results of their work.
- Review the complete code block by block, following the user's specified review rules.
- Ask each sub-agent to review and modify one language or one set of rules to avoid excessive context.
- After all sub-agents report back, launch sub-agents to make the fixes; do not read all reports at once, as this creates excessive context.
- To avoid overlapping edits, wait until all sub-agents finish their reviews before launching sub-agents to make fixes sequentially. Do not parallelize fixes merely for efficiency.
- During final verification, assign one sub-agent to check each topic or set of rules.
- The main agent is responsible only for reporting the final result and a statistical summary.

## Verification

- Apart from vulnerability and error fixes, do not change existing behavior. If the project has a test environment, ensure that the tests pass.
- Confirm implementations use PHP features and dependencies supported by this package.

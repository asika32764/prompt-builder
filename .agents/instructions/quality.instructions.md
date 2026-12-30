# Project Quality Management Guidelines

- Preserve existing behavior unless the task explicitly requests a behavior change.
- Prefer small, focused changes that follow the package's PHP and Composer conventions.
- Add or update tests for behavior changes; do not add tests solely for trivial accessors or proxy methods.
- Do not introduce undeclared framework dependencies, generated artifacts, or secrets.
- Run the smallest relevant test and style checks for the change.

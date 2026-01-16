---
description: Delivery flow for changes in this repo.
globs: ["**/*"]
---

Flow (follow in order):
1) Write or update tests first (Feature/Unit).
2) Implement code to make tests pass.
3) Run static analysis if configured (phpstan/psalm/larastan).
4) Lint/format with Pint.
5) Make a meaningful commit.

Commands:
- Tests: `composer test` or `php artisan test`
- Static analysis: run the configured tool if present in `composer.json`
- Lint: `./vendor/bin/pint --test` (then `./vendor/bin/pint` to fix)

Commit guidance:
- Use an imperative, scoped message like `Add booking validation rules`.
- Mention test coverage in the body when relevant.

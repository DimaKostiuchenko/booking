---
description: Laravel 12 + PHP best practices for this repo.
globs: ["app/**/*.php", "routes/**/*.php", "database/**/*.php", "tests/**/*.php"]
---

Use Laravel 12 conventions and clean PHP practices.

Core rules:
- Keep controllers thin; move business logic to services/actions.
- Validate input with Form Requests; do not inline complex validation.
- Prefer constructor DI and route model binding; avoid facades in domain code.
- Use Eloquent casts/attributes and query scopes; avoid N+1 via eager loading.
- Wrap multi-write operations in transactions; handle failure explicitly.
- Use policies/guards for authorization; do not rely on UI checks.
- Prefer value objects/DTOs for complex payloads; keep arrays minimal.
- Use config/env via `config()` or typed config classes, not `env()` at runtime.
- Return typed responses/resources; avoid leaking models in APIs.
- Tests: add Feature tests for request flows and Unit tests for pure logic.

Quality:
- Follow Pint (Laravel preset) for code style.
- Keep methods small and side-effect boundaries clear.

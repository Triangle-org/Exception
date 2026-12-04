<!-- Copyright © 2016-2026 Localzet Group. All rights reserved. -->

# Contributing

[Русская версия](CONTRIBUTING_ru.md)

## Before opening a change

- Read the [Code of Conduct](CODE_OF_CONDUCT.md) and [Security Policy](SECURITY.md).
- Keep the package framework independent; `triangle/engine` is intentionally incompatible because it ships the same `Triangle\Exception\` classes.
- Preserve existing exception class names and inheritance unless the change includes a migration plan.

## Local checks

```sh
composer install
composer validate --strict --no-interaction
composer test --no-interaction
find src tests -type f -name '*.php' -print0 | xargs -0 -n1 php -l
composer audit --no-interaction --abandoned=report
```

Use PHP 8.1 or later. Add a regression test when changing behavior. Do not include generated files, `vendor/`, credentials, production data, or unrelated work.

## Pull requests

1. Use a focused branch and a Conventional Commit title.
2. Describe the behavior change and compatibility impact.
3. Include the relevant test output and note any skipped integration check.

For questions, open a GitHub issue. Report vulnerabilities using [SECURITY.md](SECURITY.md), not a public issue.

<!-- Copyright © 2016-2026 Localzet Group. All rights reserved. -->

# Changelog

## [1.0.0] - 2026-12-05

### Breaking changes

- `BusinessException::render(Request)` has been removed. Move HTTP response formatting into the application's exception handler, which can read the exception message and code and apply the application's own response and debug policy. There is no drop-in replacement method in this package.
- The Composer package name changes from `zorin/tools` to `triangle/exception`. Update VCS or Composer requirements to the new package name.

### Other changes

- Align Composer licensing with the repository's AGPL-3.0-or-later license and declare PHP and PSR Container requirements.
- Declare a Composer conflict with `triangle/engine`, which ships overlapping `Triangle\Exception\` class names with a different API.
- Add bilingual package guides, security/support policies, CI, and hierarchy regression tests.

## [Unreleased]

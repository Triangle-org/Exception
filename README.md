<!-- Copyright © 2016-2026 Localzet Group. All rights reserved. -->

# Triangle Exception

[Русская версия](README.ru.md)

Triangle Exception provides typed PHP exceptions for applications in the Triangle ecosystem. The package has no framework runtime dependency and targets PHP 8.1 or later. It is not yet registered on Packagist; the Composer command below becomes available after publication.

## Installation

```sh
composer require triangle/exception
```

This package cannot be installed together with `triangle/engine`: Engine currently ships classes with the same `Triangle\Exception\` names and a different API. Composer enforces this boundary through the `conflict` declaration. Applications built on Triangle Engine should use the exception classes shipped by Engine.

## Exceptions

| Group | Classes |
| --- | --- |
| Business and input | `BusinessException`, `InvalidInputException`, `MissingInputException`, `NotFoundException` |
| Access and authorization | `InvalidAccessException`, `InvalidTokenException`, `InvalidAccessTokenException`, `InvalidOauthTokenException`, `InvalidAuthorizationException`, `AuthorizationDeniedException`, `InvalidAuthorizationCodeException`, `InvalidAuthorizationStateException` |
| HTTP client and response | `HttpRequestFailedException`, `HttpClientFailureException`, `UnexpectedApiResponseException` |
| Other | `FileException`, `NotImplementedException` |

All package exceptions implement `Triangle\Exception\ExceptionInterface`, which extends PHP's `Throwable`. `NotFoundException` also implements `Psr\Container\NotFoundExceptionInterface`.

```php
use Triangle\Exception\InvalidInputException;

throw new InvalidInputException('Email is required.');
```

The package defines exception types only. HTTP response rendering, logging policy, and debug output belong to the application that catches an exception.

## Development

```sh
composer install
composer test
find src tests -type f -name '*.php' -print0 | xargs -0 -n1 php -l
```

## Security and support

See [SECURITY.md](SECURITY.md), [SUPPORT.md](SUPPORT.md), [CONTRIBUTING.md](CONTRIBUTING.md), and the [changelog](CHANGELOG.md).

## License

This project is distributed under [GNU AGPL v3.0 or later](LICENSE).

Copyright © 2016-2026 [Localzet Group](https://www.localzet.com/). All rights reserved.

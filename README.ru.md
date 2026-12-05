<!-- Copyright © 2016-2026 Localzet Group. All rights reserved. -->

# Triangle Exception

[English version](README.md)

Triangle Exception предоставляет типизированные исключения для PHP-приложений экосистемы Triangle. Пакет не зависит от среды выполнения фреймворка и поддерживает PHP 8.1 и новее. Пакет ещё не зарегистрирован в Packagist; команда Composer ниже будет доступна после публикации.

## Установка

```sh
composer require triangle/exception
```

Пакет нельзя устанавливать вместе с `triangle/engine`: Engine уже содержит классы с теми же именами в пространстве `Triangle\Exception\`, но с другим API. Composer проверяет это ограничение через объявление `conflict`. Приложения на Triangle Engine должны использовать классы исключений, поставляемые самим Engine.

## Исключения

| Группа | Классы |
| --- | --- |
| Бизнес-логика и ввод | `BusinessException`, `InvalidInputException`, `MissingInputException`, `NotFoundException` |
| Доступ и авторизация | `InvalidAccessException`, `InvalidTokenException`, `InvalidAccessTokenException`, `InvalidOauthTokenException`, `InvalidAuthorizationException`, `AuthorizationDeniedException`, `InvalidAuthorizationCodeException`, `InvalidAuthorizationStateException` |
| HTTP-клиент и ответы | `HttpRequestFailedException`, `HttpClientFailureException`, `UnexpectedApiResponseException` |
| Прочее | `FileException`, `NotImplementedException` |

Все исключения пакета реализуют `Triangle\Exception\ExceptionInterface`, наследующий стандартный PHP-интерфейс `Throwable`. `NotFoundException` также реализует `Psr\Container\NotFoundExceptionInterface`.

```php
use Triangle\Exception\InvalidInputException;

throw new InvalidInputException('Требуется указать адрес электронной почты.');
```

Пакет определяет только типы исключений. Формирование HTTP-ответов, правила журналирования и отладочный вывод остаются ответственностью приложения, которое перехватывает исключение.

## Разработка

```sh
composer install
composer test
find src tests -type f -name '*.php' -print0 | xargs -0 -n1 php -l
```

## Безопасность и поддержка

См. [SECURITY.md](SECURITY.md), [SUPPORT.md](SUPPORT.md), [CONTRIBUTING.md](CONTRIBUTING.md) и [журнал изменений](CHANGELOG.md).

## Лицензия

Проект распространяется по лицензии [GNU AGPL v3.0 или новее](LICENSE).

Copyright © 2016-2026 [Localzet Group](https://www.localzet.com/). All rights reserved.

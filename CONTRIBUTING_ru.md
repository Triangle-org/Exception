<!-- Copyright © 2016-2026 Localzet Group. All rights reserved. -->

# Участие в проекте

[English version](CONTRIBUTING.md)

## Перед изменениями

- Прочитайте [кодекс поведения](CODE_OF_CONDUCT_ru.md) и [политику безопасности](SECURITY.md).
- Сохраняйте независимость пакета от фреймворка. `triangle/engine` несовместим с ним, потому что содержит классы с теми же именами `Triangle\Exception\`.
- Не меняйте имена классов и наследование без плана миграции.

## Локальные проверки

```sh
composer install
composer validate --strict --no-interaction
composer test --no-interaction
find src tests -type f -name '*.php' -print0 | xargs -0 -n1 php -l
composer audit --no-interaction --abandoned=report
```

Используйте PHP 8.1 или новее. При изменении поведения добавляйте регрессионный тест. Не включайте в изменения сгенерированные файлы, `vendor/`, секреты, производственные данные и постороннюю работу.

## Pull request

1. Используйте отдельную ветку и заголовок Conventional Commit.
2. Опишите изменение поведения и влияние на совместимость.
3. Приложите результаты относящихся к изменению проверок и укажите пропущенные интеграционные проверки.

Вопросы задавайте через GitHub Issues. Об уязвимостях сообщайте по [политике безопасности](SECURITY.md), а не в открытом issue.

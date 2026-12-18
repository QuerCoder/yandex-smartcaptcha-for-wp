# QuerCoder CAPTCHA for Yandex SmartCaptcha

Плагин WordPress для защиты форм с помощью видимого виджета Yandex SmartCaptcha. Защита включается отдельно для каждой формы.

## Установка

1. Скачайте ZIP со страницы [релизов](https://github.com/QuerCoder/yandex-smartcaptcha-for-wp/releases). Загрузите его через **Плагины → Добавить плагин → Загрузить плагин** и активируйте.
2. Создайте капчу в Yandex Cloud и добавьте публичный домен сайта в список разрешённых. [Инструкция Yandex Cloud](https://yandex.cloud/ru/docs/smartcaptcha/quickstart)
3. В WordPress откройте **Настройки → Yandex SmartCaptcha**, введите клиентский и серверный ключи одной капчи и сохраните настройки.

Требуется WordPress 6.8+ и PHP 7.4+. Для каждого конструктора используйте версию, совместимую с вашей версией WordPress и PHP.

## Подключение к форме

| Конструктор | Как включить |
| --- | --- |
| Contact Form 7 | Добавьте тег `[yandex_smartcaptcha smartcaptcha]` перед кнопкой отправки. Имя `smartcaptcha` должно быть свободно в этой форме. |
| Elementor Pro | В виджете **Форма** добавьте поле типа **Yandex SmartCaptcha**. |
| WPForms | В разделе стандартных полей добавьте **Yandex SmartCaptcha**. |
| Fluent Forms | В разделе продвинутых полей добавьте **Yandex SmartCaptcha**. |
| Ninja Forms | В разделе дополнительных полей добавьте **Yandex SmartCaptcha**. |

В многошаговой форме разместите SmartCaptcha на последнем шаге. Проверьте отправку на опубликованной странице.

## Обновление с версии 1.0.0

Деактивируйте **Yandex SmartCaptcha for WP**, затем установите и активируйте текущий релиз. Ключи и поля в существующих формах Contact Form 7 и Elementor Pro сохраняются.

## Проверка и данные

WordPress проверяет одноразовый токен на сервере Yandex Cloud. Подтверждённый хост должен совпадать с хостом публичного адреса WordPress в **Настройки → Общие → Адрес сайта (URL)**, включая нестандартный порт. При ошибке проверки или недоступности сервиса защищённая форма отклоняет отправку.

Скрипт Yandex загружается в браузере при появлении настроенного виджета. SmartCaptcha обрабатывает технические данные браузера и устройства. При отправке WordPress передаёт серверный ключ и токен проверки. Остальные поля формы в этот запрос не входят. [Условия использования SmartCaptcha](https://yandex.ru/legal/cloud_terms_smartcaptcha/ru/) · [Политика конфиденциальности Yandex](https://yandex.ru/legal/confidential/)

## Автор и лицензия

QuerCoder · <vladfank@gmail.com>

[GPL-2.0-or-later](LICENSE)

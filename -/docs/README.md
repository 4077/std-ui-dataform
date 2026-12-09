# std-ui-dataform — декларативные формы

- **Namespace:** `std\ui\dataform` (+ slave-модули `…\controls`, `…\controls\input`, `…\controls\switcher`, `…\controls\toggle`, `…\controls\call`)
- **Путь:** `modules/std-ui-dataform`
- **Тип:** master
- **Зависимости:** `std\ui` (button/switcher/tag), `plugins/inputmask`, `ss\support` (телефон), jQuery (виджет формы), session/storage узла.

## Назначение

Форма описывается **настройками** (массив), а не вёрсткой: поля (`Field`) → контролы (`Control`) → контрол-вьюхи (`controls/*`). Данные формы живут в **session узла** (`Data`), сохранение — через `read`/`write`-вызовы. Валидация и обновление — по AJAX на каждый контрол.

Подключение через хелпер:

```php
$form = \std\ui\dataform('tdui/site/forms/order', $settings); // instance, settings
```

Если `$instance` пуст — берётся `jmd5($settings)`.

## Структура

| Класс (`-/src`) | Роль |
|---|---|
| `Form` | синглтон по `$instance`; держит настройки, данные, поля; `read/write/validate/view/reload/submit` |
| `Field` | поле формы: `label`, `asterisk`, `level`, `class`, `require`, `controls[]` |
| `Control` | контрол: `name` (какой тип), `data_path`, `data_instance`, `require`, `data`, `on_update`, `resettable` |
| `helpers.php` | `dataform($instance, $settings)` |

Контролы — под-модули `controls/<name>` с контроллерами `Main`/`Xhr`, наследующими абстрактные `controls\controllers\Main` и `…\main\Xhr`.

## Где хранятся настройки и данные

- **Настройки формы** — в storage узла `Data` (`d('|' . $instance)`): `Form::__construct` создаёт `Data`/`Form`-контроллеры и берёт `settings` из `dataController->d(...)`.
- **Данные** — в **session** узла `Data`: `$form->data($dataInstance, $path)` → `s(':|' . $dataInstance)`. `data_instances` позволяют держать несколько независимых наборов (с `default_data`).
- `data_instance` по умолчанию — из настроек формы; у контрола можно переопределить.

## Схема настроек (пример)

```php
[
    'data_instance'  => 'main',
    'data_instances' => [
        ['instance' => 'main', 'default_data' => ['name' => '', 'enabled' => false]],
    ],
    'auto_rw'  => true,                    // писать при каждом update (если не задано в контроле)
    'calls'    => [
        'read'   => ['\app\forms~:read', []],   // заполнить данные
        'write'  => ['\app\forms~:write', []],  // сохранить данные
        'submit' => ['\app\forms~:submit', []],
        'reload' => false,                       // свой reload вместо дефолтного
    ],
    'layout'   => ['labels' => true],
    'fields'   => [
        'name' => [
            'label'    => 'Имя',
            'asterisk' => true,
            'level'    => 1,
            'require'  => [ /* условия видимости */ ],
            'controls' => [
                [
                    'name'        => 'input',
                    'data_path'   => 'name',
                    'attrs'       => ['placeholder' => '...'],
                    'data'        => ['validation' => ['enabled' => true]],
                    'on_update'   => ['write' => null, 'reload' => ['enabled' => false, 'mode' => 'form']],
                    'update_on_submit' => false,
                ],
            ],
        ],
    ],
]
```

- `calls.read` выполняется в конструкторе (`ra` данных), `calls.write` — при `write()`.
- `auto_rw` — писать ли после `Control::update()` (если `on_update.write` не задан явно).
- `on_update.reload.mode` — `control` или `form`.
- `layout.labels` — показывать колонку подписей.

## Видимость (`require`)

У `Field` и `Control` поддерживается `require` — список условий:
- **строка** — вызов (`appc($requirement, $settings)`) → bool;
- **массив** — `data_instance`/`data_path`/`operator`/`value`; сейчас реализован только `==` (в коде `// ...` — задел под другие операторы).

## Валидация

- `Form::validate()` — по всем контролам.
- `Control::validate($value)`:
  - если `data/validation/enabled` и задан `validator_call` — вызывает его (`ra(['value' => $value])`);
  - иначе — `mainController->validate($value)` (метод контрола; по умолчанию `true`).
- Пример: `input` с `format=phone` проверяет длину (через `ss\support\Support::integerPhone`).

## AJAX

- `form/xhr` (`$allow = XHR`):
  - `validate` — `controls: [{value, x}]` → `{valid, notValidControls}`;
  - `update` — то же, валидные значения пишутся в данные;
  - `submit` — `form->submitCall()` (вызов `calls.submit`).
  Здесь `x` — `xj64`-payload контрола (`form_instance`, `field_name`, `control_number`, `node_instance_md5`).
- `controls/<type>/xhr` — `update` (input), `toggle` (toggle), `switch` (switcher); базовый `Xhr::__create` восстанавливает `form/field/control` из `x`.
- JS-виджет формы (`-/js/form.js`, `form/control.js`) собирает `controls` и дергает `validate/update/submit`.

## Контролы

| Тип | Что это |
|---|---|
| `input` | `<input>`/`<textarea>`; `attrs`, `multiline`, `format=phone`, `inputmask`, `validation.on_events`; успех/ошибка — `successResponse`/`errorResponse` |
| `toggle` | кнопка-переключатель bool (`labels`), `>xhr:toggle` |
| `switcher` | набор кнопок (`buttons[]` с `value/label/class/title`), `>xhr:switch` |
| `call` | делегирует рендер произвольному вызову (`path`+`data`), добавляя `form_instance/data_instance/data_path` |

Базовый `controls\controllers\Main`:
- `reload()` (`jquery('|')->replace(view())`), `view()` (абстрактный), `widget(...)` (подключает JS с `form._w()`, `x`, `nodeInstanceMd5`, `updateOnSubmit`);
- `successResponse()/errorResponse()` (по умолчанию пусто), `validate($value)` (по умолчанию `true`).

## Рендер

- `form.tpl`: список полей (`field` → `label`/`asterisk`/`controls`), классы `l<level>`, `instance` у поля/контрола.
- Контролы рендерят свой `{CONTENT}` (input/toggle/switcher/call — тонкие обёртки).
- `Form::widget($controller)` цепляет JS к селектору вызывающего контроллера (`payload.x = xj64(instance)`).

## Пример использования

```php
$form = \std\ui\dataform('gh/site/forms/callback', $settings);

// прочитать данные (calls.read уже вызван), отрендерить:
return $form->view();

// или отдать контроллеру:
$v->assign('FORM', $form->view());
```

Отправка — кнопкой, привязанной к `>xhr:submit` формы (или через `$form->submit()`).

## Замечания и ограничения

- `Form` — **синглтон по instance** (`Form::getInstance`, `resetInstance`); настройки и данные «липкие» в рамках запроса.
- `require` реализует только `==`; другие операторы — задел.
- `on_update.reload.mode=control` перезагружает контрол с данными **до** изменения (пометка `todo` в коде).
- `less_import_paths` и валидация через Illuminate — закомментированы (легаси).
- `input` с `format=phone` завязан на `ss\support` (модуль `ss`), т.е. форма не полностью автономна.
- Нет `composer.json`; своих таблиц нет (только session/storage).

## Связанные документы

- [../std-ui/README.md](../std-ui/README.md) — виджеты (`button`, `switcher`, `tag`).
- `docs/architecture/nodes.md` — `d()/s()`, `_call()`, `widget()`.

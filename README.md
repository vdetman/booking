# BookingCore — API-сервис для гидов и бронирований

Небольшой учебный/референсный проект на Laravel 11, демонстрирующий модульный подход (Modules), раздельные слои (Controllers → FormRequests → DTO → Actions → Models) и автоматическую документацию API через Swagger (l5-swagger).

## Требования
- PHP >= 8.1
- Composer
- СУБД (MySQL/PostgreSQL/SQLite — на ваше усмотрение, настройка в `.env`)

## Быстрый старт
1. Склонировать репозиторий и перейти в каталог проекта.
2. Установить зависимости:
   ```bash
   composer install
   ```
3. Скопировать окружение и сгенерировать ключ приложения:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Настроить подключение к БД в `.env` (см. раздел ниже) и выполнить миграции:
   ```bash
   php artisan migrate
   ```
5. (Опционально) наполнить базу начальными данными (гидами):
   ```bash
   php artisan db:seed --class=Database\\Seeders\\GuideSeeder
   ```
6. Запустить локальный сервер:
   ```bash
   php artisan serve
   ```
   По умолчанию приложение будет доступно на `http://127.0.0.1:8000`.

## Swagger
- Доступ к UI: путь `http://127.0.0.1:8000/api/documentation`.

## API эндпоинты
Маршруты определены в `routes/api.php`.

- GET `/api/guides` — список активных гидов
  - Параметры query: `min_experience` (int), `search` (string)
  - Ответ: `{ status: true, list: RGuide[] }`

- GET `/api/bookings` — список бронирований
  - Параметры query: `guide_id` (int), `date_from` (date), `date_to` (date), `search` (string)
  - Ответ: `{ status: true, list: RBooking[] }`

- POST `/api/bookings` — создать бронирование
  - Тело JSON (required):
    - `tour_name` (string)
    - `hunter_name` (string)
    - `guide_id` (int, существует в `guides`)
    - `date` (date, формат YYYY-MM-DD)
    - `participants_count` (int, 1..10)
  - Успех: `{ status: true, message: "Бронирование успешно создано", data: RBooking }`
  - Ошибки: 400 (логические ошибки, например дата занята, превышено кол-во участников), 422 (валидация)

Схемы ответов описаны ресурсами:
- `app/Http/Api/Resources/Guides/RGuide.php`, `RGuideCollection.php`
- `app/Http/Api/Resources/Bookings/RBooking.php`, `RBookingCollection.php`

Единый формат ответов обеспечивается `App\Helpers\ResponseHelper`.

## Архитектура
Высокоуровневая идея — тонкие контроллеры, валидация во входных формах, бизнес-логика в экшенах модулей, передача данных через DTO, единый формат ответов.

- Контроллеры (`app/Http/Api/Controllers/*`)
  - `GuidesController`, `BookingsController` — принимают валидированные запросы (`FormRequest`), собирают DTO и вызывают модульные фасады.
  - `AbstractApiController` содержит Swagger Info.

- Формы (`FormRequest`) (`app/Http/Api/Requests/...`)
  - Примеры: `Guides\GetListFormRequest`, `Bookings\GetListFormRequest`, `Bookings\CreateFormRequest`.
  - Отвечают за валидацию и подготовку входных данных (`prepareForValidation`).

- DTO (`app/Modules/*/Requests/*Dto.php`)
  - Инкапсулируют входные параметры кейса: `GuideGetListRequestDto`, `BookingGetListRequestDto`, `BookingCreateRequestDto`.

- Фасады модулей (`app/Modules/*/*Module.php`)
  - Входная точка для use-case: `GuidesModule::getList`, `BookingsModule::getList|create`.
  - Содержат константы домена (например, `BookingsModule::MAX_PARTICIPANTS_COUNT`).

- Экшены (`app/Modules/*/Actions/*Action.php`)
  - Непосредственная бизнес-логика. Примеры:
    - `GuideGetListAction` — фильтрация по активности, опыту, поиску.
    - `BookingGetListAction` — фильтры по гиду, датам, поиску; `orderBy date desc`.
    - `BookingCreateAction` — валидации: существование активного гида, отсутствие пересечений по дате, лимит участников; сохранение `Booking`.

- Модели (`app/Modules/*/Models/*`)
  - `Guide`, `Booking` с типовыми кастами и связями (`Booking::guide()`).

- Исключения (`app/Modules/*/Exceptions/*`)
  - Доменные ошибки: `GuideNotFoundException`, `GuideHasBookingOnThisDateException`, `TooManyParticipantsException`, `BookingCreateException`.

- Хелперы (`app/Helpers/*`)
  - `ResponseHelper` — единый формат ответа (успех/ошибка/валидация).
  - `StringHelper` — очистка строк, простая генерация `LIKE`-условий и др.

Диаграмма потока (упрощённо):
```
HTTP → Controller → FormRequest (валидация) → DTO → Module Facade → Action → Model/DB → Resource → ResponseHelper → JSON
```

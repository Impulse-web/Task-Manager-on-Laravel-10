## Структура проекта

- app/Models: Модели проекта (`User, Task`)
- app/Http/Controllers: Контроллеры проекта (`LoginController, TasksController`)
- database/factories: Фабрики проекта (`UserFactory, TaskFactory`)
- database/migrations: Миграции проекта
- database/seeders: Сидеры проекта
- public: Точка входа (`index.php`) и публичные ресурсы (`CSS, JS, изображения`)
- resources: Представления (Blade-шаблоны в `views/`)
- routes: Файлы маршрутов (`web.php`)
- tests: Тесты проекта (Feature test `TasksController`)

## Описание проекта

Простой TaskManager проект с авторизацией на Laravel 10

## Доступно
1. Просмотр задач
2. Создание задач
3. Редактирование задач
4. Удаление задач

База данных: SQLite

## Данные авторизации
Логин: admin@mail.ru
Пароль: admin

## Тестирование
Тестирование контроллера задач: php artisan test --filter TasksControllerTest
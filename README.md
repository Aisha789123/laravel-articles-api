# Laravel Articles API

A simple REST API for articles built with Laravel 13, based on the Laravel Article API tutorial (written for Laravel 5.4, rebuilt here in modern Laravel syntax).

## Requirements

- PHP 8.3+ (with the `pdo_sqlite` extension)
- Composer

The database is **SQLite**. The tutorial uses MySQL, but MySQL was not available on the development machine, so SQLite is used instead (see "Using MySQL" below to switch).

## Installation

```bash
git clone https://github.com/Aisha789123/laravel-articles-api.git
cd laravel-articles-api
composer install
cp .env.example .env
php artisan key:generate
```

## Migrations and seeders

Create the SQLite database file (if it doesn't exist), then run the migrations and seeders:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate:fresh --seed
```

This creates the `articles` table and seeds:

- **UsersTableSeeder**: 1 admin user (`admin@test.com`) plus 10 fake users. All have the password `password`, hashed with bcrypt.
- **ArticlesTableSeeder**: 50 fake articles generated with Faker.

## Start the server

```bash
php artisan serve
```

The API runs at `http://127.0.0.1:8000`.

## Endpoints

| Method | URL                      | Description        | Status |
|--------|--------------------------|--------------------|--------|
| GET    | /api/articles            | All articles       | 200    |
| GET    | /api/articles/{article}  | One article        | 200    |
| POST   | /api/articles            | Create an article  | 201    |
| PUT    | /api/articles/{article}  | Update an article  | 200    |
| DELETE | /api/articles/{article}  | Delete an article  | 204    |

- A nonexistent article returns **404**.
- POST and PUT require `title` and `body`. Invalid input returns **422** with validation errors (send the header `Accept: application/json`).

Example body for POST/PUT:

```json
{
    "title": "Lorem",
    "body": "Ipsum"
}
```

## Testing with Postman

Import `postman/Laravel-Articles-API.postman_collection.json` into Postman and run the requests in order (1 to 5).
Request **2. Create article** saves the new article's id, which requests 3, 4 and 5 then use.

## Automated tests

```bash
php artisan test
```

`tests/Feature/ArticleTest.php` covers list, show, create, update, delete, validation (422) and nonexistent articles (404).

## Using MySQL (optional)

Create a database, then set this in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_articles
DB_USERNAME=root
DB_PASSWORD=
```

Then run `php artisan migrate:fresh --seed`.

## AI assistance

This project was developed with the help of Claude Code (Anthropic), an AI coding assistant. It was used to scaffold the project, write the model, migration, seeders, controller, routes, feature tests, Postman collection and this README, following the course's Laravel Article API tutorial. All code was reviewed, run and tested by the author.

`DEVELOPMENT.md` contains the Laravel development guidelines that came with the Laravel 13 starter project (originally named `CLAUDE.md`).

# Symfony API Platform CRUD (Books)

Simple API Platform project to demonstrate building and testing a REST API with Symfony.

## Stack
- PHP 8.4
- Symfony 8
- API Platform 4
- Doctrine ORM + SQLite
- PHPUnit

## Quick start
```bash
cd C:\Users\user\symfony\api\api
composer install
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
symfony serve
```

Open:
- http://127.0.0.1:8000/api
- http://127.0.0.1:8000/api/docs

## API endpoints
Base: `/api/books`

Examples (JSON-LD):
```bash
curl -X POST http://127.0.0.1:8000/api/books ^
  -H "Content-Type: application/ld+json" ^
  -H "Accept: application/ld+json" ^
  -d "{\"title\":\"Clean Code\",\"author\":\"Robert C. Martin\",\"isbn\":\"9780132350884\",\"publishedAt\":\"2008-08-01T00:00:00+00:00\"}"

curl -H "Accept: application/ld+json" http://127.0.0.1:8000/api/books
```

## Database
SQLite files:
- Dev: `var/data.db`
- Test: `var/test.db`

To inspect with CLI:
```bash
sqlite3 var/data.db
.tables
.schema book
SELECT * FROM book;
```

## Tests
```bash
php bin/phpunit
```

## Project structure
- `src/Entity/Book.php` - API Resource
- `migrations/` - Doctrine migrations
- `src/DataFixtures/BookFixtures.php` - Sample data
- `tests/BookApiTest.php` - API tests

## Notes
- Requests use JSON-LD (`application/ld+json`) because API Platform defaults to it.
- Tests reset the schema before each run to keep them isolated.

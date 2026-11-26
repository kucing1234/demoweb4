# FlipPlay REST API

Prototype REST API built with Laravel 12 for the FlipPlay media library. It keeps
the Module 3 media/user idea and stores data in SQLite by default.

## Requirements and setup

- PHP 8.2+ with `fileinfo`, `pdo_sqlite`, and `sqlite3` enabled
- Composer 2

On Windows, enable `extension=fileinfo` in the `php.ini` shown by `php --ini`
and restart the terminal before running Composer.

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
New-Item -ItemType File -Force database/database.sqlite
php artisan migrate --seed
php artisan serve
```

If `.env` already exists, keep it and run `php artisan key:generate` only when
`APP_KEY` is empty. The demo seeder adds three media items and user
`dru@example.test` (password: `password`) with two items in the collection.

Check registered routes with:

```powershell
php artisan route:list --path=api
```

For Postman, use `http://127.0.0.1:8000/api` as the base URL and set
`Accept: application/json` and `Content-Type: application/json`.
Import `postman/FlipPlay.postman_collection.json` and run the requests in order
to exercise the happy and failure paths.

## Endpoints

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/media?title=frieren` | List media; optional title search |
| POST | `/media` | Create media |
| GET | `/media/{id}` | Show media and collection owners |
| PUT/PATCH | `/media/{id}` | Update media |
| DELETE | `/media/{id}` | Delete media |
| GET | `/users` | List users |
| POST | `/users` | Create a user |
| GET | `/users/{id}` | Show a user and their media collection |
| GET | `/users/{id}/collection` | Get a user's collection |
| POST | `/users/{id}/collection` | Add media to a user's collection |
| DELETE | `/users/{id}/collection/{mediaId}` | Remove media from a user's collection |

Media types are `anime`, `manga`, and `drama`. A create request can include
type-specific detail fields:

```json
{
  "title": "Frieren: Beyond Journey's End",
  "type": "anime",
  "genre": "Fantasy",
  "year": 2023,
  "rating": 9.3,
  "episodes": 28,
  "studio": "Madhouse"
}
```

`manga` accepts `chapters` and `author`; `drama` accepts `episodes` and
`country`. Create a user with `name`, `email`, and a password of at least eight
characters. Add an item by sending `{"media_id": 1}` to
`POST /users/{id}/collection`. Re-adding an item returns `409 Conflict`;
duplicate media titles and other invalid input return `422 Unprocessable Content`.

Responses use Laravel API Resources with a consistent `data` envelope.
Relationships are only included when loaded. Delete endpoints return `204`
when deleting a media record and JSON confirmation when changing a collection.

## Verification

```powershell
php artisan test
```

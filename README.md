# Colibri Starter — API (URL Shortener)

A REST API for URL shortening, built with [Colibri](https://github.com/colibri-php/colibri). SQLite by default, session-based auth.

## Quick Start

```bash
composer create-project colibri-php/starter-api my-api --stability=alpha
cd my-api
cp .env.example .env
php colibri migrate
php colibri serve
```

## Endpoints

### Auth

| Method | URL | Description |
|---|---|---|
| `POST` | `/api/auth/register` | Create an account |
| `POST` | `/api/auth/login` | Login (starts session) |
| `POST` | `/api/auth/logout` | Logout |
| `GET` | `/api/auth/me` | Get current user |

### Links (requires auth)

| Method | URL | Description |
|---|---|---|
| `GET` | `/api/links` | List your links (paginated) |
| `POST` | `/api/links` | Create a short link |
| `GET` | `/api/links/{slug}` | Get link details |
| `PUT` | `/api/links/{slug}` | Update a link |
| `DELETE` | `/api/links/{slug}` | Delete a link |

### Redirect

| Method | URL | Description |
|---|---|---|
| `GET` | `/s/{slug}` | Redirect to the original URL (increments click count) |

## OpenAPI

An OpenAPI 3.1 spec is included at `openapi.json`. Import it into Postman, Insomnia, or any API client to get all endpoints pre-configured.

## Usage Examples

> **Note on cookies:** This API uses session-based auth. When testing with curl, use `-c cookies.txt` to save the session cookie after login, and `-b cookies.txt` to send it with subsequent requests. Without this, each curl request is a new anonymous session. In a browser or API client (Postman), cookies are handled automatically.

### Register

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Alice","email":"alice@test.com","password":"secret123"}' \
  -c cookies.txt
```

### Login

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"alice@test.com","password":"secret123"}' \
  -c cookies.txt
```

### Create a Link

```bash
curl -X POST http://localhost:8000/api/links \
  -H "Content-Type: application/json" \
  -d '{"url":"https://github.com/colibri-php/colibri","slug":"colibri"}' \
  -b cookies.txt
```

Response:
```json
{
  "id": 1,
  "user_id": 1,
  "url": "https://github.com/colibri-php/colibri",
  "slug": "colibri",
  "clicks": 0,
  "created_at": "2026-04-03 12:00:00"
}
```

### Use the Short Link

Visit `http://localhost:8000/s/colibri` — redirects to the original URL and increments the click count.

### List Links

```bash
curl http://localhost:8000/api/links -b cookies.txt
```

### Update a Link

```bash
curl -X PUT http://localhost:8000/api/links/colibri \
  -H "Content-Type: application/json" \
  -d '{"slug":"col"}' \
  -b cookies.txt
```

### Delete a Link

```bash
curl -X DELETE http://localhost:8000/api/links/colibri -b cookies.txt
```

## Authentication

This starter uses **session-based authentication** (cookies). For browser-based SPAs, set `withCredentials: true` in your HTTP client.

JWT/token-based auth is not included but can be added via a custom auth driver.

## API Middleware

All API routes have:
- **JSON** — automatic `Content-Type: application/json`
- **CORS** — configurable in `config/cors.php`
- **Rate limiting** — 60 requests per minute per IP

## Error Responses

```json
{"error": "Unauthorized."}          // 401
{"errors": {"email": ["..."]}}     // 422 (validation)
{"error": "Not found."}            // 404
{"error": "Slug already taken."}   // 409
{"error": "Method Not Allowed"}    // 405
```

## Structure

```
├── config/               # Configuration
├── migrations/
│   ├── 001_create_users.php
│   └── 002_create_links.php
├── routes/
│   ├── api/
│   │   ├── _middleware.php   # json, cors, rate:60,1
│   │   ├── auth/
│   │   │   ├── register.php
│   │   │   ├── login.php
│   │   │   ├── logout.php
│   │   │   └── me.php
│   │   └── links/
│   │       ├── index.php     # GET (list) / POST (create)
│   │       └── [slug].php    # GET / PUT / DELETE
│   └── web/
│       └── s/
│           └── [slug].php    # Redirect short URLs
└── storage/
```

## Built With

- [Colibri](https://github.com/colibri-php/colibri) — File-based PHP micro-framework
- SQLite (default, switchable to MySQL/PostgreSQL)
- No frontend, no templates, pure API

## License

MIT

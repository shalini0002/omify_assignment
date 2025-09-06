Mini Event Management System

Backend: Laravel (PHP) + SQLite
Frontend: Next.js (App Router) + Tailwind + Shadcn UI

Requirements Implemented
- POST /api/events – create event
- GET /api/events – list upcoming events
- POST /api/events/{event_id}/register – register attendee (capacity + duplicate checks)
- GET /api/events/{event_id}/attendees – attendees (paginated)
- Timezone handling: store UTC in DB; frontend converts to user-selected timezone
- Separation: controllers delegate to services
- Validation and clear errors
- CORS middleware enabled
- OpenAPI doc: backend/openapi.yaml

Prereqs
- Node 18+
- PHP 8.2+ and Composer, or Docker Desktop with network access

Backend Setup (Laravel + SQLite)
1) Create env file and SQLite database file:
```
cd backend
cp .env.example .env || true
# If .env.example not present, create minimal .env:
cat > .env <<'ENV'
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost
DB_CONNECTION=sqlite
DB_DATABASE=$(pwd)/database/database.sqlite
CACHE_STORE=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
ENV

mkdir -p database && touch database/database.sqlite
```

2) Install dependencies and generate app key.
- Option A: Local PHP + Composer
```
composer install
php artisan key:generate
php artisan migrate
php -S localhost:8000 -t public
```
- Option B: Docker
```
docker run --rm -v "$PWD":/app -w /app composer:2 install
docker run --rm -v "$PWD":/app -w /app php:8.3-cli php artisan key:generate
docker run --rm -v "$PWD":/app -w /app php:8.3-cli php artisan migrate
docker run --rm -p 8000:8000 -v "$PWD":/app -w /app php:8.3-cli php -S 0.0.0.0:8000 -t public
```

API base URL: http://localhost:8000/api

Frontend Setup (Next.js)
```
cd frontend
cat > .env.local <<'ENV'
NEXT_PUBLIC_API_BASE_URL=http://localhost:8000/api
ENV
npm install
npm run dev
```

Frontend Pages
- /events – list upcoming events, timezone selector
- /events/new – create event (saves UTC)
- /events/{id}/register – register attendee
- /events/{id}/attendees – view attendees (Prev/Next pagination)

Timezone Notes
- Backend stores all times in UTC (timestampTz)
- Frontend converts ISO times to selected timezone using Luxon

Tests
```
cd backend
php artisan test --filter EventTest
```

API Examples (cURL)
- Create event
```
curl -X POST http://localhost:8000/api/events \
  -H 'Content-Type: application/json' \
  -d '{
    "name": "Conf",
    "location": "Delhi",
    "start_time": "2025-12-01T10:00:00+05:30",
    "end_time": "2025-12-01T12:00:00+05:30",
    "max_capacity": 100
  }'
```
- List events
```
curl http://localhost:8000/api/events
```
- Register attendee
```
curl -X POST http://localhost:8000/api/events/1/register \
  -H 'Content-Type: application/json' \
  -d '{"name": "Alice", "email": "alice@example.com"}'
```
- List attendees (paginated)
```
curl 'http://localhost:8000/api/events/1/attendees?page=1&per_page=10'
```

Swagger/OpenAPI
- Open file backend/openapi.yaml in an editor or online viewer.

Notes / Assumptions
- Duplicate registration prevented by service check and DB unique index (event_id, email)
- Capacity enforced under transaction lockForUpdate
- SQLite chosen for simplicity; switch to Postgres via .env and config/database.php

Loom Walkthrough
- Record and attach a Loom link demonstrating end-to-end flows



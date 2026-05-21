# Copilot Instructions - Kalender (Calendar) Application

## Project Overview
**Kalender** is a CodeIgniter 4 event management application for tracking meetings and activities. It uses FullCalendar.js frontend with a PHP/MySQL backend.

- **Framework:** CodeIgniter 4 (PHP 8.2+)
- **Database:** MySQL with timestamps on events
- **Frontend:** FullCalendar 6, Tailwind CSS, Bootstrap Icons
- **Testing:** PHPUnit with CodeIgniter test framework

---

## Architecture & Data Flow

### Core Components

**1. Event Model** (`app/Models/EventModel.php`)
- Primary model with `events` table
- Key fields: `nama_rapat`, `jenis_kegiatan` (ENUM), `tim`, `ruangan`, `start`, `end`, `color`
- **Custom methods** not standard Model operations:
  - `getEventsForCalendar(filters)` - Returns FullCalendar-compatible JSON format with `extendedProps`
  - `getStatistikBulanIni()` - Aggregates event counts by type for current month
  - Uses query builder `$this->db->table()` for complex filters
- Validation rules defined as class properties (validationRules array)

**2. Kalender Controller** (`app/Controllers/Kalender.php`)
- Routes all calendar operations
- **Key endpoints:**
  - `GET /kalender` - Render calendar UI with monthly statistics
  - `GET /kalender/events` - JSON API with query filters (jenis_kegiatan, tim, ruangan)
  - `POST /kalender/store` - Create event with validation
  - `DELETE /kalender/delete/:id` - Remove event
  - `GET /kalender/statistik` - Monthly stats JSON

**3. Router** (`app/Config/Routes.php`)
- RESTful pattern: static routes for each action
- Filters query params into MODEL methods, not route params

### Data Flow
1. Frontend calls API endpoints with filter query params
2. Controller validates & passes filters to Model methods
3. Model builds query, returns formatted data (or validation errors as JSON)
4. Controller returns JSON responses for AJAX, view data for page renders

---

## Development Patterns & Conventions

### Event Type System
**Jenis Kegiatan** (Activity Type) - ENUM constraint in DB:
```php
'Rapat Online', 'Rapat Offline', 'Rapat Hybrid', 'Perjalanan'
```
- Used for filtering, statistics, and color coding
- Must match exactly (case-sensitive)
- When adding new types, update: migration enum, Model validation rules, statistics logic

### Color Mapping
Events are color-coded by jenis_kegiatan:
- Store `color` as hex value in DB (default `#0d6efd` blue)
- FullCalendar uses `backgroundColor` & `borderColor` in JSON output
- Frontend CSS has gradient backgrounds per type (see calendar.html)

### Response Formats
**Validation Errors:**
```php
return $this->response->setStatusCode(422)->setJSON([
    'status'  => 'error',
    'message' => $this->validator->getErrors(),
]);
```
**Success Responses:**
```php
return $this->response->setJSON(['status' => 'success', 'data' => $data]);
```

### Query Builder Pattern
Always use `$this->db->table()` for complex queries, not Model chaining:
```php
$builder = $this->db->table($this->table);
$builder->select(...)->whereIn(...)->get()->getResultArray();
```

---

## Testing & Database

### Running Tests
```bash
composer test  # Runs phpunit
```
Tests use CodeIgniter's `CIUnitTestCase` and can access database/config.

### Migrations
- Location: `app/Database/Migrations/`
- Run: `php spark migrate`
- Current: `2026-02-23-132332_CreateEventsTable.php` sets up events table
- New migrations: Use CI4 forge API (`$this->forge->addField()`, `createTable()`)

### Environment Setup
- Copy `env` to `.env`
- Configure: `app.baseURL`, database credentials (hostname, username, password, database)
- Default DB driver: MySQLi on port 3306, charset utf8mb4

---

## Common Tasks

### Add New Event Field
1. Create migration to add column to events table
2. Update `EventModel::$allowedFields` array
3. Add validation rule if needed
4. Update frontend form & FullCalendar display logic

### Filter Events by New Criteria
1. Add parameter to `Kalender::getEvents()` request parsing
2. Extend `EventModel::getEventsForCalendar()` with `whereIn()` or custom condition
3. Tests should verify filters reduce result count correctly

### Customize Statistics
- Edit `EventModel::getStatistikBulanIni()` date/grouping logic
- Returns keyed array (keys MUST match display widget IDs in view)
- Statistics render on page load in `Kalender::index()`

---

## Key Gotchas

- **Timestamp handling:** FullCalendar expects ISO8601 format (`Y-m-d H:i:s` from DB works)
- **Enum validation:** jenis_kegiatan uses strict `in_list[]` rule; typos break filtering
- **View sections:** Use `<?= $this->section('name') ?>` not `<?= $this->renderSection() ?>` for content
- **JSON responses must use:** `$this->response->setJSON()` not `json_encode()` for proper headers

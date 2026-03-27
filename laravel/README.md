# PHP API Endpoint (Laravel Version)

Laravel framework implementation of the API endpoint with data processing and database operations.

## Project Structure

```
laravel/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── DataController.php  (Request handlers)
│   ├── Models/
│   │   └── DataRecord.php          (Database model)
│   └── Services/
│       └── DataProcessor.php       (Data transformation)
├── routes/
│   └── api.php                     (API routes)
├── database/
│   └── migrations/
│       └── 2026_03_27_000000_create_data_records_table.php
├── .env.example
└── README.md
```

## Requirements

- PHP 8.1 or higher
- Composer
- Laravel 10+
- MySQL, PostgreSQL, or SQLite

## Installation

### 1. Create Laravel Project
```bash
composer create-project laravel/laravel data-api
cd data-api
```

### 2. Copy Files
Copy the Laravel files from this directory into your Laravel project:
- `app/Http/Controllers/DataController.php`
- `app/Models/DataRecord.php`
- `app/Services/DataProcessor.php`
- `routes/api.php`
- `database/migrations/`

### 3. Install Dependencies
```bash
composer install
```

### 4. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

Configure your database in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=api_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Migrations
```bash
php artisan migrate
```

## Running the Server

### Development Mode
```bash
php artisan serve
```

Server runs on `http://localhost:8000`

### Production Mode
Use Apache, Nginx, or your preferred web server.

## API Endpoints

### 1. POST /api/data
Processes data and stores it in the database

**cURL Example:**
```bash
curl -X POST http://localhost:8000/api/data \
  -H "Content-Type: application/json" \
  -d '{
    "source": "sales-system",
    "value": "500",
    "metadata": {
      "currency": "USD",
      "region": "US-WEST"
    }
  }'
```

**Response (201):**
```json
{
  "success": true,
  "message": "Data processed and stored successfully",
  "data": {
    "id": 1,
    "processedData": {
      "source": "sales-system",
      "value": "500",
      "processed_value": 550,
      "metadata": {
        "currency": "USD",
        "region": "US-WEST",
        "processorVersion": "1.0.0",
        "environment": "development",
        "timestamp": "2026-03-27T11:30:00+00:00"
      },
      "processing_time": 45
    },
    "timestamp": "2026-03-27T11:30:00+00:00"
  }
}
```

### 2. GET /api/data
List all data records (paginated)

**cURL Example:**
```bash
curl http://localhost:8000/api/data
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "data": [...],
    "links": {...},
    "meta": {...}
  }
}
```

### 3. GET /api/data/:id
Retrieve data by ID

**cURL Example:**
```bash
curl http://localhost:8000/api/data/1
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "source": "sales-system",
    "value": "500",
    "processed_value": 550,
    "metadata": {...},
    "processing_time": 45,
    "created_at": "2026-03-27T11:30:00.000000Z",
    "updated_at": "2026-03-27T11:30:00.000000Z"
  }
}
```

### 4. PUT /api/data/:id
Update data

**cURL Example:**
```bash
curl -X PUT http://localhost:8000/api/data/1 \
  -H "Content-Type: application/json" \
  -d '{
    "source": "updated-source",
    "value": "750"
  }'
```

**Response (200):**
```json
{
  "success": true,
  "message": "Data updated successfully",
  "data": {...}
}
```

### 5. DELETE /api/data/:id
Delete data

**cURL Example:**
```bash
curl -X DELETE http://localhost:8000/api/data/1
```

**Response (200):**
```json
{
  "success": true,
  "message": "Data deleted successfully"
}
```

### 6. GET /health
Health check endpoint

**cURL Example:**
```bash
curl http://localhost:8000/api/health
```

**Response:**
```json
{
  "status": "ok",
  "timestamp": "2026-03-27T11:30:00+00:00",
  "uptime": 234
}
```

## File Descriptions

### `routes/api.php`
API route definitions:
- POST /api/data - Create/process data
- GET /api/data - List all records
- GET /api/data/:id - Get single record
- PUT /api/data/:id - Update record
- DELETE /api/data/:id - Delete record

### `app/Http/Controllers/DataController.php`
Main controller handling:
- `processData()` - Process and store new data
- `getData()` - Retrieve single record
- `listAll()` - Retrieve all records (paginated)
- `updateData()` - Update existing record
- `deleteData()` - Delete record

### `app/Models/DataRecord.php`
Eloquent model with:
- Automatic timestamps
- Metadata JSON casting
- Query scopes (bySource, recent)
- Table indexing

### `app/Services/DataProcessor.php`
Data processing pipeline:
- Input validation
- Data transformation
- Metadata enrichment
- Processing metrics

### `database/migrations/`
Database migration:
- Creates `data_records` table
- Sets up indexes
- Defines JSON metadata column

## Error Handling

Standard error responses:

```json
{
  "success": false,
  "message": "Error description",
  "error": "Detailed error message"
}
```

**HTTP Status Codes:**
- `201` - Created successfully
- `200` - OK
- `422` - Validation failed
- `404` - Not found
- `500` - Server error

## Testing

### Using Artisan Tinker
```bash
php artisan tinker

# Create a record
$record = App\Models\DataRecord::create([
    'source' => 'test',
    'value' => '100',
    'processed_value' => 110
]);

# Query records
App\Models\DataRecord::all();
App\Models\DataRecord::recent()->take(5)->get();
```

### Using Tests
Create a test file:
```bash
php artisan make:test DataControllerTest
```

## Useful Artisan Commands

```bash
# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Clear cache
php artisan cache:clear

# Show all routes
php artisan route:list

# Create controller (if needed)
php artisan make:controller DataController

# Create model (if needed)
php artisan make:model DataRecord

# Create migration (if needed)
php artisan make:migration create_data_records_table
```

## Advanced Features

### Authentication (Optional)
Add authentication to your API:
```bash
php artisan make:auth
php artisan make:policy DataRecordPolicy
```

### Rate Limiting
Add to `routes/api.php`:
```php
Route::middleware('throttle:60,1')->group(function () {
    Route::post('/data', [DataController::class, 'processData']);
});
```

### Logging
Customize logging in `config/logging.php` and use:
```php
\Log::info('User action', ['user_id' => $userId]);
\Log::error('Processing failed', ['error' => $exception]);
```

### Database Seeders
Create test data:
```bash
php artisan make:seeder DataRecordSeeder
```

## Deploying to Production

### Environment Setup
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Generate strong `APP_KEY`

### Optimization
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Running on Server
- Use Apache with mod_rewrite or Nginx
- Configure web root to `/public`
- Set proper file permissions
- Use process manager (PM2, Supervisor)

## Comparison: Native PHP vs Laravel

| Feature | Native PHP | Laravel |
|---------|-----------|---------|
| Setup | Instant | Requires setup |
| Dependencies | None | Multiple packages |
| Code Organization | Manual | Automatic |
| ORM | Manual queries | Eloquent ORM |
| Authentication | Manual | Built-in |
| Testing | Manual | PHPUnit included |
| Documentation | Basic | Extensive |
| Best For | Learning, Simple APIs | Complex applications |

## Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [API Resources](https://laravel.com/docs/eloquent-resources)
- [Testing](https://laravel.com/docs/testing)

---

Created: March 27, 2026

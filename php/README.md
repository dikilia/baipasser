# PHP API Endpoint (Native PHP Version)

Pure PHP implementation of the API endpoint with data processing and database operations.

## Project Structure

```
php/
├── config/
│   ├── Database.php        (Database service)
│   └── Router.php          (HTTP router)
├── controllers/
│   └── DataController.php  (Request handlers)
├── middleware/
│   └── ValidationMiddleware.php (Request validation)
├── services/
│   └── DataProcessor.php   (Data transformation)
├── index.php               (Entry point)
├── .htaccess               (Apache routing)
└── README.md
```

## Requirements

- PHP 7.4 or higher
- Apache with mod_rewrite enabled (for .htaccess routing)
- OR PHP built-in server for development

## Installation

No external dependencies required for native PHP version!

## Running the Server

### Using PHP Built-in Server (Development)
```bash
cd php
php -S localhost:8000
```

Server runs on `http://localhost:8000`

### Using Apache
1. Place the `php/` folder in your web root
2. Access via your Apache domain

## API Endpoints

### 1. POST /api/data
Processes data and stores it in the database

**cURL Example:**
```bash
curl -X POST http://localhost:8000/api/data \
  -H "Content-Type: application/json" \
  -d '{
    "source": "sales-system",
    "value": 500,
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
    "id": "data_records_1",
    "processedData": {
      "source": "sales-system",
      "value": 500,
      "processedValue": 550,
      "metadata": {
        "currency": "USD",
        "region": "US-WEST",
        "processorVersion": "1.0.0",
        "environment": "development"
      },
      "timestamp": "2026-03-27T11:30:00+00:00",
      "processingTime": 45
    },
    "timestamp": "2026-03-27T11:30:00+00:00"
  }
}
```

### 2. GET /api/data/:id
Retrieves processed data by ID

**cURL Example:**
```bash
curl http://localhost:8000/api/data/data_records_1
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": "data_records_1",
    "source": "sales-system",
    "value": 500,
    "processedValue": 550,
    "metadata": {...},
    "timestamp": "2026-03-27T11:30:00+00:00",
    "processingTime": 45
  }
}
```

### 3. GET /health
Health check endpoint

**cURL Example:**
```bash
curl http://localhost:8000/health
```

**Response:**
```json
{
  "status": "ok",
  "timestamp": "2026-03-27T11:30:00+00:00",
  "uptime": 234
}
```

## Request/Response Format

### Request Body Fields
```json
{
  "source": "string (required) - data source identifier",
  "value": "number or string (required) - data value",
  "metadata": "object (optional) - additional metadata"
}
```

### Data Processing Pipeline

1. **Validation**: Request is validated by `ValidationMiddleware.php`
   - Check required fields
   - Validate data types
   - Check field lengths

2. **Processing**: Data is transformed by `DataProcessor.php`
   - Input validation
   - Data transformation (add 10% to numbers, uppercase strings with prefix)
   - Metadata enrichment

3. **Storage**: Processed data is stored via `Database.php`
   - In-memory storage for development
   - Can be connected to real database (MySQL, PostgreSQL, etc.)

4. **Response**: Client receives result with processing metrics

## File Descriptions

### `index.php`
Main entry point that:
- Sets up routes
- Handles middleware
- Logs requests
- Dispatches to controllers

### `config/Router.php`
Custom HTTP router that:
- Supports GET, POST, PUT, DELETE methods
- Handles parameterized routes (e.g., `/api/data/:id`)
- Matches routes using regex patterns

### `config/Database.php`
Database service that:
- Manages records in memory (development)
- Provides CRUD operations
- Logs database operations

### `middleware/ValidationMiddleware.php`
Validates incoming requests:
- Required field checking
- Type validation
- Length validation

### `services/DataProcessor.php`
Processes and transforms data:
- Input validation
- Numeric transformations (add 10%)
- String transformations (uppercase + prefix)
- Metadata enrichment

### `controllers/DataController.php`
Handles HTTP requests:
- Process data endpoint
- Retrieve data endpoint
- Error handling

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
- `201` - Data created successfully
- `200` - Request successful
- `400` - Bad request (validation error)
- `404` - Resource not found
- `500` - Internal server error

## Testing

### Test with cURL

```bash
# Test 1: Create data
curl -X POST http://localhost:8000/api/data \
  -H "Content-Type: application/json" \
  -d '{"source":"test","value":100}'

# Test 2: Get data
curl http://localhost:8000/api/data/data_records_1

# Test 3: Health check
curl http://localhost:8000/health

# Test 4: Invalid request
curl -X POST http://localhost:8000/api/data \
  -H "Content-Type: application/json" \
  -d '{"value":100}'
```

## Comparison: Native PHP vs Laravel

| Feature | Native PHP | Laravel |
|---------|-----------|---------|
| Setup Time | Instant | Requires composer |
| Dependencies | None | Multiple packages |
| File Size | Minimal | Large |
| Learning Curve | Low | Medium |
| Built-in Features | Basic | Extensive |
| Best For | Simple APIs, Learning | Complex applications |

## Next Steps

### To Connect Real Database (MySQL)
1. Modify `config/Database.php`
2. Add PDO/MySQLi connection code
3. Replace in-memory storage with SQL queries

### Example MySQL Connection in Database.php:
```php
private $pdo;

public function __construct() {
    $this->pdo = new PDO('mysql:host=localhost;dbname=api_db', 'user', 'password');
}

public function insert($table, $data) {
    $columns = implode(',', array_keys($data));
    $placeholders = implode(',', array_fill(0, count($data), '?'));
    
    $stmt = $this->pdo->prepare("INSERT INTO $table ($columns) VALUES ($placeholders)");
    $stmt->execute(array_values($data));
    
    return $this->pdo->lastInsertId();
}
```

### To Add Authentication
1. Create `middleware/AuthMiddleware.php`
2. Add authentication logic
3. Apply middleware to protected routes

### To Use Laravel Instead
See `../laravel/README.md` for the Laravel version with:
- Full eloquent ORM
- Built-in authentication
- Migration support
- Artisan CLI tools

---

Created: March 27, 2026

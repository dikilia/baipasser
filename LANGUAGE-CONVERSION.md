# API Endpoint - Language Conversion Guide

This guide shows how to convert the Express TypeScript route to PHP and provides multiple PHP implementations.

## Quick Comparison

| Framework | Language | File | Browser Ready | Setup Time | Database |
|-----------|----------|------|----------------|------------|----------|
| **Express** | TypeScript | `src/api/data.route.ts` | Run: `npm run dev` | npm install | In-memory |
| **Native PHP** | PHP | `php/index.php` | Run: `php -S localhost:8000` | No setup | In-memory/MySQL |
| **Laravel** | PHP | `laravel/routes/api.php` | Run: `php artisan serve` | composer install | MySQL/PostgreSQL |

## Conversion: TypeScript Express → PHP

### Original TypeScript (Node.js/Express)
```typescript
// src/api/data.route.ts
import { Router, Request, Response } from 'express';
import { DataController } from '../controllers/data.controller';

const router = Router();
const dataController = new DataController();

router.post('/api/data', validateRequest, (req: Request, res: Response) => {
  dataController.processData(req, res);
});

router.get('/api/data/:id', (req: Request, res: Response) => {
  dataController.getData(req, res);
});

export default router;
```

### Converted to Native PHP
```php
// php/index.php
require_once __DIR__ . '/config/Router.php';
require_once __DIR__ . '/controllers/DataController.php';

$router = new Router();

$router->post('/api/data', function() {
    $controller = new DataController($db);
    $controller->processData(json_decode(file_get_contents('php://input'), true));
});

$router->get('/api/data/:id', function($id) {
    $controller = new DataController($db);
    $controller->getData($id);
});

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
```

### Converted to Laravel (PHP Framework)
```php
// laravel/routes/api.php
use App\Http\Controllers\DataController;

Route::post('/api/data', [DataController::class, 'processData']);
Route::get('/api/data/{id}', [DataController::class, 'getData']);
```

## Key Changes from TypeScript to PHP

### 1. Request Handling

**TypeScript (Express):**
```typescript
(req: Request, res: Response) => {
  const { source, value } = req.body;
  res.status(201).json({ data: ... });
}
```

**PHP (Native):**
```php
$input = json_decode(file_get_contents('php://input'), true);
$source = $input['source'];
http_response_code(201);
echo json_encode(['data' => ...]);
```

**Laravel:**
```php
public function processData(Request $request)
{
    $validated = $request->validate(['source' => 'required']);
    return response()->json(['data' => ...], 201);
}
```

### 2. Type Definitions

**TypeScript:**
```typescript
interface Request {
  body: any;
  params: any;
}

interface DataController {
  processData(req: Request, res: Response): Promise<void>;
}
```

**PHP (No type hints needed):**
```php
class DataController {
    public function processData($input) {
        // $input is already an array
    }
}
```

**Laravel (With type hints):**
```php
class DataController {
    public function processData(Request $request): JsonResponse
    {
        // Type hints for better IDE support
    }
}
```

### 3. Middleware

**TypeScript (Express):**
```typescript
router.post('/api/data', validateRequest, callback);
```

**PHP (Native):**
```php
$validation = ValidationMiddleware::validateRequest($input);
if (!$validation['valid']) {
    http_response_code(400);
    echo json_encode($validation['error']);
    return;
}
```

**Laravel:**
```php
Route::post('/api/data', [DataController::class, 'processData'])
    ->middleware('api');
```

### 4. Error Handling

**TypeScript:**
```typescript
try {
  // ...
} catch (error) {
  res.status(500).json({
    success: false,
    error: error instanceof Error ? error.message : 'Unknown error'
  });
}
```

**PHP (Native):**
```php
try {
    // ...
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
```

**Laravel:**
```php
try {
    // ...
} catch (Exception $e) {
    \Log::error($e->getMessage());
    return response()->json(['error' => $e->getMessage()], 500);
}
```

### 5. Database Operations

**TypeScript:**
```typescript
const result = await this.db.insert('data_records', processedData);
```

**PHP (Native):**
```php
$result = $this->db->insert('data_records', $processedData);
```

**Laravel (Using Eloquent ORM):**
```php
$record = DataRecord::create($processedData);
```

## File Structure Comparison

### TypeScript/Express
```
src/
├── api/
│   └── data.route.ts
├── controllers/
│   └── data.controller.ts
├── services/
│   └── data.processor.ts
├── database/
│   └── db.service.ts
└── server.ts
```

### Native PHP
```
php/
├── config/
│   ├── Router.php
│   └── Database.php
├── controllers/
│   └── DataController.php
├── middleware/
│   └── ValidationMiddleware.php
├── services/
│   └── DataProcessor.php
└── index.php
```

### Laravel
```
laravel/
├── app/
│   ├── Http/Controllers/
│   │   └── DataController.php
│   ├── Models/
│   │   └── DataRecord.php
│   └── Services/
│       └── DataProcessor.php
├── routes/
│   └── api.php
└── database/migrations/
```

## API Endpoint Comparison

All three versions expose the same endpoints:

### Create Data
```bash
# All versions
curl -X POST http://localhost:PORT/api/data \
  -H "Content-Type: application/json" \
  -d '{"source":"test","value":100}'
```

| Version | Port | Command |
|---------|------|---------|
| Express | 3000 | `npm run dev` |
| Native PHP | 8000 | `php -S localhost:8000` |
| Laravel | 8000 | `php artisan serve` |

### Retrieve Data
```bash
# All versions
curl http://localhost:PORT/api/data/1
```

## Choosing a Version

### Use **Express/TypeScript** if:
- You want JavaScript/TypeScript
- You prefer async/await patterns
- You need a single language frontend + backend
- You're building a Node.js ecosystem

### Use **Native PHP** if:
- You want pure PHP with no dependencies
- You're learning PHP basics
- You need minimal setup
- You prefer simple, readable code

### Use **Laravel** if:
- You need an enterprise framework
- You want built-in ORM (Eloquent)
- You need authentication/authorization
- You prefer convention over configuration
- You want extensive ecosystem support

## Converting Between Versions

### Express → Native PHP
1. Replace route definitions with Router class
2. Replace controllers with PHP classes
3. Replace type interfaces with PHP arrays
4. Use `json_decode()` instead of automatic body parsing
5. Replace async/await with standard PHP execution

### Express → Laravel
1. Use Laravel's route syntax
2. Replace controllers (mostly structural change)
3. Use Eloquent ORM instead of custom database layer
4. Let Laravel handle middleware
5. Use Laravel's validation system

### Native PHP → Laravel
1. Move code to Laravel project structure
2. Use Eloquent models instead of Database class
3. Use Request/Response classes
4. Let routing system handle dispatch
5. Add migrations for schema

## Testing Across Versions

### Create Data (Test all versions)
```bash
for version in 3000 8000/native 8000/laravel; do
  curl -X POST http://localhost:$version/api/data \
    -H "Content-Type: application/json" \
    -d '{"source":"test","value":100}'
done
```

### Health Check
```bash
curl http://localhost:PORT/health
```

## Performance Notes

| Aspect | Express | Native PHP | Laravel |
|--------|---------|-----------|---------|
| Startup Time | Medium | Instant | Slow |
| Per-Request | Fast | Medium | Medium |
| Memory Usage | Medium | Low | High |
| Scalability | Excellent | Fair | Good |

## Next Steps

1. **Choose your version** based on your needs
2. **Read the specific README** in the chosen folder:
   - `nodejs/README.md` (Express)
   - `php/README.md` (Native)
   - `laravel/README.md` (Laravel)
3. **Follow setup instructions** for your platform
4. **Test endpoints** with provided curl commands
5. **Extend functionality** as needed

## Additional Resources

- **Express/TypeScript**: See `nodejs/README.md`
- **Native PHP**: See `php/README.md`
- **Laravel**: See `laravel/README.md`

---

Created: March 27, 2026
Last Updated: March 27, 2026

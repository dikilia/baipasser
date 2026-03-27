# Custom API Endpoint

A Node.js/Express API with TypeScript that processes data, applies transformations, and stores it in a database.

## Project Structure

```
src/
├── api/              # API routes
│   └── data.route.ts
├── controllers/      # Request handlers
│   └── data.controller.ts
├── database/         # Database service
│   └── db.service.ts
├── middleware/       # Express middleware
│   └── validation.middleware.ts
├── services/         # Business logic
│   └── data.processor.ts
└── server.ts        # Main server file
```

## Getting Started

### Prerequisites
- Node.js 16+ 
- npm or yarn

### Installation

```bash
npm install
```

### Running the Server

**Development mode (with file watching):**
```bash
npm run dev
```

**Production mode:**
```bash
npm start
```

The server will start on `http://localhost:3000`

## API Endpoints

### 1. POST /api/data
Processes data and stores it in the database

**Request:**
```bash
curl -X POST http://localhost:3000/api/data \
  -H "Content-Type: application/json" \
  -d '{
    "source": "my-application",
    "value": 100,
    "metadata": {
      "userId": "user123",
      "action": "purchase"
    }
  }'
```

**Request Body:**
```json
{
  "source": "string (required)",
  "value": "number or string (required)",
  "metadata": "object (optional)"
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Data processed and stored successfully",
  "data": {
    "id": "data_records_1",
    "processedData": {
      "source": "my-application",
      "value": 100,
      "processedValue": 110,
      "metadata": {
        "userId": "user123",
        "action": "purchase",
        "processorVersion": "1.0.0",
        "environment": "development"
      },
      "timestamp": "2026-03-27T11:30:00.000Z",
      "processingTime": 126
    },
    "timestamp": "2026-03-27T11:30:00.000Z"
  }
}
```

### 2. GET /api/data/:id
Retrieves processed data by ID

**Request:**
```bash
curl http://localhost:3000/api/data/data_records_1
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": "data_records_1",
    "source": "my-application",
    "value": 100,
    "processedValue": 110,
    "metadata": {...},
    "timestamp": "2026-03-27T11:30:00.000Z",
    "processingTime": 126
  }
}
```

### 3. GET /health
Health check endpoint

**Request:**
```bash
curl http://localhost:3000/health
```

**Response:**
```json
{
  "status": "ok",
  "timestamp": "2026-03-27T11:30:00.000Z",
  "uptime": 123.456
}
```

## Data Processing Pipeline

1. **Validation**: Request is validated by `validation.middleware.ts`
2. **Processing**: Data is transformed by `data.processor.ts`
   - Input validation
   - Data transformation (add 10% to numbers, uppercase strings with prefix)
   - Metadata enrichment
3. **Storage**: Processed data is stored via `db.service.ts`
4. **Response**: Client receives result with processing metrics

## Building for Production

```bash
npm run build
```

This generates compiled JavaScript in the `dist/` directory.

## Features

- ✅ TypeScript support with strict type checking
- ✅ Express.js framework
- ✅ Data validation middleware
- ✅ Database integration layer
- ✅ Error handling
- ✅ Request logging
- ✅ Health check endpoint
- ✅ Processing pipeline with metrics

## Error Handling

The API returns standardized error responses:

```json
{
  "success": false,
  "message": "Error description",
  "error": "Detailed error message (in development mode)"
}
```

**Common HTTP Status Codes:**
- `201` - Data created successfully
- `200` - Request successful
- `400` - Bad request (validation error)
- `404` - Resource not found
- `500` - Internal server error

## Next Steps

To customize this API:

1. **Modify data processing** in `src/services/data.processor.ts`
2. **Add new routes** by creating files in `src/api/`
3. **Connect real database** by updating `src/database/db.service.ts`
4. **Add authentication** by creating middleware in `src/middleware/`
5. **Add more validation** in `src/middleware/validation.middleware.ts`

---

Created: March 27, 2026

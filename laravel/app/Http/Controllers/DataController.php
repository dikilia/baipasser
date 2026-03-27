<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataRecord;
use App\Services\DataProcessor;
use Illuminate\Http\JsonResponse;

class DataController extends Controller
{
    protected $processor;

    public function __construct(DataProcessor $processor)
    {
        $this->processor = $processor;
    }

    /**
     * Process incoming data, transform it, and store in database
     *
     * POST /api/data
     */
    public function processData(Request $request): JsonResponse
    {
        try {
            // Validate request
            $validated = $request->validate([
                'source' => 'required|string|max:100',
                'value' => 'required|string|numeric',
                'metadata' => 'nullable|array'
            ]);

            // Process the data
            $processedData = $this->processor->process($validated);

            // Store in database
            $record = DataRecord::create($processedData);

            return response()->json([
                'success' => true,
                'message' => 'Data processed and stored successfully',
                'data' => [
                    'id' => $record->id,
                    'processedData' => $record->toArray(),
                    'timestamp' => now()->toIso8601String()
                ]
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            \Log::error('Error processing data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to process data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Retrieve data by ID
     *
     * GET /api/data/:id
     */
    public function getData(string $id): JsonResponse
    {
        try {
            $record = DataRecord::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $record
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found'
            ], 404);

        } catch (\Exception $e) {
            \Log::error('Error retrieving data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * List all data records
     *
     * GET /api/data
     */
    public function listAll(): JsonResponse
    {
        try {
            $records = DataRecord::paginate(15);

            return response()->json([
                'success' => true,
                'data' => $records
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Error listing data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to list data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update data
     *
     * PUT /api/data/:id
     */
    public function updateData(Request $request, string $id): JsonResponse
    {
        try {
            $record = DataRecord::findOrFail($id);
            
            $validated = $request->validate([
                'source' => 'string|max:100',
                'value' => 'string|numeric',
                'metadata' => 'array'
            ]);

            $record->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data updated successfully',
                'data' => $record
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Error updating data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete data
     *
     * DELETE /api/data/:id
     */
    public function deleteData(string $id): JsonResponse
    {
        try {
            $record = DataRecord::findOrFail($id);
            $record->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Error deleting data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
?>

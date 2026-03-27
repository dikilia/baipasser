<?php
/**
 * Data Controller
 * Handles data processing requests
 */

require_once __DIR__ . '/../services/DataProcessor.php';

class DataController {
    private $db;
    private $processor;

    public function __construct($db) {
        $this->db = $db;
        $this->processor = new DataProcessor();
    }

    /**
     * Process incoming data, transform it, and store in database
     */
    public function processData($input) {
        try {
            // Extract input
            $source = $input['source'] ?? null;
            $value = $input['value'] ?? null;
            $metadata = $input['metadata'] ?? [];

            // Process the data
            $processedData = $this->processor->process([
                'source' => $source,
                'value' => $value,
                'metadata' => $metadata,
                'timestamp' => date('c')
            ]);

            // Store in database
            $result = $this->db->insert('data_records', $processedData);

            // Send response
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Data processed and stored successfully',
                'data' => [
                    'id' => $result['id'],
                    'processedData' => $processedData,
                    'timestamp' => date('c')
                ]
            ]);
        } catch (Exception $e) {
            error_log('Error processing data: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to process data',
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Retrieve data from database by ID
     */
    public function getData($id) {
        try {
            $data = $this->db->findById('data_records', $id);

            if (!$data) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Data not found'
                ]);
                return;
            }

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            error_log('Error retrieving data: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to retrieve data',
                'error' => $e->getMessage()
            ]);
        }
    }
}
?>

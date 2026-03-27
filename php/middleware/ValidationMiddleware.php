<?php
/**
 * Validation Middleware
 * Validates request body and headers
 */

class ValidationMiddleware {
    public static function validateRequest($data) {
        // Check if data is array
        if (!is_array($data)) {
            return [
                'valid' => false,
                'error' => [
                    'success' => false,
                    'message' => 'Request body must be JSON'
                ]
            ];
        }

        // Validate required fields
        if (!isset($data['source']) || !isset($data['value'])) {
            return [
                'valid' => false,
                'error' => [
                    'success' => false,
                    'message' => 'Missing required fields: source, value',
                    'required' => ['source', 'value']
                ]
            ];
        }

        // Validate field types
        if (!is_string($data['source'])) {
            return [
                'valid' => false,
                'error' => [
                    'success' => false,
                    'message' => 'Field "source" must be a string'
                ]
            ];
        }

        if (!is_string($data['value']) && !is_numeric($data['value'])) {
            return [
                'valid' => false,
                'error' => [
                    'success' => false,
                    'message' => 'Field "value" must be a string or number'
                ]
            ];
        }

        // Validate length
        if (strlen($data['source']) > 100) {
            return [
                'valid' => false,
                'error' => [
                    'success' => false,
                    'message' => 'Source must not exceed 100 characters'
                ]
            ];
        }

        return ['valid' => true];
    }
}
?>

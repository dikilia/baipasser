<?php

namespace App\Services;

use Carbon\Carbon;

class DataProcessor
{
    /**
     * Process data through multiple transformations
     */
    public function process(array $input): array
    {
        $startTime = microtime(true);

        // Step 1: Validate input
        $this->validateInput($input);

        // Step 2: Transform/process the data
        $processedValue = $this->transformData($input['value']);

        // Step 3: Enrich with metadata
        $enriched = $this->enrichData([
            'source' => $input['source'],
            'value' => $input['value'],
            'processed_value' => $processedValue,
            'metadata' => $input['metadata'] ?? [],
        ]);

        $processingTime = intval((microtime(true) - $startTime) * 1000);

        return array_merge($enriched, [
            'processing_time' => $processingTime
        ]);
    }

    /**
     * Validate input data
     */
    private function validateInput(array $input): void
    {
        if (empty($input['source'])) {
            throw new \Exception('Source is required and cannot be empty');
        }

        if (!isset($input['value'])) {
            throw new \Exception('Value is required');
        }
    }

    /**
     * Transform data based on type and content
     */
    private function transformData($value)
    {
        if (is_numeric($value)) {
            // Example: apply some calculation (add 10%)
            return $value * 1.1;
        }

        if (is_string($value)) {
            // Example: convert to uppercase and add prefix
            return 'PROCESSED_' . strtoupper($value);
        }

        return $value;
    }

    /**
     * Enrich data with additional metadata
     */
    private function enrichData(array $data): array
    {
        return array_merge($data, [
            'metadata' => array_merge($data['metadata'], [
                'processorVersion' => '1.0.0',
                'environment' => config('app.env'),
                'timestamp' => Carbon::now()->toIso8601String()
            ])
        ]);
    }
}
?>

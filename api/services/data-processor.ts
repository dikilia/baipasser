/**
 * Data Processor Service
 * Handles data transformation and validation
 */

export interface ProcessingInput {
  source: string;
  value: string | number;
  metadata?: Record<string, any>;
  timestamp: Date;
}

export interface ProcessedData {
  source: string;
  value: string | number;
  processedValue: string | number;
  metadata?: Record<string, any>;
  timestamp: Date;
  processingTime: number;
}

export class DataProcessor {
  /**
   * Process data through multiple transformations
   */
  async process(input: ProcessingInput): Promise<ProcessedData> {
    const startTime = Date.now();

    // Step 1: Validate input
    this.validateInput(input);

    // Step 2: Transform/process the data
    const processedValue = await this.transformData(input.value);

    // Step 3: Enrich with metadata
    const enriched = await this.enrichData({
      source: input.source,
      value: input.value,
      processedValue,
      metadata: input.metadata,
      timestamp: input.timestamp,
    });

    const processingTime = Date.now() - startTime;

    return {
      ...enriched,
      processingTime,
    };
  }

  /**
   * Validate input data
   */
  private validateInput(input: ProcessingInput): void {
    if (!input.source || input.source.trim() === '') {
      throw new Error('Source is required and cannot be empty');
    }

    if (input.value === null || input.value === undefined) {
      throw new Error('Value is required');
    }

    if (!input.timestamp) {
      throw new Error('Timestamp is required');
    }
  }

  /**
   * Transform data based on type and content
   */
  private async transformData(value: string | number): Promise<string | number> {
    // Simulate async processing
    await new Promise((resolve) => setTimeout(resolve, 50));

    if (typeof value === 'number') {
      // Example: apply some calculation
      return value * 1.1; // Add 10%
    }

    if (typeof value === 'string') {
      // Example: convert to uppercase and add prefix
      return `PROCESSED_${value.toUpperCase()}`;
    }

    return value;
  }

  /**
   * Enrich data with additional metadata
   */
  private async enrichData(data: any): Promise<any> {
    await new Promise((resolve) => setTimeout(resolve, 25));

    return {
      ...data,
      metadata: {
        ...(data.metadata || {}),
        processorVersion: '1.0.0',
        environment: process.env.NODE_ENV || 'development',
      },
    };
  }
}

import { Request, Response } from 'express';
import { Database } from '../database/db.service';
import { DataProcessor } from '../services/data.processor';

export class DataController {
  private db: Database;
  private processor: DataProcessor;

  constructor() {
    this.db = new Database();
    this.processor = new DataProcessor();
  }

  /**
   * Process incoming data, transform it, and store in database
   */
  async processData(req: Request, res: Response): Promise<void> {
    try {
      const { source, value, metadata } = req.body;

      // Process the data
      const processedData = await this.processor.process({
        source,
        value,
        metadata,
        timestamp: new Date(),
      });

      // Store in database
      const result = await this.db.insert('data_records', processedData);

      res.status(201).json({
        success: true,
        message: 'Data processed and stored successfully',
        data: {
          id: result.id,
          processedData,
          timestamp: new Date().toISOString(),
        },
      });
    } catch (error) {
      console.error('Error processing data:', error);
      res.status(500).json({
        success: false,
        message: 'Failed to process data',
        error: error instanceof Error ? error.message : 'Unknown error',
      });
    }
  }

  /**
   * Retrieve data from database by ID
   */
  async getData(req: Request, res: Response): Promise<void> {
    try {
      const { id } = req.params;
      const data = await this.db.findById('data_records', id);

      if (!data) {
        res.status(404).json({
          success: false,
          message: 'Data not found',
        });
        return;
      }

      res.status(200).json({
        success: true,
        data,
      });
    } catch (error) {
      console.error('Error retrieving data:', error);
      res.status(500).json({
        success: false,
        message: 'Failed to retrieve data',
        error: error instanceof Error ? error.message : 'Unknown error',
      });
    }
  }
}

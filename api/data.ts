import { VercelRequest, VercelResponse } from '@vercel/node';
import { DataProcessor } from './services/data-processor';
import { Database } from './services/db-service';

const db = new Database();
const processor = new DataProcessor();

export default async (req: VercelRequest, res: VercelResponse) => {
  // Set CORS headers
  res.setHeader('Content-Type', 'application/json');
  res.setHeader('Access-Control-Allow-Credentials', 'true');
  res.setHeader('Access-Control-Allow-Origin', '*');
  res.setHeader('Access-Control-Allow-Methods', 'GET,OPTIONS,PATCH,DELETE,POST,PUT');
  res.setHeader(
    'Access-Control-Allow-Headers',
    'X-CSRF-Token, X-Requested-With, Accept, Accept-Version, Content-Length, Content-MD5, Content-Type, Date, X-Api-Version'
  );

  // Handle OPTIONS
  if (req.method === 'OPTIONS') {
    res.status(200).end();
    return;
  }

  if (req.method === 'POST') {
    try {
      const { source, value, metadata } = req.body;

      // Validate
      if (!source || !value) {
        return res.status(400).json({
          success: false,
          message: 'Missing required fields: source, value',
          required: ['source', 'value'],
        });
      }

      // Process data
      const processedData = await processor.process({
        source,
        value,
        metadata,
        timestamp: new Date(),
      });

      // Store in database
      const result = await db.insert('data_records', processedData);

      return res.status(201).json({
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
      return res.status(500).json({
        success: false,
        message: 'Failed to process data',
        error: error instanceof Error ? error.message : 'Unknown error',
      });
    }
  }

  return res.status(405).json({
    success: false,
    message: 'Method not allowed',
    allowed: ['POST'],
  });
};

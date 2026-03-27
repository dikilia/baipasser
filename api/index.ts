import { VercelRequest, VercelResponse } from '@vercel/node';

export default (req: VercelRequest, res: VercelResponse) => {
  res.status(200).json({
    message: 'API Server Running on Vercel',
    version: '1.0.0',
    environment: process.env.NODE_ENV || 'production',
    endpoints: {
      health: 'GET /health',
      create_data: 'POST /api/data',
      get_data: 'GET /api/data?id=<id>',
    },
    documentation: 'https://github.com/yourusername/repository',
    timestamp: new Date().toISOString(),
  });
};

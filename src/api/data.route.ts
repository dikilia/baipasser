import { Router, Request, Response } from 'express';
import { DataController } from '../controllers/data.controller';
import { validateRequest } from '../middleware/validation.middleware';

const router = Router();
const dataController = new DataController();

/**
 * POST /api/data
 * Fetches data, processes information, and stores in database
 * 
 * Request body:
 * {
 *   "source": "string",
 *   "value": "number | string",
 *   "metadata": "object (optional)"
 * }
 */
router.post('/data', validateRequest, (req: Request, res: Response) => {
  dataController.processData(req, res);
});

/**
 * GET /api/data/:id
 * Retrieves processed data by ID
 */
router.get('/data/:id', (req: Request, res: Response) => {
  dataController.getData(req, res);
});

export default router;

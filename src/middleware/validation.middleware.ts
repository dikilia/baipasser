import { Request, Response, NextFunction } from 'express';

/**
 * Validation Middleware
 * Validates request body and headers
 */

export interface ValidatedRequest extends Request {
  validated?: boolean;
}

export function validateRequest(
  req: ValidatedRequest,
  res: Response,
  next: NextFunction
): void {
  try {
    const { source, value } = req.body;

    // Validate required fields
    if (!source || !value) {
      res.status(400).json({
        success: false,
        message: 'Missing required fields: source, value',
        required: ['source', 'value'],
      });
      return;
    }

    // Validate field types
    if (typeof source !== 'string') {
      res.status(400).json({
        success: false,
        message: 'Field "source" must be a string',
      });
      return;
    }

    if (typeof value !== 'string' && typeof value !== 'number') {
      res.status(400).json({
        success: false,
        message: 'Field "value" must be a string or number',
      });
      return;
    }

    // Validate length
    if (source.length > 100) {
      res.status(400).json({
        success: false,
        message: 'Source must not exceed 100 characters',
      });
      return;
    }

    req.validated = true;
    next();
  } catch (error) {
    res.status(400).json({
      success: false,
      message: 'Validation error',
      error: error instanceof Error ? error.message : 'Unknown error',
    });
  }
}

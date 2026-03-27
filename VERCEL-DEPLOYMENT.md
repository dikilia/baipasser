# Deploying API to Vercel

Complete guide for deploying your Express/TypeScript API to Vercel in minutes.

## Prerequisites

1. **Vercel Account** - Sign up at https://vercel.com
2. **GitHub Repository** - Push your code to GitHub
3. **Node.js 16+** - Ensure you have Node.js installed locally

## Step-by-Step Deployment

### 1. Prepare Your Repository

```bash
cd C:\api-project

# Initialize git (if not already done)
git init
git add .
git commit -m "Initial commit: API with Express/TypeScript"

# Add remote repository
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
git branch -M main
git push -u origin main
```

### 2. Install Vercel CLI (Optional but Recommended)

```bash
npm install -g vercel
```

### 3. Deploy to Vercel

#### Option A: Using Vercel CLI (Fast)
```bash
# Login to Vercel
vercel login

# Deploy
vercel --prod

# Follow the prompts:
# - Confirm project name
# - Set up and deploy? → Y
# - Which scope? → Your account
# - Link to existing project? → N (first time)
```

#### Option B: Using Vercel Dashboard (Easy)

1. Go to https://vercel.com/dashboard
2. Click **"Add New"** → **"Project"**
3. Select **"Import Git Repository"**
4. Search for your GitHub repo
5. Click **"Import"**
6. Configure project:
   - **Framework Preset**: Other (or Node.js)
   - **Build Command**: `npm run build` (auto-detected)
   - **Output Directory**: (Leave blank)
7. Click **"Deploy"**

#### Option C: Connect GitHub (Auto-Deploy)

1. Go to https://vercel.com/new
2. Connect your GitHub account
3. Select your repository
4. Vercel auto-detects settings
5. Click **"Deploy"**
6. Future pushes to `main` auto-deploy!

## Verification

### 1. Check Deployment Status

After deployment, Vercel provides:
- **Live URL**: `https://yourproject.vercel.app`
- **Git Integration**: Auto-deploys on push
- **Deployments**: View all deployment history

### 2. Test Your API

```bash
# Get your deployment URL from Vercel dashboard
# Example: https://my-api.vercel.app

# Test health endpoint
curl https://MY_URL.vercel.app/health

# Create data
curl -X POST https://MY_URL.vercel.app/api/data \
  -H "Content-Type: application/json" \
  -d '{"source":"test","value":100}'

# Retrieve data
curl https://MY_URL.vercel.app/api/data?id=data_records_1
```

### 3. Expected Responses

**Health Check:**
```json
{
  "status": "ok",
  "timestamp": "2026-03-27T12:00:00.000Z",
  "environment": "production",
  "uptime": 123.456
}
```

**Root Endpoint:**
```json
{
  "message": "API Server Running on Vercel",
  "version": "1.0.0",
  "environment": "production",
  "endpoints": {
    "health": "GET /health",
    "create_data": "POST /api/data",
    "get_data": "GET /api/data?id=<id>"
  }
}
```

## Environment Variables

### Set Environment Variables on Vercel

1. Go to **Project Settings** → **Environment Variables**
2. Add variables:
   ```
   NODE_ENV=production
   LOG_LEVEL=info
   ```
3. Redeploy for changes to take effect

### Using Environment Variables in Code

```typescript
const apiKey = process.env.API_KEY;
const logLevel = process.env.LOG_LEVEL;
```

## Project Structure for Vercel

```
api-project/
├── api/                           # Vercel Functions folder
│   ├── index.ts                  # Root endpoint
│   ├── health.ts                 # Health check
│   ├── data.ts                   # POST /api/data
│   └── data/[id].ts              # GET /api/data?id=<id>
├── src/                          # Source files (used by api/)
│   ├── services/
│   │   └── data.processor.ts
│   ├── database/
│   │   └── db.service.ts
│   ├── middleware/
│   │   └── validation.middleware.ts
│   └── ...
├── package.json
├── tsconfig.json
├── vercel.json                   # Vercel config
└── README.md
```

## Key Files

### `vercel.json`
Vercel configuration:
```json
{
  "version": 2,
  "builds": [
    {
      "src": "api/**/*.ts",
      "use": "@vercel/node"
    }
  ],
  "env": {
    "NODE_ENV": "production"
  }
}
```

### `api/` Folder
Vercel Functions - each file becomes an endpoint:
- `api/index.ts` → `/`
- `api/health.ts` → `/health`
- `api/data.ts` → `/api/data`
- `api/data/[id].ts` → `/api/data?id=<id>`

### `package.json`
Includes `@vercel/node` dependency:
```json
{
  "dependencies": {
    "@vercel/node": "^3.0.0"
  }
}
```

## Troubleshooting

### Build Failed
**Error**: `npm ERR! Cannot find module`
- **Solution**: 
  ```bash
  # Clear node_modules and reinstall
  rm -r node_modules package-lock.json
  npm install
  git add .
  git commit -m "Update dependencies"
  git push
  ```

### 404 Errors
**Error**: `Cannot find module 'express'`
- **Solution**:
  - Ensure `express` is in `dependencies` (not `devDependencies`)
  - Check `package.json` has all required packages

### Cold Start Issues
**Error**: Slow first request
- **Solution**: This is normal - serverless functions have cold starts
- Upgrade Vercel plan or use edge functions

### CORS Errors
**Error**: `Access-Control-Allow-Origin` missing
- **Solution**: Headers are already set in `api/data.ts` - check routing

### TypeScript Errors
**Error**: `TS errors during build`
- **Solution**:
  ```bash
  npm run build  # Test locally
  # Fix any errors shown
  git push  # Redeploy
  ```

## Performance Tips

### 1. Reduce Bundle Size
```bash
npm install --save-exact express@4.18.2
# Avoid large dependencies
```

### 2. Enable Caching
In `vercel.json`:
```json
{
  "headers": [
    {
      "source": "/api/health",
      "headers": [
        {
          "key": "Cache-Control",
          "value": "public, max-age=60"
        }
      ]
    }
  ]
}
```

### 3. Optimize Functions
- Keep functions under 50MB
- Use serverless-optimized packages
- Lazy-load heavy dependencies

## Scaling

### Free Tier Limits
- **Deployments**: Unlimited
- **Serverless Functions**: 12 per month
- **Execution Time**: 10 seconds
- **Memory**: 1024 MB
- **Concurrent Requests**: Limited

### Upgrade for Production
- **Pro Plan**: $20/month
  - 100 serverless function invocations
  - 60-second execution time
  - Custom domains
  - Priority support

## Monitoring

### Vercel Dashboard
- **Deployments**: View all versions
- **Analytics**: Request counts, errors
- **Functions**: Cold start time, execution time
- **Logs**: View request/error logs

### View Logs
```bash
# Local
vercel logs

# Or check Vercel dashboard → Deployments → Logs
```

## Custom Domain

1. Go to **Settings** → **Domains**
2. Add your domain (e.g., `api.example.com`)
3. Update DNS records as shown
4. Wait for DNS propagation (5-30 minutes)

## Rollback to Previous Version

1. Go to **Deployments** tab
2. Find previous deployment
3. Click **"Promote to Production"**

## Continuous Deployment

### Auto-Deploy on Push

Your Vercel project auto-deploys on push to `main`:

```bash
# Make changes
git add .
git commit -m "Update API"
git push origin main

# Vercel automatically deploys!
# Check: https://vercel.com/dashboard → Deployments
```

### Deploy Preview for Pull Requests

1. Create a pull request on GitHub
2. Vercel creates a preview deployment
3. Preview URL shown on PR
4. Test before merging
5. Merge to deploy to production

## Advanced: Using Vercel Edge Functions

For ultra-low latency:

```typescript
// api/data.edge.ts
import type { VercelRequest, VercelResponse } from '@vercel/node';

export const config = {
  runtime: 'edge',
};

export default (req: VercelRequest, res: VercelResponse) => {
  res.json({ message: 'Edge Function' });
};
```

## Next Steps

1. ✅ Deploy to Vercel
2. 📊 Monitor in dashboard
3. 🔧 Add custom domain
4. 🗄️ Connect database (Firebase, MongoDB, etc.)
5. 🔐 Add authentication
6. 📈 Scale to Pro plan if needed

## Useful Links

- **Vercel Dashboard**: https://vercel.com/dashboard
- **Vercel Docs**: https://vercel.com/docs
- **Node.js on Vercel**: https://vercel.com/docs/functions/serverless-functions/node-js
- **TypeScript Support**: https://vercel.com/docs/concepts/functions/serverless-functions/typescript

## Support

- **Vercel Support**: support@vercel.com
- **Community**: https://github.com/vercel/next.js/discussions
- **Status**: https://status.vercel.com

---

**Deployed API URL**: `https://YOUR_PROJECT.vercel.app`

**Last Updated**: March 27, 2026

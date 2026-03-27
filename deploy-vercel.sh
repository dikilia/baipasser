#!/bin/bash

# Quick Deployment to Vercel
# This script automates the entire deployment process

set -e

echo "🚀 Starting Vercel Deployment..."
echo ""

# Step 1: Check if git is initialized
if [ ! -d ".git" ]; then
  echo "📦 Initializing Git..."
  git init
  git add .
  git commit -m "Initial commit: API ready for Vercel"
fi

# Step 2: Check if Vercel CLI is installed
if ! command -v vercel &> /dev/null; then
  echo "📥 Installing Vercel CLI..."
  npm install -g vercel
fi

# Step 3: Install dependencies
echo "📚 Installing dependencies..."
npm install

# Step 4: Build project locally
echo "🔨 Building project..."
npm run build

# Step 5: Deploy to Vercel
echo "☁️  Deploying to Vercel..."
vercel --prod

echo ""
echo "✅ Deployment complete!"
echo "📍 Check your Vercel dashboard for the deployment URL"
echo ""
echo "📖 Documentation: See VERCEL-DEPLOYMENT.md for more info"

# GitHub Push Script for PowerShell
# This script initializes git and pushes to GitHub

Write-Host ""
Write-Host "====================================" -ForegroundColor Cyan
Write-Host "   Pushing to GitHub" -ForegroundColor Cyan
Write-Host "====================================" -ForegroundColor Cyan
Write-Host ""

# Navigate to project
Set-Location C:\api-project

# Configure git (one-time)
Write-Host "1️⃣  Configuring Git..." -ForegroundColor Green
git config --global user.name "Your GitHub Username"
git config --global user.email "your@email.com"

# Initialize git repository
Write-Host "2️⃣  Initializing Git repository..." -ForegroundColor Green
git init

# Add all files
Write-Host "3️⃣  Staging files..." -ForegroundColor Green
git add .

# Create initial commit
Write-Host "4️⃣  Creating commit..." -ForegroundColor Green
git commit -m "Initial commit: Express API with TypeScript, PHP, and Laravel versions + Vercel deployment"

if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Commit failed" -ForegroundColor Red
    exit 1
}

# Add remote repository
Write-Host "5️⃣  Adding GitHub remote..." -ForegroundColor Green
git remote add origin https://github.com/dikilia/BypassMeUpX.git 2>$null
if ($LASTEXITCODE -ne 0) {
    Write-Host "⚠️  Remote already exists, updating..." -ForegroundColor Yellow
    git remote set-url origin https://github.com/dikilia/BypassMeUpX.git
}

# Rename branch to main
Write-Host "6️⃣  Setting branch to main..." -ForegroundColor Green
git branch -M main

# Push to GitHub
Write-Host "7️⃣  Pushing to GitHub..." -ForegroundColor Green
git push -u origin main

if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Push failed - check your GitHub credentials" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "✅ Success! Repository pushed to GitHub" -ForegroundColor Green
Write-Host "📍 Repository URL: https://github.com/dikilia/BypassMeUpX" -ForegroundColor Cyan
Write-Host ""

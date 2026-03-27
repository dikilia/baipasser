@echo off
REM GitHub Push Script for Windows
REM This script initializes git and pushes to GitHub

echo.
echo ====================================
echo   Pushing to GitHub
echo ====================================
echo.

REM Navigate to project
cd /d C:\api-project

REM Configure git (one-time)
echo 1️⃣  Configuring Git...
git config --global user.name "Your GitHub Username"
git config --global user.email "your@email.com"

REM Initialize git repository
echo 2️⃣  Initializing Git repository...
git init

REM Add all files
echo 3️⃣  Staging files...
git add .

REM Create initial commit
echo 4️⃣  Creating commit...
git commit -m "Initial commit: Express API with TypeScript, PHP, and Laravel versions + Vercel deployment"

if errorlevel 1 (
    echo ❌ Commit failed
    pause
    exit /b 1
)

REM Add remote repository
echo 5️⃣  Adding GitHub remote...
git remote add origin https://github.com/dikilia/BypassMeUpX.git

if errorlevel 1 (
    echo ⚠️  Remote already exists, updating...
    git remote set-url origin https://github.com/dikilia/BypassMeUpX.git
)

REM Rename branch to main
echo 6️⃣  Setting branch to main...
git branch -M main

REM Push to GitHub
echo 7️⃣  Pushing to GitHub...
git push -u origin main

if errorlevel 1 (
    echo ❌ Push failed - check your GitHub credentials
    pause
    exit /b 1
)

echo.
echo ✅ Success! Repository pushed to GitHub
echo 📍 Repository URL: https://github.com/dikilia/BypassMeUpX
echo.
pause

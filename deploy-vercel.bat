@echo off
REM Quick Deployment to Vercel (Windows)

echo.
echo 🚀 Starting Vercel Deployment...
echo.

REM Check if git is initialized
if not exist ".git" (
    echo 📦 Initializing Git...
    git init
    git add .
    git commit -m "Initial commit: API ready for Vercel"
    if errorlevel 1 (
        echo ❌ Git init failed
        exit /b 1
    )
)

REM Check if Vercel CLI is installed
vercel --version >nul 2>&1
if errorlevel 1 (
    echo 📥 Installing Vercel CLI...
    npm install -g vercel
    if errorlevel 1 (
        echo ❌ Vercel CLI installation failed
        exit /b 1
    )
)

REM Install dependencies
echo 📚 Installing dependencies...
call npm install
if errorlevel 1 (
    echo ❌ npm install failed
    exit /b 1
)

REM Build project
echo 🔨 Building project...
call npm run build
if errorlevel 1 (
    echo ❌ Build failed
    exit /b 1
)

REM Deploy to Vercel
echo ☁️  Deploying to Vercel (production)...
call vercel --prod
if errorlevel 1 (
    echo ❌ Deployment failed
    exit /b 1
)

echo.
echo ✅ Deployment complete!
echo 📍 Check your Vercel dashboard for the deployment URL
echo 📖 Documentation: See VERCEL-DEPLOYMENT.md for more info
echo.
pause

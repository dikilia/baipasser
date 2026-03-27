# Pushing Your API to GitHub

Complete guide for pushing your API project to GitHub.

## Prerequisites

### 1. Install Git on Windows

**Option A: Download Installer (Recommended)**
1. Go to https://git-scm.com/download/win
2. Download **Git for Windows** (64-bit recommended)
3. Run installer:
   - Accept license
   - Choose installation path
   - Select components (use defaults)
   - Click through all prompts
4. **Restart** your terminal/PowerShell

**Option B: Install via Chocolatey**
```powershell
choco install git
```

**Option C: Install via Scoop**
```powershell
scoop install git
```

### 2. Verify Git Installation

```bash
git --version
# Should output: git version 2.x.x
```

### 3. GitHub Account

- Create account at https://github.com (if needed)
- Create a new repository at https://github.com/new
- Named: `BypassMeUpX` (as you specified)

### 4. GitHub Authentication

**Option A: SSH Key (Recommended)**
```bash
# Generate SSH key
ssh-keygen -t ed25519 -C "your@email.com"

# Copy public key
type $env:USERPROFILE\.ssh\id_ed25519.pub

# Add to GitHub: Settings → SSH Keys → New SSH Key
```

**Option B: Personal Access Token**
1. Go to GitHub Settings → Developer settings → Personal access tokens
2. Click "Generate new token"
3. Select scopes: `repo`, `workflow`
4. Copy token and use as password when pushing

**Option C: Git Credential Manager (Easiest)**
- Windows will prompt for GitHub login
- Click "Sign in with your browser"
- Authorize access
- Done!

## Quick Push

### If you're in Command Prompt (CMD)

```batch
cd C:\api-project
push-to-github.bat
```

### If you're in PowerShell

```powershell
cd C:\api-project
.\push-to-github.ps1
```

### Manual Push (Step-by-Step)

```bash
# Navigate to project
cd C:\api-project

# Configure git (one-time setup)
git config --global user.name "Your Name"
git config --global user.email "your@email.com"

# Initialize git
git init

# Stage all files
git add .

# Create commit
git commit -m "Initial commit: Express API with TypeScript, PHP, and Laravel versions + Vercel deployment"

# Add remote
git remote add origin https://github.com/dikilia/BypassMeUpX.git

# Set main branch
git branch -M main

# Push to GitHub
git push -u origin main
```

## What Gets Pushed

Your repository will include:

```
BypassMeUpX/
├── api/                    # Vercel Serverless Functions
├── src/                    # Express/TypeScript source
├── php/                    # Native PHP version
├── laravel/                # Laravel framework version
├── package.json            # Node dependencies
├── vercel.json             # Vercel config
├── README.md               # Project documentation
├── VERCEL-DEPLOYMENT.md    # Deployment guide
├── LANGUAGE-CONVERSION.md  # Conversion guide
└── [other files]
```

## Verify Upload

### Check on GitHub
1. Go to https://github.com/dikilia/BypassMeUpX
2. You should see all your files
3. Verify latest commit shows

### Check via Terminal
```bash
git remote -v
# Should show:
# origin  https://github.com/dikilia/BypassMeUpX.git (fetch)
# origin  https://github.com/dikilia/BypassMeUpX.git (push)

git log --oneline
# Should show your commits
```

## Future Updates

### Pushing Changes After Initial Upload

```bash
# Make changes (edit, create, delete files)

# Stage changes
git add .

# Commit with message
git commit -m "Description of changes"

# Push to GitHub
git push origin main
```

### Simple Workflow
```bash
git add .
git commit -m "Your update message"
git push
```

## Troubleshooting

### Error: `fatal: not a git repository`
**Solution**: You haven't run `git init` yet
```bash
cd C:\api-project
git init
```

### Error: `fatal: remote origin already exists`
**Solution**: Remote is already configured
```bash
git remote set-url origin https://github.com/dikilia/BypassMeUpX.git
git push -u origin main
```

### Error: `error: src refspec main does not match any`
**Solution**: Create a commit first
```bash
git add .
git commit -m "Initial commit"
git push -u origin main
```

### Error: `fatal: Authentication failed`
**Solutions**:
1. Check your password/token is correct
2. Use Personal Access Token instead of password
3. Set up SSH keys
4. Run: `git config --global credential.helper wincred`

### Error: `Permission denied (publickey)`
**Solution**: SSH key not configured
1. Generate SSH key: `ssh-keygen -t ed25519 -C "your@email.com"`
2. Add to GitHub: Settings → SSH Keys
3. Switch to SSH URL: `git remote set-url origin git@github.com:dikilia/BypassMeUpX.git`

### Large Files Push Rejected
**Solution**: Use Git LFS for large files
```bash
git lfs install
git add package-lock.json  # if large
git commit -m "Add large files with LFS"
git push
```

## GitHub Useful Features

### Add README Badge
Add to your README to show status:
```markdown
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
```

### Enable GitHub Pages (for documentation)
1. Settings → Pages
2. Source: Deploy from branch
3. Branch: main, folder: /root
4. Your docs available at: `https://dikilia.github.io/BypassMeUpX`

### Add GitHub Actions (CI/CD)
Create `.github/workflows/test.yml`:
```yaml
name: Test
on: [push]
jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - uses: actions/setup-node@v3
      - run: npm install
      - run: npm run build
```

### Add Issue Templates
Create `.github/ISSUE_TEMPLATE/bug_report.md`:
```markdown
**Describe the bug**
...

**Expected behavior**
...

**Additional context**
...
```

## Next Steps

1. ✅ Install Git
2. ✅ Configure GitHub credentials
3. ✅ Run push script or manual commands
4. ✅ Verify on GitHub
5. 📊 Add description/topics to repo on GitHub
6. 🔐 Protect main branch (Settings → Branches)
7. 📝 Add more documentation
8. 🔄 Set up auto-deployment from GitHub to Vercel

## Quick Reference

| Task | Command |
|------|---------|
| Clone repo | `git clone https://github.com/dikilia/BypassMeUpX.git` |
| Check status | `git status` |
| See logs | `git log --oneline` |
| Undo last commit | `git reset --soft HEAD~1` |
| Delete remote branch | `git push origin --delete branch-name` |
| Update local | `git pull origin main` |

## Resources

- **Git Documentation**: https://git-scm.com/doc
- **GitHub Guides**: https://docs.github.com
- **GitHub Desktop** (GUI): https://desktop.github.com
- **Visual Studio Code Git**: Built-in Git integration

---

**Repository**: https://github.com/dikilia/BypassMeUpX

Last Updated: March 27, 2026

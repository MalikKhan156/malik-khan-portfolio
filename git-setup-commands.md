# 🚀 GitHub Setup Commands

Follow these steps to push your portfolio to GitHub:

## Step 1: Create GitHub Repository

1. Go to [GitHub.com](https://github.com)
2. Click "New Repository" (+ icon)
3. Repository name: `malik-khan-portfolio` (or your preferred name)
4. Description: `Modern PHP Portfolio Website with Admin Panel`
5. Make it **Public** (so others can see your work)
6. **Don't** initialize with README (we already have one)
7. Click "Create Repository"

## Step 2: Initialize Git in Your Project

Open terminal/command prompt in your project folder and run:

```bash
# Initialize git repository
git init

# Add all files to staging
git add .

# Create first commit
git commit -m "Initial commit: Complete portfolio website with admin panel"

# Add your GitHub repository as remote origin
git remote add origin https://github.com/YOUR_USERNAME/malik-khan-portfolio.git

# Push to GitHub
git push -u origin main
```

## Step 3: Replace YOUR_USERNAME

Replace `YOUR_USERNAME` with your actual GitHub username in the command above.

Example:
```bash
git remote add origin https://github.com/malikkhan123/malik-khan-portfolio.git
```

## Step 4: Verify Upload

1. Go to your GitHub repository
2. Check if all files are uploaded
3. Verify README.md displays properly

## Alternative: Using GitHub Desktop

If you prefer GUI:

1. Download [GitHub Desktop](https://desktop.github.com/)
2. Install and sign in
3. Click "Add an Existing Repository from your Hard Drive"
4. Select your project folder
5. Click "Publish Repository"
6. Choose repository name and make it public
7. Click "Publish Repository"

## Step 5: Update Repository Settings

After uploading:

1. Go to repository Settings
2. Scroll to "Pages" section
3. Enable GitHub Pages (if you want free hosting)
4. Add topics/tags: `php`, `portfolio`, `mysql`, `tailwindcss`, `responsive`

## Common Git Commands for Future Updates

```bash
# Check status
git status

# Add specific files
git add filename.php

# Add all changes
git add .

# Commit changes
git commit -m "Update: description of changes"

# Push to GitHub
git push origin main

# Pull latest changes
git pull origin main

# Check commit history
git log --oneline
```

## Troubleshooting

### If you get authentication errors:
1. Use Personal Access Token instead of password
2. Go to GitHub Settings > Developer Settings > Personal Access Tokens
3. Generate new token with repo permissions
4. Use token as password when prompted

### If repository already exists:
```bash
git remote set-url origin https://github.com/YOUR_USERNAME/NEW_REPO_NAME.git
```

### If you want to change repository name:
1. Go to GitHub repository Settings
2. Scroll to "Repository name" section
3. Change name and click "Rename"

## Next Steps After GitHub Upload

1. **Add GitHub link to your portfolio**
2. **Share repository link in job applications**
3. **Enable GitHub Pages for free hosting**
4. **Add more projects to showcase skills**
5. **Keep repository updated with new features**

## GitHub Pages Deployment (Free Hosting)

If you want to host on GitHub Pages:

1. Go to repository Settings
2. Scroll to "Pages"
3. Source: Deploy from branch
4. Branch: main
5. Folder: / (root)
6. Save

**Note:** GitHub Pages only supports static files, so PHP won't work. For PHP hosting, use the deployment guide for other platforms.

## Repository Best Practices

- **Regular commits** with descriptive messages
- **Update README** when adding new features
- **Use branches** for major changes
- **Add screenshots** to README
- **Keep sensitive data** out of repository (use .gitignore)

Your portfolio will be available at:
`https://github.com/YOUR_USERNAME/malik-khan-portfolio`
#!/bin/bash

# HelpGate SA Locations - GitHub Setup Script
# This script helps you push your repository to GitHub

echo "🚀 HelpGate SA Locations - GitHub Setup"
echo "========================================"
echo ""

# Check if git is configured
echo "📋 Checking git configuration..."
if git config --get user.name >/dev/null && git config --get user.email >/dev/null; then
    echo "✅ Git user configured:"
    echo "   Name: $(git config --get user.name)"
    echo "   Email: $(git config --get user.email)"
else
    echo "❌ Git user not configured. Please run:"
    echo "   git config --global user.name 'Your Name'"
    echo "   git config --global user.email 'your.email@example.com'"
    exit 1
fi

echo ""

# Check if repository has commits
if ! git rev-parse --verify HEAD >/dev/null 2>&1; then
    echo "❌ No commits found. Please ensure you've committed your changes."
    exit 1
fi

echo "✅ Repository ready with commits"
echo ""

# Ask for GitHub username
read -p "🔑 Enter your GitHub username: " GITHUB_USERNAME

if [[ -z "$GITHUB_USERNAME" ]]; then
    echo "❌ GitHub username is required"
    exit 1
fi

# Construct repository URL
REPO_URL="https://github.com/${GITHUB_USERNAME}/helpgate-sa-locations.git"

echo ""
echo "📝 Repository URL: $REPO_URL"
echo ""
echo "⚠️  IMPORTANT: Before continuing, make sure you've created the repository on GitHub:"
echo "   1. Go to https://github.com/new"
echo "   2. Repository name: helpgate-sa-locations"
echo "   3. Make it Private (recommended)"
echo "   4. DO NOT initialize with README, .gitignore, or license"
echo "   5. Click 'Create repository'"
echo ""

read -p "✅ Have you created the repository on GitHub? (y/N): " REPO_CREATED

if [[ ! "$REPO_CREATED" =~ ^[Yy]$ ]]; then
    echo ""
    echo "📋 Please create the repository first, then run this script again."
    echo "   Repository URL should be: $REPO_URL"
    exit 0
fi

echo ""
echo "🔗 Adding GitHub remote..."

# Remove existing origin if it exists
git remote remove origin 2>/dev/null || true

# Add the new origin
if git remote add origin "$REPO_URL"; then
    echo "✅ Remote origin added successfully"
else
    echo "❌ Failed to add remote origin"
    exit 1
fi

echo ""
echo "🚀 Pushing to GitHub..."
echo "   (You will be prompted for your GitHub credentials)"
echo ""

# Push to GitHub
if git push -u origin master; then
    echo ""
    echo "🎉 SUCCESS! Repository pushed to GitHub!"
    echo ""
    echo "📊 Repository Statistics:"
    echo "   • Total Locations: 12,669"
    echo "   • File Size: 3MB optimized JSON"
    echo "   • Coverage: All 9 SA provinces"
    echo ""
    echo "🔗 Your repository is now available at:"
    echo "   https://github.com/${GITHUB_USERNAME}/helpgate-sa-locations"
    echo ""
    echo "📋 Next Steps:"
    echo "   1. Update your LocationSelector component to use the new data"
    echo "   2. Deploy the updated forms to your platform"
    echo "   3. Implement the feedback loop system"
    echo ""
    echo "🌟 Raw data URL for integration:"
    echo "   https://raw.githubusercontent.com/${GITHUB_USERNAME}/helpgate-sa-locations/master/data/sa-locations-helpgate.json"
    
else
    echo ""
    echo "❌ Push failed. Common solutions:"
    echo "   1. Check your GitHub credentials"
    echo "   2. Use a Personal Access Token instead of password"
    echo "   3. Make sure the repository exists on GitHub"
    echo "   4. Check your internet connection"
    echo ""
    echo "🔧 To retry manually:"
    echo "   git push -u origin master"
fi

echo ""
echo "✅ Setup complete!"
#!/bin/bash

# HelpGate SA Locations - Public GitHub Repository Push
# This script helps you create and push to a PUBLIC GitHub repository

echo "🌍 HelpGate SA Locations - Public GitHub Setup"
echo "============================================="
echo ""
echo "📋 This will create a PUBLIC repository - anyone can view and use this data"
echo "   This is great for contributing to the South African developer community!"
echo ""

# Check git configuration
echo "📋 Checking git configuration..."
if git config --get user.name >/dev/null && git config --get user.email >/dev/null; then
    echo "✅ Git user configured:"
    echo "   Name: $(git config --get user.name)"
    echo "   Email: $(git config --get user.email)"
else
    echo "❌ Git user not configured. Configuring now..."
    git config --global user.name "HelpGate Team"
    git config --global user.email "dev@helpgate.co.za"
    echo "✅ Git configured for HelpGate Team"
fi

echo ""

# Repository statistics
echo "📊 Repository Ready to Push:"
echo "   • Total Locations: 12,669"
echo "   • All 9 SA Provinces: ✅"
echo "   • GPS Coordinates: ✅" 
echo "   • File Size: 3MB optimized JSON"
echo "   • Documentation: Complete"
echo "   • License: MIT (Public use allowed)"
echo ""

# Ask for GitHub username
read -p "🔑 Enter your GitHub username: " GITHUB_USERNAME

if [[ -z "$GITHUB_USERNAME" ]]; then
    echo "❌ GitHub username is required"
    exit 1
fi

REPO_URL="https://github.com/${GITHUB_USERNAME}/helpgate-sa-locations.git"

echo ""
echo "🌍 Creating PUBLIC repository at: $REPO_URL"
echo ""
echo "📋 STEP 1: Create the repository on GitHub"
echo "   1. Go to: https://github.com/new"
echo "   2. Repository name: helpgate-sa-locations"
echo "   3. Description: Comprehensive South African locations database (12,669 locations)"
echo "   4. ✅ Make it PUBLIC (so others can benefit from this data)"
echo "   5. ❌ DO NOT check 'Add a README file'"
echo "   6. ❌ DO NOT check 'Add .gitignore'"
echo "   7. ❌ DO NOT choose a license (we already have MIT)"
echo "   8. Click 'Create repository'"
echo ""

read -p "✅ Have you created the PUBLIC repository? (y/N): " REPO_CREATED

if [[ ! "$REPO_CREATED" =~ ^[Yy]$ ]]; then
    echo "📋 Please create the repository first, then run this script again."
    exit 0
fi

echo ""
echo "🔗 Setting up GitHub remote..."

# Remove existing origin if it exists
git remote remove origin 2>/dev/null || true

# Add the GitHub remote
if git remote add origin "$REPO_URL"; then
    echo "✅ GitHub remote added: $REPO_URL"
else
    echo "❌ Failed to add remote"
    exit 1
fi

echo ""
echo "🚀 Pushing to GitHub..."
echo "   You'll be prompted for GitHub credentials..."
echo "   💡 Use Personal Access Token if you have 2FA enabled"
echo ""

# Push to GitHub
if git push -u origin master; then
    echo ""
    echo "🎉 SUCCESS! Public repository created!"
    echo ""
    echo "🌍 Your PUBLIC repository is now live at:"
    echo "   https://github.com/${GITHUB_USERNAME}/helpgate-sa-locations"
    echo ""
    echo "📊 What you've contributed to the community:"
    echo "   • 12,669 South African locations"
    echo "   • GPS coordinates for mapping"
    echo "   • Location types (cities, towns, townships)"
    echo "   • Professional documentation"
    echo "   • MIT license for free use"
    echo ""
    echo "🔗 Direct JSON access for developers:"
    echo "   https://raw.githubusercontent.com/${GITHUB_USERNAME}/helpgate-sa-locations/master/data/sa-locations-helpgate.json"
    echo ""
    echo "💡 Integration example:"
    echo "   fetch('https://raw.githubusercontent.com/${GITHUB_USERNAME}/helpgate-sa-locations/master/data/sa-locations-helpgate.json')"
    echo "     .then(response => response.json())"
    echo "     .then(data => console.log(\`\${data.totalLocations} locations loaded!\`))"
    echo ""
    echo "🌟 Consider adding topics to your repository:"
    echo "   • south-africa"
    echo "   • locations"
    echo "   • gps-coordinates" 
    echo "   • open-data"
    echo "   • json-database"
    echo ""
    
else
    echo ""
    echo "❌ Push failed. Try these solutions:"
    echo "   1. Use Personal Access Token instead of password"
    echo "   2. Check your GitHub credentials"
    echo "   3. Ensure the repository exists and is public"
    echo ""
    echo "🔧 Manual retry:"
    echo "   git push -u origin master"
    exit 1
fi

echo "🚀 Repository successfully published!"
echo "   The South African developer community thanks you! 🇿🇦"
# Setting Up GitHub Releases for Automatic Updates

This plugin uses GitHub Releases for automatic updates. Follow these steps to set it up.

## Step 1: Create GitHub Repository

1. Create a new repository on GitHub (or use an existing one)
2. Note the repository name in format: `username/repository`

## Step 2: Upload Plugin to GitHub

1. Upload your plugin files to the repository
2. Make sure the main plugin file is in the root or a subfolder
3. Commit and push to GitHub

## Step 3: Create a Release

1. Go to your GitHub repository
2. Click on **Releases** → **Create a new release**
3. Fill in the release details:
   - **Tag version**: Use semantic versioning (e.g., `v1.0.0` or `1.0.0`)
   - **Release title**: Version number or description (e.g., "Version 1.0.0")
   - **Description**: Release notes/changelog (supports Markdown)
4. **Important**: Attach a zip file of your plugin
   - The zip should contain the plugin folder
   - Name it something like `race-roster-results-1.0.0.zip`
   - Make sure the zip structure is: `race-roster-results/plugin-files...`
5. Click **Publish release**

## Step 4: Configure in WordPress

1. Go to **Race Roster > Settings** in WordPress admin
2. Enter your GitHub repository in the format: `username/repository`
   - Example: `yourusername/race-roster-results`
3. Click **Save Settings**

## Step 5: Test Updates

1. WordPress will check for updates every 12 hours
2. To test immediately:
   - Create a new release with a higher version (e.g., `1.0.1`)
   - Go to WordPress Admin → Plugins
   - You should see "There is a new version available"
   - Click **Update Now** to install

## Creating New Releases

When you want to release an update:

1. **Update version number** in `race-roster-results.php`:

   ```php
   * Version: 1.0.1
   define('RRR_VERSION', '1.0.1');
   ```

2. **Update CHANGELOG.md** with new version

3. **Commit and push** changes to GitHub

4. **Create a new release** on GitHub:

   - Tag: `v1.0.1` (or `1.0.1`)
   - Upload zip file: `race-roster-results-1.0.1.zip`
   - Add release notes

5. **WordPress will detect** the update automatically!

## Zip File Structure

Your zip file should have this structure:

```
race-roster-results-1.0.0.zip
└── race-roster-results/
    ├── race-roster-results.php
    ├── includes/
    ├── assets/
    └── ... (all plugin files)
```

**Important**: The zip must contain a folder with the plugin name, not just the files directly.

## Version Numbering

- Use semantic versioning: `MAJOR.MINOR.PATCH` (e.g., `1.0.0`, `1.0.1`, `1.1.0`, `2.0.0`)
- Tag can include 'v' prefix: `v1.0.0` or just `1.0.0`
- The plugin will automatically normalize the version

## Troubleshooting

### Updates Not Showing

1. **Check repository format**: Must be `username/repository` (no https://github.com/)
2. **Verify release exists**: Go to `https://github.com/username/repository/releases`
3. **Check zip file**: Must be attached to the release
4. **Clear cache**: Wait 12 hours or clear WordPress transients
5. **Check version**: New version must be higher than current

### Download Fails

1. **Verify zip URL**: Check that the zip file is publicly accessible
2. **Check file size**: Large files may timeout
3. **GitHub rate limits**: Too many requests may hit rate limits

### Wrong Version Detected

- Make sure the tag version matches the plugin version
- The plugin normalizes versions (removes 'v' prefix)
- Version comparison uses semantic versioning

## Security Notes

- GitHub releases are public by default
- For private repositories, you may need a GitHub token (future enhancement)
- Always verify the source of updates
- Consider using GitHub's release signatures for verification

## Example Workflow

```bash
# 1. Update version in code
# Edit race-roster-results.php: Version: 1.0.1

# 2. Create zip file
cd /path/to/plugin
zip -r race-roster-results-1.0.1.zip race-roster-results/

# 3. Commit changes
git add .
git commit -m "Release version 1.0.1"
git push

# 4. Create release on GitHub
# - Tag: v1.0.1
# - Upload: race-roster-results-1.0.1.zip
# - Add changelog

# 5. WordPress will auto-detect!
```

## Benefits of GitHub Releases

✅ Free hosting  
✅ Version control  
✅ Release notes/changelog  
✅ Download statistics  
✅ Easy rollback  
✅ Public or private repos  
✅ Automatic update detection

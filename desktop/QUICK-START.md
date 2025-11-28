# Quick Start Guide - Desktop Application Build

This guide will help you quickly build the Filament Registration desktop application for Windows.

## Prerequisites

Before you start, ensure you have:

- ✅ Node.js (v16 or higher) installed
- ✅ PHP (v8.1 or higher) installed
- ✅ Composer installed
- ✅ Windows operating system

## Step-by-Step Build Process

### Step 1: Install Dependencies

From the project root directory:

```bash
# Install Laravel dependencies
composer install --no-dev --optimize-autoloader

# Navigate to desktop directory
cd desktop

# Install Node.js dependencies
npm install
```

### Step 2: Verify Configuration

```bash
npm run verify
```

This will check all required files and configurations. Fix any errors reported.

### Step 3: Prepare Required Resources

#### A. Application Icon (Optional for Testing)

A placeholder icon has been created automatically. For production:

1. Create or obtain a professional icon (256x256 PNG)
2. Convert to .ico format using:
   - Online: https://convertio.co/png-ico/
   - Desktop: GIMP, Photoshop, IcoFX
3. Replace `desktop/build/icon.ico` with your icon

#### B. PHP Portable Binary (Required for Production)

1. Download PHP 8.1+ Thread Safe for Windows:
   https://windows.php.net/download/

2. Extract the ZIP file

3. Copy all contents to `desktop/php-bin/`

4. Rename `php.ini-production` to `php.ini`

5. Edit `php.ini` to enable extensions:
   ```ini
   extension=pdo_sqlite
   extension=mbstring
   extension=openssl
   extension=fileinfo
   extension=curl
   ```

See `desktop/php-bin/README.txt` for detailed instructions.

#### C. Database Setup

From the project root:

```bash
php artisan migrate --force
```

This creates the SQLite database at `database/database.sqlite`.

#### D. Environment Configuration

Ensure `.env` file exists with production settings:

```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...  # Generate with: php artisan key:generate
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### Step 4: Build the Application

Choose one of the following build options:

#### Option A: Full Installer (Recommended)

```bash
npm run build
```

Creates: `dist/Filament Registration-1.0.0-x64.exe`

- Professional installation wizard
- Creates desktop and start menu shortcuts
- Includes uninstaller
- Best for end-user distribution

#### Option B: Portable Executable

```bash
npm run build:portable
```

Creates: `dist/Filament Registration-1.0.0-portable.exe`

- Single executable file
- No installation required
- Can run from USB drive
- Best for testing or portable use

#### Option C: Unpacked Directory (Testing Only)

```bash
npm run build:dir
```

Creates: `dist/win-unpacked/`

- Unpacked application directory
- Fastest build time
- Best for development testing

### Step 5: Test the Build

#### Test Unpacked Build

```bash
cd dist/win-unpacked
"Filament Registration.exe"
```

Verify:
- ✅ Application window opens
- ✅ PHP server starts successfully
- ✅ Filament interface loads
- ✅ Database operations work
- ✅ Application closes cleanly

#### Test Installer

1. Run the installer: `dist/Filament Registration-1.0.0-x64.exe`
2. Complete the installation wizard
3. Launch the installed application
4. Test all functionality
5. Test the uninstaller

### Step 6: Distribute

Your built application is ready for distribution!

**Installer:** `dist/Filament Registration-1.0.0-x64.exe`
- Users run the installer
- Application installs to Program Files
- Shortcuts created automatically

**Portable:** `dist/Filament Registration-1.0.0-portable.exe`
- Users run directly
- No installation needed
- Can be placed anywhere

## Common Issues and Solutions

### Issue: "Icon file not found"

**Solution:**
```bash
npm run generate-icon
```

This creates a placeholder icon. For production, replace with a custom icon.

### Issue: "PHP binary not found"

**Solution:**
Add PHP portable binary to `desktop/php-bin/` directory.
See `desktop/php-bin/README.txt` for instructions.

### Issue: "Database not found"

**Solution:**
```bash
cd ..
php artisan migrate --force
cd desktop
```

### Issue: "Vendor directory not found"

**Solution:**
```bash
cd ..
composer install --no-dev --optimize-autoloader
cd desktop
```

### Issue: Build is very large (>200 MB)

**Explanation:**
This is normal. The build includes:
- PHP binary (~30-50 MB)
- Laravel vendor dependencies (~50-100 MB)
- Electron runtime (~50-80 MB)
- Application code and assets

To reduce size:
- Remove unused PHP extensions
- Remove unused Laravel packages
- Use maximum compression in electron-builder.json

### Issue: Application won't start after building

**Possible causes:**
1. PHP binary missing or incorrect version
2. Required PHP extensions not enabled
3. Database file missing or corrupted
4. Port 8000-8100 range blocked by firewall

**Solution:**
1. Verify PHP binary exists and is correct version
2. Check php.ini has required extensions enabled
3. Verify database.sqlite exists and has correct schema
4. Check Windows Firewall settings

## Build Scripts Reference

| Command | Description |
|---------|-------------|
| `npm run verify` | Verify build configuration |
| `npm run build` | Build full installer |
| `npm run build:portable` | Build portable executable |
| `npm run build:dir` | Build unpacked directory |
| `npm run generate-icon` | Generate placeholder icon |
| `npm run check-icon` | Check icon status |
| `npm start` | Run in development mode |

## Automated Build Preparation

For Windows users, run the automated preparation script:

```bash
prepare-build.bat
```

This script will:
- Check Node.js installation
- Check PHP installation
- Install npm dependencies
- Verify PHP binary
- Verify application icon
- Check Laravel setup
- Check database
- Check environment file

## Development vs Production

### Development Build

For testing during development:

```bash
npm start
```

This runs the application without building:
- Uses system PHP (not bundled)
- Faster startup
- Easier debugging
- No packaging overhead

### Production Build

For distribution to end users:

```bash
npm run build
```

This creates a packaged application:
- Includes PHP binary
- Includes all dependencies
- Optimized and compressed
- Ready for distribution

## Next Steps

After building successfully:

1. **Test thoroughly** - Test all features in the built application
2. **Get feedback** - Have others test the application
3. **Document** - Create user documentation
4. **Distribute** - Share the installer or portable executable
5. **Support** - Provide support for users

## Additional Resources

- **Detailed Build Instructions:** See `BUILD.md`
- **Configuration Details:** See `BUILD-CONFIG.md`
- **Application Documentation:** See `README.md`
- **Electron Builder Docs:** https://www.electron.build/
- **Laravel Docs:** https://laravel.com/docs

## Getting Help

If you encounter issues:

1. Run `npm run verify` to check configuration
2. Review error messages carefully
3. Check the troubleshooting section in BUILD.md
4. Verify all prerequisites are installed
5. Check file paths and permissions

## Build Checklist

Before building, ensure:

- [ ] Node.js dependencies installed (`npm install`)
- [ ] Laravel dependencies installed (`composer install --no-dev`)
- [ ] Application icon exists (`desktop/build/icon.ico`)
- [ ] PHP binary added (for production) (`desktop/php-bin/php.exe`)
- [ ] Database created (`database/database.sqlite`)
- [ ] Environment configured (`.env` file)
- [ ] LICENSE file exists (for distribution)
- [ ] All tests passing
- [ ] Configuration verified (`npm run verify`)

## Success!

Once you've completed these steps, you'll have a fully functional Windows desktop application ready for distribution!

The application will:
- ✅ Start a local PHP server automatically
- ✅ Open the Filament interface in a native window
- ✅ Work offline without internet connection
- ✅ Store data in a local SQLite database
- ✅ Clean up resources when closed

Congratulations on building your desktop application! 🎉

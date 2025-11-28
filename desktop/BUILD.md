# Building the Desktop Application

This guide explains how to build the Filament Registration desktop application for Windows.

## Prerequisites

Before building, ensure you have:

1. **Node.js** (v16 or higher)
2. **PHP** (v8.1 or higher) - for development testing
3. **Composer** - Laravel dependencies must be installed
4. **Windows** - Building for Windows requires a Windows environment

## Pre-Build Checklist

### 1. Install Laravel Dependencies

From the project root directory:

```bash
composer install --no-dev --optimize-autoloader
```

### 2. Configure Environment

Create a production `.env` file:

```bash
cp .env.example .env
```

Edit `.env` with production settings:
- Set `APP_ENV=production`
- Set `APP_DEBUG=false`
- Configure database path for SQLite
- Generate application key: `php artisan key:generate`

### 3. Prepare SQLite Database

Ensure the SQLite database exists and has the correct schema:

```bash
php artisan migrate --force
```

The database file should be at `database/database.sqlite`

### 4. Add PHP Portable Binary

1. Download PHP 8.1+ Thread Safe for Windows from https://windows.php.net/download/
2. Extract the ZIP file
3. Copy all contents to `desktop/php-bin/`
4. Rename `php.ini-production` to `php.ini`
5. Edit `php.ini` to enable required extensions:
   ```ini
   extension=pdo_sqlite
   extension=mbstring
   extension=openssl
   extension=fileinfo
   extension=curl
   ```

### 5. Add Application Icon

1. Create or obtain a Windows icon file (`.ico` format)
2. Place it at `desktop/build/icon.ico`
3. Recommended size: 256x256 pixels with multiple resolutions

## Building

### Install Desktop Dependencies

From the `desktop/` directory:

```bash
npm install
```

### Build Options

#### 1. Full Installer (NSIS)

Creates a Windows installer with installation wizard:

```bash
npm run build
```

Output: `desktop/dist/Filament Registration-1.0.0-x64.exe`

#### 2. Portable Executable

Creates a standalone portable executable:

```bash
npm run build:portable
```

Output: `desktop/dist/Filament Registration-1.0.0-portable.exe`

#### 3. Unpacked Directory

Creates an unpacked directory for testing:

```bash
npm run build:dir
```

Output: `desktop/dist/win-unpacked/`

## Build Configuration

The build is configured in `desktop/package.json` under the `build` section:

### Included Files

The following are packaged in the application:

**Laravel Application:**
- `/app` - Application code
- `/bootstrap` - Bootstrap files
- `/config` - Configuration files
- `/database` - Migrations and seeders
- `/public` - Public assets
- `/resources` - Views and assets
- `/routes` - Route definitions
- `/storage` - Storage directory (excluding logs)
- `/vendor` - Composer dependencies
- `artisan` - Artisan CLI
- `composer.json` and `composer.lock`

**Desktop Application:**
- `main.js` - Electron main process
- `preload.js` - Preload script
- `package.json` - Package metadata

**Extra Resources:**
- `php-bin/` - PHP portable binary
- `database/database.sqlite` - SQLite database
- `.env` - Environment configuration

### Build Targets

- **NSIS Installer**: Full installation wizard with desktop shortcuts
- **Portable**: Single executable that runs without installation

### Customization

To customize the build:

1. **Application Metadata**: Edit `package.json` fields:
   - `name` - Package name
   - `version` - Application version
   - `description` - Application description
   - `author` - Author information

2. **Build Settings**: Edit `build` section in `package.json`:
   - `appId` - Unique application identifier
   - `productName` - Display name
   - `copyright` - Copyright notice

3. **NSIS Options**: Customize installer behavior:
   - `oneClick` - Single-click installation
   - `allowToChangeInstallationDirectory` - Allow custom install path
   - `createDesktopShortcut` - Create desktop shortcut
   - `createStartMenuShortcut` - Create start menu entry

## Testing the Build

### Test Unpacked Build

1. Build unpacked version:
   ```bash
   npm run build:dir
   ```

2. Run the executable:
   ```bash
   cd dist/win-unpacked
   "Filament Registration.exe"
   ```

3. Verify:
   - Application window opens
   - PHP server starts successfully
   - Filament interface loads
   - Database operations work
   - Application closes cleanly

### Test Installer

1. Build installer:
   ```bash
   npm run build
   ```

2. Run the installer:
   ```bash
   cd dist
   "Filament Registration-1.0.0-x64.exe"
   ```

3. Complete installation and test the installed application

## Troubleshooting

### Build Fails

**Issue**: Missing dependencies
- **Solution**: Run `npm install` in desktop directory

**Issue**: PHP binary not found
- **Solution**: Ensure `desktop/php-bin/php.exe` exists

**Issue**: Icon file missing
- **Solution**: Add `desktop/build/icon.ico`

### Application Won't Start

**Issue**: PHP server fails to start
- **Solution**: Check PHP binary is correct version and has required extensions

**Issue**: Database errors
- **Solution**: Ensure `database.sqlite` exists and has correct schema

**Issue**: Port already in use
- **Solution**: Application will automatically find available port

### Large Build Size

The packaged application will be large (100-200 MB) due to:
- PHP binary (~30-50 MB)
- Laravel vendor dependencies (~50-100 MB)
- Electron runtime (~50-80 MB)

To reduce size:
- Remove unnecessary PHP extensions
- Use `composer install --no-dev` to exclude development dependencies
- Remove unused Laravel packages

## Distribution

After building, distribute the installer or portable executable:

1. **Installer**: `Filament Registration-1.0.0-x64.exe`
   - Users run installer to install application
   - Creates start menu and desktop shortcuts
   - Includes uninstaller

2. **Portable**: `Filament Registration-1.0.0-portable.exe`
   - Users can run directly without installation
   - Suitable for USB drives or temporary use
   - No system modifications

## Updating

To release a new version:

1. Update version in `desktop/package.json`
2. Update Laravel application code
3. Run migrations if needed
4. Rebuild application
5. Distribute new installer/portable executable

Users will need to:
- Uninstall old version (for installer)
- Install new version
- Or replace portable executable

## Security Considerations

- The bundled PHP server runs locally only (localhost)
- No external network access by default
- SQLite database is stored in application directory
- Consider code signing for production releases
- Keep PHP and dependencies updated for security patches

## License

Ensure you have proper licenses for:
- PHP (PHP License)
- Laravel (MIT License)
- Electron (MIT License)
- Any third-party packages

Include appropriate license files in the distribution.

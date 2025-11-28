# Desktop Application Build Configuration

This document describes the complete build configuration for the Filament Registration Windows desktop application.

## Configuration Files

### 1. electron-builder.json

The main build configuration file that defines:

- **Application Metadata**
  - App ID: `com.filament.registration`
  - Product Name: `Filament Registration`
  - Copyright information

- **Build Directories**
  - Output: `dist/` (build artifacts)
  - Build Resources: `build/` (icons, assets)

- **Windows Target Configuration**
  - NSIS installer (64-bit)
  - Portable executable (64-bit)
  - Custom artifact naming

- **NSIS Installer Options**
  - Multi-click installer (allows custom install path)
  - Desktop shortcut creation
  - Start menu shortcut creation
  - Custom installer/uninstaller icons

- **File Inclusion Rules**
  - Electron app files (main.js, preload.js)
  - Laravel application directories
  - Composer dependencies (vendor/)
  - Configuration files

- **Extra Resources**
  - PHP portable binary (php-bin/)
  - SQLite database
  - Environment configuration

### 2. package.json

Contains npm scripts and electron-builder configuration:

**Build Scripts:**
- `npm run build` - Create full NSIS installer
- `npm run build:portable` - Create portable executable
- `npm run build:dir` - Create unpacked directory (testing)
- `npm run verify` - Verify build configuration
- `npm run check-icon` - Check/create application icon
- `npm start` - Run in development mode

**Dependencies:**
- `electron` - Desktop application framework
- `electron-builder` - Build and packaging tool

### 3. main.js

Electron main process that handles:
- PHP server lifecycle management
- Port detection and allocation
- Window creation and management
- Resource cleanup on exit
- Error handling and user notifications

### 4. preload.js

Secure context bridge for renderer process:
- Exposes limited APIs to web content
- Maintains security isolation
- Provides IPC communication channels

## Required Resources

### Application Icon (build/icon.ico)

**Requirements:**
- Format: Windows .ico file
- Recommended sizes: 16x16, 32x32, 48x48, 64x64, 128x128, 256x256
- Color depth: 32-bit with alpha channel
- Minimum size: 256x256 pixels

**How to Create:**
1. Design icon in image editor (PNG format)
2. Convert to .ico using:
   - Online: https://convertio.co/png-ico/
   - Desktop: GIMP, Photoshop, IcoFX
3. Save as `desktop/build/icon.ico`

**Verification:**
```bash
npm run check-icon
```

### PHP Portable Binary (php-bin/)

**Requirements:**
- PHP 8.1 or higher
- Thread Safe version for Windows
- Required extensions enabled

**Directory Structure:**
```
php-bin/
├── php.exe
├── php8.dll
├── php.ini
├── ext/
│   ├── php_pdo_sqlite.dll
│   ├── php_mbstring.dll
│   ├── php_openssl.dll
│   ├── php_fileinfo.dll
│   └── ...
└── ...
```

**Setup Steps:**
1. Download from https://windows.php.net/download/
2. Extract ZIP contents to `desktop/php-bin/`
3. Rename `php.ini-production` to `php.ini`
4. Edit php.ini to enable extensions:
   ```ini
   extension=pdo_sqlite
   extension=mbstring
   extension=openssl
   extension=fileinfo
   extension=curl
   ```

### Laravel Application Files

**Required Directories:**
- `/app` - Application code
- `/bootstrap` - Bootstrap files
- `/config` - Configuration
- `/database` - Migrations, seeders, SQLite database
- `/public` - Public assets
- `/resources` - Views, frontend assets
- `/routes` - Route definitions
- `/storage` - Storage directory
- `/vendor` - Composer dependencies

**Required Files:**
- `artisan` - Artisan CLI
- `composer.json` - Composer configuration
- `composer.lock` - Dependency lock file
- `.env` or `.env.example` - Environment configuration

### SQLite Database

**Location:** `database/database.sqlite`

**Setup:**
```bash
# From project root
php artisan migrate --force
```

The database will be copied to the packaged application.

### Environment Configuration

**Production .env Settings:**
```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...  # Generate with: php artisan key:generate
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

## Build Process

### Pre-Build Checklist

1. **Install Dependencies**
   ```bash
   # Laravel dependencies
   composer install --no-dev --optimize-autoloader
   
   # Desktop dependencies
   cd desktop
   npm install
   ```

2. **Verify Configuration**
   ```bash
   npm run verify
   ```

3. **Fix Any Issues**
   - Add missing icon file
   - Add PHP binary
   - Create database
   - Configure environment

### Building

**Full Installer:**
```bash
npm run build
```
Output: `dist/Filament Registration-1.0.0-x64.exe`

**Portable Executable:**
```bash
npm run build:portable
```
Output: `dist/Filament Registration-1.0.0-portable.exe`

**Unpacked (Testing):**
```bash
npm run build:dir
```
Output: `dist/win-unpacked/`

### Build Output

**NSIS Installer:**
- Size: ~150-250 MB
- Includes installation wizard
- Creates shortcuts
- Includes uninstaller
- Requires installation

**Portable Executable:**
- Size: ~150-250 MB
- Single executable file
- No installation required
- Can run from USB drive
- Self-contained

## File Inclusion Strategy

### Included in ASAR Archive

The following are packaged in the compressed ASAR archive:
- Electron application files
- Laravel application code
- Public assets
- Configuration files
- Vendor dependencies

### Excluded from ASAR

The following are kept as separate files:
- Native Node modules (*.node files)
- PHP binary and extensions
- SQLite database
- Environment configuration

This ensures:
- PHP can execute properly
- Database can be read/written
- Native modules load correctly

## Configuration Customization

### Change Application Name

Edit `electron-builder.json`:
```json
{
  "productName": "Your App Name",
  "appId": "com.yourcompany.yourapp"
}
```

### Change Version

Edit `desktop/package.json`:
```json
{
  "version": "1.0.0"
}
```

### Modify Installer Behavior

Edit `electron-builder.json` → `nsis` section:
```json
{
  "nsis": {
    "oneClick": true,  // Single-click install
    "createDesktopShortcut": false,  // No desktop shortcut
    "allowToChangeInstallationDirectory": false  // Fixed install path
  }
}
```

### Add/Remove Files

Edit `electron-builder.json` → `files` or `extraResources`:
```json
{
  "files": [
    "main.js",
    "preload.js",
    {
      "from": "../custom-dir",
      "to": "custom-dir"
    }
  ]
}
```

### Change Compression

Edit `electron-builder.json`:
```json
{
  "compression": "maximum"  // Options: store, normal, maximum
}
```

## Testing the Build

### Test Unpacked Build

1. Build unpacked version:
   ```bash
   npm run build:dir
   ```

2. Run executable:
   ```bash
   cd dist/win-unpacked
   "Filament Registration.exe"
   ```

3. Verify:
   - Application launches
   - PHP server starts
   - Filament interface loads
   - Database operations work
   - Application closes cleanly

### Test Installer

1. Build installer:
   ```bash
   npm run build
   ```

2. Run installer:
   ```bash
   cd dist
   "Filament Registration-1.0.0-x64.exe"
   ```

3. Complete installation

4. Test installed application

5. Test uninstaller

## Troubleshooting

### Build Fails

**Error: Icon file not found**
- Solution: Add `desktop/build/icon.ico`
- Run: `npm run check-icon`

**Error: Cannot find module**
- Solution: Install dependencies
- Run: `npm install`

**Error: PHP binary not found**
- Solution: Add PHP to `desktop/php-bin/`
- See: `php-bin/README.txt`

### Application Won't Start

**PHP server fails**
- Check PHP binary is correct version
- Verify required extensions are enabled
- Check php.ini configuration

**Database errors**
- Ensure database.sqlite exists
- Run migrations: `php artisan migrate --force`
- Check file permissions

**Port conflicts**
- Application auto-detects available ports
- Check firewall settings
- Close other applications using ports 8000-8100

### Large Build Size

The build is large due to:
- PHP binary (~30-50 MB)
- Laravel vendor (~50-100 MB)
- Electron runtime (~50-80 MB)

**To reduce size:**
- Remove unused PHP extensions
- Use `--no-dev` with composer
- Remove unused Laravel packages
- Use `compression: "maximum"`

## Distribution

### Installer Distribution

**Advantages:**
- Professional installation experience
- Creates shortcuts automatically
- Includes uninstaller
- Integrates with Windows

**Disadvantages:**
- Requires installation
- Needs admin rights (optional)
- Larger download

### Portable Distribution

**Advantages:**
- No installation required
- Can run from USB drive
- No admin rights needed
- Easy to update (replace file)

**Disadvantages:**
- No shortcuts created
- No uninstaller
- Manual cleanup required

## Security Considerations

### Code Signing

For production releases, consider code signing:
- Prevents Windows SmartScreen warnings
- Verifies application authenticity
- Requires code signing certificate

**Configuration:**
```json
{
  "win": {
    "certificateFile": "path/to/cert.pfx",
    "certificatePassword": "password"
  }
}
```

### Update Mechanism

Consider implementing auto-updates:
- Use electron-updater
- Host updates on server
- Verify update signatures

### Security Best Practices

- Keep PHP updated
- Update Electron regularly
- Scan for vulnerabilities
- Use HTTPS for external requests
- Validate user input
- Sanitize database queries

## Maintenance

### Updating the Application

1. Update version in `package.json`
2. Update Laravel code
3. Run migrations if needed
4. Rebuild application
5. Test thoroughly
6. Distribute new version

### User Updates

**Installer:**
- Users uninstall old version
- Install new version
- Data may be preserved

**Portable:**
- Users replace executable
- Data in same directory preserved

## License Compliance

Ensure proper licensing for:
- PHP (PHP License)
- Laravel (MIT License)
- Electron (MIT License)
- Third-party packages

Include LICENSE file in distribution.

## Support

For build issues:
1. Run verification: `npm run verify`
2. Check BUILD.md for detailed instructions
3. Review error messages carefully
4. Check file paths and permissions
5. Verify all dependencies installed

## References

- Electron Builder: https://www.electron.build/
- Electron: https://www.electronjs.org/
- PHP for Windows: https://windows.php.net/
- Laravel: https://laravel.com/

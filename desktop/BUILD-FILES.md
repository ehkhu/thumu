# Desktop Application Build Files Reference

This document provides a complete reference of all files related to the desktop application build configuration.

## Configuration Files

### Core Configuration

| File | Purpose | Required |
|------|---------|----------|
| `electron-builder.json` | Main build configuration for electron-builder | ✅ Yes |
| `package.json` | NPM package configuration and build scripts | ✅ Yes |
| `main.js` | Electron main process (server management) | ✅ Yes |
| `preload.js` | Secure context bridge for renderer | ✅ Yes |

### Build Resources

| File/Directory | Purpose | Required |
|----------------|---------|----------|
| `build/icon.ico` | Application icon (Windows) | ✅ Yes |
| `php-bin/` | PHP portable binary and extensions | ⚠️ Production only |
| `php-bin/php.exe` | PHP executable | ⚠️ Production only |
| `php-bin/php.ini` | PHP configuration | ⚠️ Production only |
| `php-bin/ext/` | PHP extensions directory | ⚠️ Production only |

### Documentation

| File | Purpose |
|------|---------|
| `README.md` | Overview and basic usage |
| `QUICK-START.md` | Quick start build guide |
| `BUILD.md` | Detailed build instructions |
| `BUILD-CONFIG.md` | Configuration reference |
| `BUILD-FILES.md` | This file (file reference) |

### Helper Scripts

| File | Purpose | Usage |
|------|---------|-------|
| `verify-build-config.js` | Verify build configuration | `npm run verify` |
| `generate-placeholder-icon.js` | Generate placeholder icon | `npm run generate-icon` |
| `create-icon.js` | Check icon status | `npm run check-icon` |
| `prepare-build.bat` | Windows build preparation | `prepare-build.bat` |

### Instruction Files

| File | Purpose |
|------|---------|
| `build/ICON_INSTRUCTIONS.txt` | Instructions for creating icon |
| `php-bin/README.txt` | Instructions for adding PHP binary |

## File Locations

```
desktop/
├── Configuration Files
│   ├── electron-builder.json      # Build configuration
│   ├── package.json               # NPM configuration
│   ├── main.js                    # Main process
│   └── preload.js                 # Preload script
│
├── Build Resources
│   ├── build/
│   │   ├── icon.ico              # Application icon
│   │   └── ICON_INSTRUCTIONS.txt # Icon instructions
│   └── php-bin/
│       ├── php.exe               # PHP executable
│       ├── php.ini               # PHP configuration
│       ├── ext/                  # PHP extensions
│       └── README.txt            # PHP instructions
│
├── Documentation
│   ├── README.md                 # Overview
│   ├── QUICK-START.md           # Quick start guide
│   ├── BUILD.md                 # Build instructions
│   ├── BUILD-CONFIG.md          # Configuration reference
│   └── BUILD-FILES.md           # This file
│
├── Helper Scripts
│   ├── verify-build-config.js   # Configuration verification
│   ├── generate-placeholder-icon.js # Icon generation
│   ├── create-icon.js           # Icon checker
│   └── prepare-build.bat        # Windows preparation
│
└── Build Output
    └── dist/                     # Build artifacts (created by build)
        ├── win-unpacked/        # Unpacked build
        ├── *.exe                # Installers/portable
        └── *.yaml               # Build metadata
```

## electron-builder.json Structure

```json
{
  "appId": "com.filament.registration",
  "productName": "Filament Registration",
  "copyright": "Copyright © 2025",
  
  "directories": {
    "output": "dist",
    "buildResources": "build"
  },
  
  "win": {
    "target": ["nsis", "portable"],
    "icon": "build/icon.ico"
  },
  
  "nsis": {
    "oneClick": false,
    "createDesktopShortcut": true
  },
  
  "files": [
    "main.js",
    "preload.js",
    "../app",
    "../vendor",
    ...
  ],
  
  "extraResources": [
    "php-bin",
    "../database/database.sqlite"
  ]
}
```

## package.json Scripts

```json
{
  "scripts": {
    "start": "electron .",
    "build": "electron-builder build --win --publish never",
    "build:dir": "electron-builder build --win --dir",
    "build:portable": "electron-builder build --win portable --publish never",
    "verify": "node verify-build-config.js",
    "generate-icon": "node generate-placeholder-icon.js",
    "check-icon": "node create-icon.js"
  }
}
```

## Laravel Files Included in Build

The following Laravel files are included in the packaged application:

### Application Code
- `/app` - Application logic
- `/bootstrap` - Bootstrap files
- `/config` - Configuration files
- `/database` - Migrations, seeders, database
- `/public` - Public assets
- `/resources` - Views, frontend assets
- `/routes` - Route definitions
- `/storage` - Storage directory

### Dependencies
- `/vendor` - Composer dependencies

### Configuration
- `artisan` - Artisan CLI
- `composer.json` - Composer configuration
- `composer.lock` - Dependency lock
- `.env` or `.env.example` - Environment config

## Build Artifacts

After building, the following files are created in `dist/`:

### NSIS Installer Build
```
dist/
├── Filament Registration-1.0.0-x64.exe    # Installer
├── builder-debug.yml                       # Debug info
└── latest.yml                              # Update metadata
```

### Portable Build
```
dist/
├── Filament Registration-1.0.0-portable.exe  # Portable executable
├── builder-debug.yml                          # Debug info
└── latest.yml                                 # Update metadata
```

### Unpacked Build
```
dist/
└── win-unpacked/
    ├── Filament Registration.exe          # Application executable
    ├── resources/                         # Application resources
    │   ├── app.asar                      # Packaged application
    │   ├── php-bin/                      # PHP binary
    │   └── database/                     # Database
    ├── locales/                          # Electron locales
    └── *.dll                             # Electron runtime
```

## File Size Reference

Typical file sizes:

| Component | Size |
|-----------|------|
| PHP Binary | 30-50 MB |
| Laravel Vendor | 50-100 MB |
| Electron Runtime | 50-80 MB |
| Application Code | 5-10 MB |
| Database | 1-10 MB |
| **Total Build** | **150-250 MB** |

## Required vs Optional Files

### Required for Build

✅ Must have these files:
- `electron-builder.json`
- `package.json`
- `main.js`
- `preload.js`
- `build/icon.ico`
- Laravel application files
- Composer vendor directory
- SQLite database

### Optional for Development

⚠️ Can skip for development testing:
- `php-bin/` directory (use system PHP)
- Production `.env` file (use `.env.example`)

### Required for Production

✅ Must have for production distribution:
- All required files above
- `php-bin/` directory with PHP binary
- Production `.env` configuration
- `LICENSE` file (recommended)

## Verification Checklist

Use `npm run verify` to check:

1. ✅ electron-builder.json exists and is valid
2. ✅ Application icon exists
3. ⚠️ PHP binary exists (production)
4. ✅ Main application files exist
5. ✅ Laravel application files exist
6. ✅ SQLite database exists
7. ✅ Environment configuration exists
8. ✅ Composer dependencies installed
9. ✅ Node.js dependencies installed
10. ✅ LICENSE file exists

## Customization Points

Files you may want to customize:

### Application Identity
- `electron-builder.json` → `appId`, `productName`
- `package.json` → `name`, `version`, `description`

### Build Behavior
- `electron-builder.json` → `nsis` section
- `electron-builder.json` → `win` section

### File Inclusion
- `electron-builder.json` → `files` array
- `electron-builder.json` → `extraResources` array

### Application Icon
- `build/icon.ico` - Replace with custom icon

### Server Configuration
- `main.js` → Port detection logic
- `main.js` → PHP path resolution

## Build Process Flow

```
1. npm run build
   ↓
2. prebuild script runs
   ↓
3. verify-build-config.js checks configuration
   ↓
4. electron-builder reads electron-builder.json
   ↓
5. Files copied according to "files" configuration
   ↓
6. Extra resources copied to resources/
   ↓
7. Application packaged into ASAR
   ↓
8. Installer/portable executable created
   ↓
9. Output written to dist/
```

## Maintenance

### Updating the Build

When updating the application:

1. Update version in `package.json`
2. Update Laravel code
3. Run migrations if needed
4. Update documentation if needed
5. Run `npm run verify`
6. Build new version
7. Test thoroughly
8. Distribute

### Adding New Files

To include new files in the build:

1. Edit `electron-builder.json`
2. Add to `files` or `extraResources` array
3. Run `npm run verify`
4. Test with `npm run build:dir`

### Removing Files

To exclude files from the build:

1. Edit `electron-builder.json`
2. Add to `files` filter array with `!` prefix
3. Example: `"!logs/**/*"`

## Troubleshooting

### Build Fails

Check these files:
1. `electron-builder.json` - Valid JSON?
2. `package.json` - Valid JSON?
3. `build/icon.ico` - Exists?
4. `node_modules/` - Dependencies installed?

### Application Won't Start

Check these files:
1. `php-bin/php.exe` - Exists and correct version?
2. `php-bin/php.ini` - Extensions enabled?
3. `database/database.sqlite` - Exists and valid?
4. `.env` - Correct configuration?

### Large Build Size

Check these files:
1. `vendor/` - Remove dev dependencies
2. `php-bin/ext/` - Remove unused extensions
3. `electron-builder.json` - Set compression to "maximum"

## References

- Electron Builder: https://www.electron.build/
- Electron: https://www.electronjs.org/
- Node.js: https://nodejs.org/
- PHP: https://www.php.net/
- Laravel: https://laravel.com/

## Summary

This desktop application build configuration includes:

- ✅ Complete electron-builder configuration
- ✅ Comprehensive documentation
- ✅ Helper scripts for verification
- ✅ Automated build preparation
- ✅ Icon generation utilities
- ✅ Windows installer and portable builds
- ✅ PHP server integration
- ✅ Laravel application packaging
- ✅ SQLite database inclusion

All files are properly configured and ready for building Windows desktop applications.

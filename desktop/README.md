# Filament Registration Desktop Application

This directory contains the Electron-based Windows desktop application wrapper for the Laravel Filament registration system.

## Prerequisites

- Node.js (v16 or higher)
- PHP (v8.1 or higher) installed and available in PATH
- Composer dependencies installed in parent directory

## Development

1. Install dependencies:
```bash
npm install
```

2. Run the application in development mode:
```bash
npm start
```

## Building for Windows

For detailed build instructions, see [BUILD.md](BUILD.md).
For configuration details, see [BUILD-CONFIG.md](BUILD-CONFIG.md).

Quick build:

1. Install dependencies:
```bash
npm install
```

2. Verify build configuration:
```bash
npm run verify
```

3. Prepare build resources (PHP binary, icon, database)

4. Build the Windows executable:
```bash
npm run build
```

The built application will be available in the `dist/` directory.

## Documentation

- **[QUICK-START.md](QUICK-START.md)** - Quick start guide for building
- **[BUILD.md](BUILD.md)** - Detailed build instructions
- **[BUILD-CONFIG.md](BUILD-CONFIG.md)** - Configuration reference
- **[README.md](README.md)** - This file (overview)

## Configuration

### PHP Path
By default, the application uses the `php` command from your system PATH. To use a specific PHP binary, set the `PHP_PATH` environment variable:

```bash
set PHP_PATH=C:\path\to\php.exe
npm start
```

### Application Icon
A placeholder icon is generated automatically. For production, replace `build/icon.ico` with a custom icon.

Run `npm run generate-icon` to create a placeholder or `npm run check-icon` to verify.

## Structure

- `main.js` - Electron main process (server management, window creation)
- `preload.js` - Secure context bridge for renderer process
- `package.json` - NPM configuration and build settings
- `php-bin/` - PHP portable binary (added during build process)

## Packaging Notes

When building for distribution, you'll need to:

1. Download a portable PHP binary for Windows
2. Place it in the `php-bin/` directory
3. Ensure all Laravel dependencies are installed
4. Create an `.env` file from `.env.example` with production settings
5. Run the build command

The electron-builder configuration in `package.json` will automatically include:
- Laravel application files
- PHP binary
- SQLite database
- All necessary dependencies

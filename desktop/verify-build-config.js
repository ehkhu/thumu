/**
 * Build Configuration Verification Script
 * Checks that all required files and configurations are in place
 */

const fs = require('fs');
const path = require('path');

console.log('========================================');
console.log('Build Configuration Verification');
console.log('========================================');
console.log('');

let allChecksPass = true;
const warnings = [];
const errors = [];

// Check 1: electron-builder.json exists
console.log('1. Checking electron-builder.json...');
const builderConfigPath = path.join(__dirname, 'electron-builder.json');
if (fs.existsSync(builderConfigPath)) {
  console.log('   ✓ electron-builder.json found');
  try {
    const config = JSON.parse(fs.readFileSync(builderConfigPath, 'utf8'));
    console.log('   ✓ Configuration is valid JSON');
    console.log('   - App ID:', config.appId);
    console.log('   - Product Name:', config.productName);
  } catch (e) {
    errors.push('electron-builder.json is not valid JSON');
    console.log('   ✗ Configuration is invalid:', e.message);
    allChecksPass = false;
  }
} else {
  errors.push('electron-builder.json not found');
  console.log('   ✗ electron-builder.json not found');
  allChecksPass = false;
}
console.log('');

// Check 2: Icon file
console.log('2. Checking application icon...');
const iconPath = path.join(__dirname, 'build', 'icon.ico');
if (fs.existsSync(iconPath)) {
  const stats = fs.statSync(iconPath);
  console.log('   ✓ Icon file found');
  console.log('   - Size:', Math.round(stats.size / 1024), 'KB');
  if (stats.size < 1024) {
    warnings.push('Icon file is very small, may not be a proper .ico file');
    console.log('   ⚠ Warning: Icon file is very small');
  }
} else {
  errors.push('Icon file (build/icon.ico) not found - build will fail');
  console.log('   ✗ Icon file not found at:', iconPath);
  console.log('   → Run: npm run check-icon for instructions');
  allChecksPass = false;
}
console.log('');

// Check 3: PHP binary
console.log('3. Checking PHP binary...');
const phpBinPath = path.join(__dirname, 'php-bin', 'php.exe');
if (fs.existsSync(phpBinPath)) {
  console.log('   ✓ PHP binary found');
  const phpBinDir = path.join(__dirname, 'php-bin');
  const phpFiles = fs.readdirSync(phpBinDir);
  console.log('   - Files in php-bin:', phpFiles.length);
  
  // Check for essential files
  const hasPhpIni = phpFiles.includes('php.ini');
  const hasExtDir = phpFiles.includes('ext');
  
  if (!hasPhpIni) {
    warnings.push('php.ini not found in php-bin directory');
    console.log('   ⚠ Warning: php.ini not found');
  } else {
    console.log('   ✓ php.ini found');
  }
  
  if (!hasExtDir) {
    warnings.push('ext directory not found in php-bin');
    console.log('   ⚠ Warning: ext directory not found');
  } else {
    console.log('   ✓ ext directory found');
  }
} else {
  warnings.push('PHP binary not found - application will not work');
  console.log('   ⚠ Warning: PHP binary not found at:', phpBinPath);
  console.log('   → See: php-bin/README.txt for instructions');
}
console.log('');

// Check 4: Main files
console.log('4. Checking main application files...');
const mainFiles = ['main.js', 'preload.js', 'package.json'];
let mainFilesOk = true;
mainFiles.forEach(file => {
  const filePath = path.join(__dirname, file);
  if (fs.existsSync(filePath)) {
    console.log('   ✓', file);
  } else {
    errors.push(`${file} not found`);
    console.log('   ✗', file, 'not found');
    mainFilesOk = false;
    allChecksPass = false;
  }
});
console.log('');

// Check 5: Laravel application files
console.log('5. Checking Laravel application files...');
const laravelDirs = ['app', 'bootstrap', 'config', 'database', 'public', 'resources', 'routes', 'storage', 'vendor'];
const parentDir = path.join(__dirname, '..');
let laravelFilesOk = true;
laravelDirs.forEach(dir => {
  const dirPath = path.join(parentDir, dir);
  if (fs.existsSync(dirPath)) {
    console.log('   ✓', dir);
  } else {
    warnings.push(`Laravel ${dir} directory not found`);
    console.log('   ⚠', dir, 'not found');
    laravelFilesOk = false;
  }
});
console.log('');

// Check 6: Database
console.log('6. Checking SQLite database...');
const dbPath = path.join(parentDir, 'database', 'database.sqlite');
if (fs.existsSync(dbPath)) {
  const stats = fs.statSync(dbPath);
  console.log('   ✓ Database file found');
  console.log('   - Size:', Math.round(stats.size / 1024), 'KB');
} else {
  warnings.push('SQLite database not found - run: php artisan migrate');
  console.log('   ⚠ Warning: Database not found at:', dbPath);
  console.log('   → Run: php artisan migrate --force');
}
console.log('');

// Check 7: Environment file
console.log('7. Checking environment configuration...');
const envPath = path.join(parentDir, '.env');
const envExamplePath = path.join(parentDir, '.env.example');
if (fs.existsSync(envPath)) {
  console.log('   ✓ .env file found');
} else if (fs.existsSync(envExamplePath)) {
  warnings.push('.env file not found, but .env.example exists');
  console.log('   ⚠ Warning: .env not found (will use .env.example)');
} else {
  warnings.push('No environment configuration found');
  console.log('   ⚠ Warning: No .env or .env.example found');
}
console.log('');

// Check 8: Composer dependencies
console.log('8. Checking Composer dependencies...');
const vendorPath = path.join(parentDir, 'vendor');
if (fs.existsSync(vendorPath)) {
  console.log('   ✓ Vendor directory found');
  const vendorDirs = fs.readdirSync(vendorPath);
  console.log('   - Packages:', vendorDirs.length);
} else {
  errors.push('Composer dependencies not installed');
  console.log('   ✗ Vendor directory not found');
  console.log('   → Run: composer install --no-dev --optimize-autoloader');
  allChecksPass = false;
}
console.log('');

// Check 9: Node dependencies
console.log('9. Checking Node.js dependencies...');
const nodeModulesPath = path.join(__dirname, 'node_modules');
if (fs.existsSync(nodeModulesPath)) {
  console.log('   ✓ node_modules found');
  const electronPath = path.join(nodeModulesPath, 'electron');
  const builderPath = path.join(nodeModulesPath, 'electron-builder');
  
  if (fs.existsSync(electronPath)) {
    console.log('   ✓ electron installed');
  } else {
    errors.push('electron not installed');
    console.log('   ✗ electron not installed');
    allChecksPass = false;
  }
  
  if (fs.existsSync(builderPath)) {
    console.log('   ✓ electron-builder installed');
  } else {
    errors.push('electron-builder not installed');
    console.log('   ✗ electron-builder not installed');
    allChecksPass = false;
  }
} else {
  errors.push('Node dependencies not installed');
  console.log('   ✗ node_modules not found');
  console.log('   → Run: npm install');
  allChecksPass = false;
}
console.log('');

// Check 10: LICENSE file
console.log('10. Checking LICENSE file...');
const licensePath = path.join(parentDir, 'LICENSE');
if (fs.existsSync(licensePath)) {
  console.log('   ✓ LICENSE file found');
} else {
  warnings.push('LICENSE file not found');
  console.log('   ⚠ Warning: LICENSE file not found');
  console.log('   → Consider adding a LICENSE file for distribution');
}
console.log('');

// Summary
console.log('========================================');
console.log('Summary');
console.log('========================================');
console.log('');

if (errors.length > 0) {
  console.log('ERRORS (must fix before building):');
  errors.forEach((err, i) => {
    console.log(`  ${i + 1}. ${err}`);
  });
  console.log('');
}

if (warnings.length > 0) {
  console.log('WARNINGS (recommended to fix):');
  warnings.forEach((warn, i) => {
    console.log(`  ${i + 1}. ${warn}`);
  });
  console.log('');
}

if (allChecksPass && warnings.length === 0) {
  console.log('✓ All checks passed! Ready to build.');
  console.log('');
  console.log('Run one of these commands to build:');
  console.log('  npm run build          - Create installer');
  console.log('  npm run build:portable - Create portable executable');
  console.log('  npm run build:dir      - Create unpacked directory');
  console.log('');
  process.exit(0);
} else if (allChecksPass) {
  console.log('✓ All critical checks passed.');
  console.log('⚠ Some warnings present - review above.');
  console.log('');
  console.log('You can proceed with building, but consider fixing warnings.');
  console.log('');
  process.exit(0);
} else {
  console.log('✗ Build configuration incomplete.');
  console.log('  Fix the errors above before building.');
  console.log('');
  process.exit(1);
}

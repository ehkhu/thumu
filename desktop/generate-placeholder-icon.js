/**
 * Generate a minimal placeholder icon for development/testing
 * This creates a basic 256x256 icon with text
 * For production, replace with a professionally designed icon
 */

const fs = require('fs');
const path = require('path');

console.log('Generating placeholder icon...');
console.log('');

// ICO file format is complex, so we'll create a very basic one
// This is a minimal 16x16 icon with a simple pattern
// For production, use a proper icon creation tool

const iconPath = path.join(__dirname, 'build', 'icon.ico');

// Check if icon already exists
if (fs.existsSync(iconPath)) {
  console.log('Icon file already exists at:', iconPath);
  console.log('Skipping generation.');
  console.log('');
  console.log('To replace with a custom icon:');
  console.log('1. Delete the existing icon.ico');
  console.log('2. Add your custom icon.ico to desktop/build/');
  console.log('');
  process.exit(0);
}

// Create a minimal ICO file
// This is a very basic 16x16 icon with a blue square
// ICO format: Header + Directory Entry + Bitmap Data

const width = 16;
const height = 16;
const bpp = 32; // bits per pixel

// ICO Header (6 bytes)
const header = Buffer.alloc(6);
header.writeUInt16LE(0, 0);      // Reserved (must be 0)
header.writeUInt16LE(1, 2);      // Type (1 = ICO)
header.writeUInt16LE(1, 4);      // Number of images

// ICO Directory Entry (16 bytes)
const dirEntry = Buffer.alloc(16);
dirEntry.writeUInt8(width, 0);   // Width
dirEntry.writeUInt8(height, 1);  // Height
dirEntry.writeUInt8(0, 2);       // Color palette (0 = no palette)
dirEntry.writeUInt8(0, 3);       // Reserved
dirEntry.writeUInt16LE(1, 4);    // Color planes
dirEntry.writeUInt16LE(bpp, 6);  // Bits per pixel
const imageSize = 40 + (width * height * 4) + (width * height / 8); // BITMAPINFOHEADER + RGBA + AND mask
dirEntry.writeUInt32LE(imageSize, 8);  // Image size
dirEntry.writeUInt32LE(22, 12);  // Image offset (6 + 16)

// BITMAPINFOHEADER (40 bytes)
const bmpHeader = Buffer.alloc(40);
bmpHeader.writeUInt32LE(40, 0);           // Header size
bmpHeader.writeInt32LE(width, 4);         // Width
bmpHeader.writeInt32LE(height * 2, 8);    // Height (doubled for ICO)
bmpHeader.writeUInt16LE(1, 12);           // Planes
bmpHeader.writeUInt16LE(bpp, 14);         // Bits per pixel
bmpHeader.writeUInt32LE(0, 16);           // Compression (0 = none)
bmpHeader.writeUInt32LE(0, 20);           // Image size (0 = uncompressed)
bmpHeader.writeInt32LE(0, 24);            // X pixels per meter
bmpHeader.writeInt32LE(0, 28);            // Y pixels per meter
bmpHeader.writeUInt32LE(0, 32);           // Colors used
bmpHeader.writeUInt32LE(0, 36);           // Important colors

// Create image data (RGBA format, bottom-up)
const imageData = Buffer.alloc(width * height * 4);
for (let y = 0; y < height; y++) {
  for (let x = 0; x < width; x++) {
    const idx = ((height - 1 - y) * width + x) * 4; // Bottom-up
    
    // Create a simple gradient pattern
    const isEdge = x === 0 || x === width - 1 || y === 0 || y === height - 1;
    const isCenter = x > 4 && x < width - 5 && y > 4 && y < height - 5;
    
    if (isEdge) {
      // Dark blue border
      imageData[idx] = 0;      // Blue
      imageData[idx + 1] = 0;  // Green
      imageData[idx + 2] = 128; // Red
      imageData[idx + 3] = 255; // Alpha
    } else if (isCenter) {
      // Light blue center
      imageData[idx] = 255;     // Blue
      imageData[idx + 1] = 200; // Green
      imageData[idx + 2] = 100; // Red
      imageData[idx + 3] = 255; // Alpha
    } else {
      // Medium blue
      imageData[idx] = 200;     // Blue
      imageData[idx + 1] = 100; // Green
      imageData[idx + 2] = 50;  // Red
      imageData[idx + 3] = 255; // Alpha
    }
  }
}

// Create AND mask (1 bit per pixel, all transparent)
const maskSize = Math.ceil(width / 8) * height;
const andMask = Buffer.alloc(maskSize, 0);

// Combine all parts
const iconData = Buffer.concat([
  header,
  dirEntry,
  bmpHeader,
  imageData,
  andMask
]);

// Write to file
try {
  fs.writeFileSync(iconPath, iconData);
  console.log('✓ Placeholder icon created successfully!');
  console.log('  Location:', iconPath);
  console.log('  Size:', iconData.length, 'bytes');
  console.log('');
  console.log('NOTE: This is a minimal placeholder icon for development.');
  console.log('      For production, replace with a professionally designed icon.');
  console.log('');
  console.log('To create a proper icon:');
  console.log('1. Design your icon (256x256 PNG recommended)');
  console.log('2. Convert to .ico using:');
  console.log('   - Online: https://convertio.co/png-ico/');
  console.log('   - Desktop: GIMP, Photoshop, IcoFX');
  console.log('3. Replace desktop/build/icon.ico with your icon');
  console.log('');
} catch (error) {
  console.error('✗ Failed to create icon:', error.message);
  console.log('');
  console.log('Please create the icon manually:');
  console.log('1. Create or obtain a .ico file');
  console.log('2. Save it as:', iconPath);
  console.log('');
  process.exit(1);
}

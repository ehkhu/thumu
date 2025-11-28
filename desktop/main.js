const { app, BrowserWindow } = require('electron');
const { spawn } = require('child_process');
const path = require('path');
const net = require('net');

let mainWindow;
let phpServer;
let serverPort = 8000;

/**
 * Find an available port for the PHP server
 */
function findAvailablePort(startPort) {
  return new Promise((resolve, reject) => {
    const server = net.createServer();
    
    server.listen(startPort, () => {
      const port = server.address().port;
      server.close(() => resolve(port));
    });
    
    server.on('error', (err) => {
      if (err.code === 'EADDRINUSE') {
        resolve(findAvailablePort(startPort + 1));
      } else {
        reject(err);
      }
    });
  });
}

/**
 * Start the PHP built-in server
 */
async function startPhpServer() {
  try {
    serverPort = await findAvailablePort(8000);
    
    // Determine PHP path based on environment
    let phpPath;
    if (app.isPackaged) {
      // In production, use bundled PHP
      phpPath = path.join(process.resourcesPath, 'php-bin', 'php.exe');
    } else {
      // In development, use system PHP or environment variable
      phpPath = process.env.PHP_PATH || 'php';
    }
    
    // Determine Laravel path based on environment
    const laravelPath = app.isPackaged 
      ? path.join(process.resourcesPath, 'app.asar.unpacked')
      : path.join(__dirname, '..');
    const publicPath = path.join(laravelPath, 'public');
    
    console.log(`Starting PHP server on port ${serverPort}...`);
    console.log(`Laravel path: ${laravelPath}`);
    
    phpServer = spawn(phpPath, [
      '-S',
      `localhost:${serverPort}`,
      '-t',
      publicPath
    ], {
      cwd: laravelPath,
      env: {
        ...process.env,
        APP_ENV: 'production'
      }
    });
    
    // Track if server started successfully
    let serverStarted = false;
    let startupError = null;
    
    phpServer.stdout.on('data', (data) => {
      console.log(`PHP Server: ${data}`);
      if (data.toString().includes('Development Server')) {
        serverStarted = true;
      }
    });
    
    phpServer.stderr.on('data', (data) => {
      const errorMsg = data.toString();
      console.error(`PHP Server Error: ${errorMsg}`);
      
      // Capture startup errors
      if (!serverStarted) {
        startupError = errorMsg;
      }
    });
    
    phpServer.on('error', (error) => {
      console.error('Failed to start PHP process:', error);
      startupError = error.message;
    });
    
    phpServer.on('close', (code) => {
      console.log(`PHP server process exited with code ${code}`);
      if (code !== 0 && code !== null) {
        console.error(`PHP server exited unexpectedly with code ${code}`);
      }
    });
    
    // Wait for server to be ready
    await new Promise((resolve, reject) => {
      const timeout = setTimeout(() => {
        if (startupError) {
          reject(new Error(`PHP server failed to start: ${startupError}`));
        } else if (!serverStarted) {
          reject(new Error('PHP server startup timeout'));
        } else {
          resolve();
        }
      }, 3000);
      
      // Check periodically if server started
      const checkInterval = setInterval(() => {
        if (serverStarted) {
          clearInterval(checkInterval);
          clearTimeout(timeout);
          resolve();
        } else if (startupError) {
          clearInterval(checkInterval);
          clearTimeout(timeout);
          reject(new Error(`PHP server failed to start: ${startupError}`));
        }
      }, 100);
    });
    
    return `http://localhost:${serverPort}`;
  } catch (error) {
    console.error('Failed to start PHP server:', error);
    
    // Clean up if server process was created but failed
    if (phpServer) {
      phpServer.kill();
      phpServer = null;
    }
    
    throw error;
  }
}

/**
 * Stop the PHP server
 */
function stopPhpServer() {
  if (phpServer && !phpServer.killed) {
    console.log('Stopping PHP server...');
    
    try {
      // Try graceful shutdown first
      phpServer.kill('SIGTERM');
      
      // Force kill after timeout if still running
      setTimeout(() => {
        if (phpServer && !phpServer.killed) {
          console.log('Force killing PHP server...');
          phpServer.kill('SIGKILL');
        }
      }, 2000);
    } catch (error) {
      console.error('Error stopping PHP server:', error);
    }
    
    phpServer = null;
  }
}

/**
 * Create the main application window
 */
function createWindow(url) {
  mainWindow = new BrowserWindow({
    width: 1280,
    height: 800,
    webPreferences: {
      preload: path.join(__dirname, 'preload.js'),
      nodeIntegration: false,
      contextIsolation: true
    },
    icon: path.join(__dirname, 'icon.ico')
  });
  
  mainWindow.loadURL(url);
  
  // Open DevTools in development
  if (process.env.NODE_ENV === 'development') {
    mainWindow.webContents.openDevTools();
  }
  
  // Handle window close event
  mainWindow.on('close', (event) => {
    console.log('Window closing...');
    
    // Prevent default close to allow cleanup
    if (phpServer && !phpServer.killed) {
      event.preventDefault();
      
      // Stop PHP server first
      stopPhpServer();
      
      // Close window after cleanup
      setTimeout(() => {
        if (mainWindow) {
          mainWindow.destroy();
        }
      }, 500);
    }
  });
  
  mainWindow.on('closed', () => {
    console.log('Window closed');
    mainWindow = null;
  });
}

/**
 * Show error dialog to user
 */
function showErrorDialog(title, message) {
  const { dialog } = require('electron');
  dialog.showErrorBox(title, message);
}

/**
 * Application initialization
 */
app.whenReady().then(async () => {
  try {
    const serverUrl = await startPhpServer();
    createWindow(serverUrl);
  } catch (error) {
    console.error('Failed to initialize application:', error);
    
    // Show user-friendly error message
    let errorMessage = 'Failed to start the application server.\n\n';
    
    if (error.message.includes('PHP server failed to start')) {
      errorMessage += 'Please ensure PHP is installed and available in your system PATH.\n';
      errorMessage += 'You can set a custom PHP path using the PHP_PATH environment variable.';
    } else if (error.message.includes('timeout')) {
      errorMessage += 'The server took too long to start. Please try again.';
    } else {
      errorMessage += `Error: ${error.message}`;
    }
    
    showErrorDialog('Startup Error', errorMessage);
    
    // Clean up and quit
    stopPhpServer();
    app.quit();
  }
  
  app.on('activate', () => {
    if (BrowserWindow.getAllWindows().length === 0) {
      createWindow(`http://localhost:${serverPort}`);
    }
  });
});

/**
 * Quit when all windows are closed
 */
app.on('window-all-closed', () => {
  console.log('All windows closed, cleaning up...');
  stopPhpServer();
  
  // Ensure all resources are cleaned up
  if (process.platform !== 'darwin') {
    app.quit();
  }
});

/**
 * Clean up before quitting
 */
app.on('before-quit', (event) => {
  console.log('Application quitting, cleaning up resources...');
  
  // Ensure PHP server is stopped
  if (phpServer && !phpServer.killed) {
    event.preventDefault();
    stopPhpServer();
    
    // Quit after cleanup
    setTimeout(() => {
      app.exit(0);
    }, 1000);
  }
});

/**
 * Handle unexpected errors
 */
process.on('uncaughtException', (error) => {
  console.error('Uncaught exception:', error);
  stopPhpServer();
});

process.on('unhandledRejection', (reason, promise) => {
  console.error('Unhandled rejection at:', promise, 'reason:', reason);
});

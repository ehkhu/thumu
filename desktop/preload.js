const { contextBridge, ipcRenderer } = require('electron');

/**
 * Preload script for secure context bridge
 * Exposes limited APIs to the renderer process
 */

// Expose protected methods that allow the renderer process to use
// ipcRenderer without exposing the entire object
contextBridge.exposeInMainWorld('electronAPI', {
  // Example: Send message to main process
  send: (channel, data) => {
    // Whitelist channels
    const validChannels = ['app-info', 'server-status'];
    if (validChannels.includes(channel)) {
      ipcRenderer.send(channel, data);
    }
  },
  
  // Example: Receive message from main process
  receive: (channel, func) => {
    const validChannels = ['app-info', 'server-status'];
    if (validChannels.includes(channel)) {
      // Deliberately strip event as it includes `sender`
      ipcRenderer.on(channel, (event, ...args) => func(...args));
    }
  },
  
  // Get application version
  getVersion: () => {
    return process.versions.electron;
  }
});

// Log that preload script has loaded
console.log('Preload script loaded successfully');

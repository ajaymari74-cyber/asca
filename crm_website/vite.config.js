import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import tailwindcss from '@tailwindcss/vite';

const CATALYST_TARGET = 'https://ascaapi-50049461484.catalystappsail.in';

export default defineConfig({
  plugins: [react(), tailwindcss()],
  server: {
    port: 5173,
    open: false,
    proxy: {
      '/api': {
        target: CATALYST_TARGET,
        changeOrigin: true,
        secure: true,
      },
      '/health': {
        target: CATALYST_TARGET,
        changeOrigin: true,
        secure: true,
      },
      '/media_api.php': {
        target: 'https://asca.gasckk.org.in',
        changeOrigin: true,
        secure: true,
      },
    },
  },
  preview: {
    port: 4173,
    proxy: {
      '/api': {
        target: CATALYST_TARGET,
        changeOrigin: true,
        secure: true,
      },
      '/health': {
        target: CATALYST_TARGET,
        changeOrigin: true,
        secure: true,
      },
      '/media_api.php': {
        target: 'https://asca.gasckk.org.in',
        changeOrigin: true,
        secure: true,
      },
    },
  },
  build: {
    outDir: 'dist',
    sourcemap: false,
  },
});

import { defineConfig } from "vite";
import vue from "@vitejs/plugin-vue";

export default () => {
  // Proxy target: backend URL when request is sent to same origin (e.g. http://localhost:9999/api/ads).
  // Docker: set API_PROXY_TARGET=https://nginx:443 in docker-compose.
  // Local: default http://localhost (Laravel on port 80) or set in .env.
  const apiTarget = process.env.API_PROXY_TARGET ?? process.env.VITE_API_PROXY_TARGET ?? "http://localhost";
  return defineConfig({
    server: {
      host: "0.0.0.0",
      port: 3000,
      strictPort: true,
      proxy: {
        "/api": {
          target: apiTarget,
          changeOrigin: true,
          secure: false,
          timeout: 60000,
        },
        "/dashboard": {
          target: apiTarget,
          changeOrigin: true,
          secure: false,
        },
      },
    },
    build: {
      outDir: "./public",
    },
    base: "/app/",
    plugins: [vue()],
  });
};

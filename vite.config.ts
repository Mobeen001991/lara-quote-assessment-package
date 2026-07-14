import { defineConfig } from "vite";
import vue from "@vitejs/plugin-vue";
import { resolve } from "path";

export default defineConfig({
    plugins: [vue()],
    build: {
        outDir: "public/build",
        emptyOutDir: true,
        rollupOptions: {
            input: resolve(__dirname, "resources/js/app.ts"),
            output: {
                entryFileNames: "quotes.js",     
                assetFileNames: "quotes.[ext]", 
            },
        },
    },
});

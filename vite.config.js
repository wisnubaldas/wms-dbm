import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { consoleForwardPlugin } from "vite-console-forward-plugin";

export default defineConfig({
    clearScreen: false,
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: true,
        }),
        consoleForwardPlugin({
            enabled: true,
            levels: ["log", "info", "warn", "error"],
        }),
    ],
    server: {
        watch: {
            ignored: ["**/storage/framework/views/**"],
        },
        configureServer(server) {
            server.middlewares.use((req, res, next) => {
                const time = new Date().toLocaleTimeString();
                console.log(
                    `[${time}] 🌐 System Request: ${req.method} ${req.url}`,
                );
                next();
            });
        },
    },
});

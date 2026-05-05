import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/prescriptions.css',
                'resources/js/components/data-tables.js',
                'resources/js/components/form-elements.js',
                'resources/js/components/dropdowns.js',
                'resources/js/components/spinners.js',
                'resources/js/components/tabs.js',
                'resources/js/components/toast.js',
                'resources/js/components/autocomplete.js',
                'resources/js/pages/dashboard.js',
                'resources/js/pages/prescriptions-create.js',
                'resources/js/pages/prescriptions-edit.js',
                'resources/js/pages/doctors-create.js',
                'resources/js/pages/doctors-edit.js',
            ],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});

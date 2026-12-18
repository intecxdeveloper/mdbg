import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/dashboard.css',
                'resources/css/admin.css',
                'resources/css/facility.css',
                'resources/css/license.css',
                'resources/css/eis.css',
                'resources/css/module.css',
                'resources/css/profile.css',
                'resources/css/emarris.css',
                'resources/css/emarris-gis.css',
                'resources/css/emarris-laporan.css',
                'resources/css/smartassessment.css',
                'resources/css/smartassessment-gis.css',
                'resources/css/smartassessment-laporan.css',
                'resources/css/dronedata.css',
                'resources/js/app.js',
                'resources/js/facility/gis.js',
            ],
            refresh: true,
        }),
    ],
});

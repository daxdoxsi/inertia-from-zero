import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';

createInertiaApp({
    pages: {
        path: './pages',
        extension: '.vue',
        lazy: true,
        transform: (name, page) => name.replace('/', '-'),
    },
});

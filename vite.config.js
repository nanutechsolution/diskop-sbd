/**
 * Konfigurasi Utama Vite untuk Proyek Enterprise Diskoperindag
 * Menggunakan arsitektur native Tailwind CSS v4 dengan performa kompilasi ultra cepat.
 */

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        // Mengaktifkan kompilador native Tailwind CSS v4 sebelum aset Laravel diproses
        tailwindcss(),
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: [
                'resources/views/**',
                'app/Livewire/**',
                'routes/**',
            ],
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600, 700], // Menambahkan font bold untuk kebutuhan heading komponen birokrasi
                }),
            ],
        }),
    ],
    server: {
        watch: {
            // Mencegah infinite loop kompilasi akibat file caching internal Laravel
            ignored: [
                '**/storage/framework/views/**',
                '**/storage/logs/**',
            ],
        },
    },
});
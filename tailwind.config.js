import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js', // Jika Anda menggunakan JS custom
    ],

    theme: {
        extend: {
            // Menambahkan font kustom yang sudah kita impor
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                poppins: ['Poppins', ...defaultTheme.fontFamily.sans],
            },

            // Menambahkan palet warna brand "Warung Makan Bu Sri"
            colors: {
                'brand-background': '#EAF0E5', // Hijau Pucat Hangat
                'brand-primary': '#166534',    // Hijau Tua (dari Logo)
                'brand-accent': '#DC2626',      // Merah Bata (dari Logo)
                'brand-accent-dark': '#B91C1C',// Merah lebih gelap untuk hover
                'brand-secondary': '#F59E0B',   // Kuning Emas (dari Logo)
                'brand-dark': '#3f3f46',       // Coklat Tua (untuk teks)
                'brand-light': '#34A853',      // Hijau Cerah (dari MMT)
            }
        },
    },

    plugins: [forms],
};
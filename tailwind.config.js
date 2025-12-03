import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },

            colors: {
                primary: '#70e1e7ff',      // hijau elegan (utama)
                primaryDark: '#16bcddff', // hijau lebih gelap (hover)
                primarySoft: '#DFF5E6', // hijau lembut (background)
                secondary: '#52f1f1ff',   // hijau pastel
                dark: '#1A1A1A',        // hitam elegan
                light: '#F8FAF9',       // putih kehijauan
            },
        },
    },

    plugins: [forms],
};

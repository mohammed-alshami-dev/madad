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
                sans: ['Tajawal', 'Baloo Bhaijaan 2', ...defaultTheme.fontFamily.sans],
                heading: ['Baloo Bhaijaan 2', 'Tajawal', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};

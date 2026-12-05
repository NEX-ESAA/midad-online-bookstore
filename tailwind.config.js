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
                sans: ['"IBM Plex Sans Arabic"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // "Midad" means ink: a deep ink blue with a warm paper background and a gold accent.
                ink: {
                    50: '#eef3f9', 100: '#d6e2f0', 200: '#adc4e0', 300: '#7f9fca', 400: '#557bb1',
                    500: '#3a5f96', 600: '#2c4b7a', 700: '#233c62', 800: '#1b2f4d', 900: '#13223a', 950: '#0b1526',
                },
                gold: { 50: '#fdf8e8', 100: '#f9ecc2', 200: '#f2d98a', 300: '#e9c350', 400: '#d9a92a', 500: '#bf8f1c', 600: '#9a7016', 700: '#765513' },
                paper: '#faf7f2',
            },
        },
    },

    plugins: [forms],
};

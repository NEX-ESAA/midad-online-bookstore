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
                sans: ['Cairo', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // "Midad" means ink: a deep ink blue with a warm paper background and a gold accent.
                ink: {
                    50: '#eef3f9', 100: '#d6e2f0', 200: '#adc4e0', 300: '#7f9fca', 400: '#557bb1',
                    500: '#3a5f96', 600: '#2c4b7a', 700: '#233c62', 800: '#1b2f4d', 900: '#13223a', 950: '#0b1526',
                },
                gold: { 50: '#fdf8e8', 100: '#f9ecc2', 200: '#f2d98a', 300: '#e9c350', 400: '#d9a92a', 500: '#bf8f1c', 600: '#9a7016', 700: '#765513' },
                paper: '#faf7f2',
                // Admin panel palette, from the TailAdmin template (MIT).
                brand: {
                    25: '#f2f7ff', 50: '#ecf3ff', 100: '#dde9ff', 200: '#c2d6ff', 300: '#9cb9ff', 400: '#7592ff',
                    500: '#465fff', 600: '#3641f5', 700: '#2a31d8', 800: '#252dae', 900: '#262e89', 950: '#161950',
                },
            },
            fontSize: {
                'theme-xs': ['12px', '18px'],
                'theme-sm': ['14px', '20px'],
                'title-sm': ['20px', '30px'],
                'title-md': ['28px', '36px'],
            },
            boxShadow: {
                'theme-xs': '0px 1px 2px 0px rgba(16, 24, 40, 0.05)',
                'theme-sm': '0px 1px 3px 0px rgba(16, 24, 40, 0.1), 0px 1px 2px 0px rgba(16, 24, 40, 0.06)',
                'theme-md': '0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06)',
                'theme-lg': '0px 12px 16px -4px rgba(16, 24, 40, 0.08), 0px 4px 6px -2px rgba(16, 24, 40, 0.03)',
            },
        },
    },

    plugins: [forms],
};

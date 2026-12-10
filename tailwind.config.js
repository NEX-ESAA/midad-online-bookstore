import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const shades = [25, 50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950];
const vars = (name) => Object.fromEntries(shades.map((s) => [s, `rgb(var(--${name}-${s}) / <alpha-value>)`]));

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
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
            // Every theme color comes from a CSS variable (resources/css/theme.css), so html.dark swaps the palette.
            colors: {
                gray: vars('gray'), stone: vars('stone'), ink: vars('ink'), brand: vars('brand'),
                gold: { 50: '#fdf8e8', 100: '#f9ecc2', 200: '#f2d98a', 300: '#e9c350', 400: '#d9a92a', 500: '#bf8f1c', 600: '#9a7016', 700: '#765513' },
                paper: 'rgb(var(--paper) / <alpha-value>)',
            },
            // Ink and brand play two roles: dark backgrounds (kept deep in dark mode) and text (made light in dark mode).
            textColor: { ink: vars('ink-text'), brand: vars('brand-text') },
            backgroundColor: { white: 'rgb(var(--surface) / <alpha-value>)' },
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

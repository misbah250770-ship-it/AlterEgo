import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                serif: ['"Cormorant Garamond"', ...defaultTheme.fontFamily.serif],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                crimson: {
                    400: '#FF3B30',
                    500: '#E10600',
                    600: '#B80000',
                    glow: '#FF1744',
                },
                obsidian: {
                    950: '#0A0A0F',
                    900: '#14141C',
                    800: '#1C1C27',
                },
                blush: {
                    50: '#FFF5F5',
                    100: '#FFE8E8',
                },
            },
            boxShadow: {
                crimson: '0 20px 60px -15px rgba(225, 6, 0, 0.35)',
                'crimson-sm': '0 10px 30px -10px rgba(225, 6, 0, 0.25)',
                glass: '0 24px 64px -20px rgba(10, 10, 15, 0.55)',
            },
        },
    },
    plugins: [forms],
};

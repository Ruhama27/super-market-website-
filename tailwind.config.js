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
            colors: {
                brand: {
                    green: '#1f6b3a',
                    dark: '#0f3d21',
                    black: '#111111',
                    light: '#f5f7f5',
                    secondary: '#6b7280',
                },
            },
            fontFamily: {
                sans: ['Figtree', 'Noto Sans Ethiopic', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};

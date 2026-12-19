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
                    soft: '#e8f1eb',
                    black: '#111111',
                    light: '#f5f7f5',
                    border: '#e2e7e3',
                    muted: '#525a65',
                    secondary: '#6b7280',
                },
            },
            fontFamily: {
                sans: ['Figtree', 'Noto Sans Ethiopic', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                card: '0 1px 3px rgba(17, 17, 17, 0.06), 0 1px 2px rgba(17, 17, 17, 0.04)',
                'card-hover': '0 10px 24px -8px rgba(15, 61, 33, 0.14), 0 4px 8px -4px rgba(17, 17, 17, 0.06)',
                header: '0 1px 12px rgba(17, 17, 17, 0.06)',
            },
            minHeight: {
                tap: '44px',
            },
            minWidth: {
                tap: '44px',
            },
        },
    },

    plugins: [forms],
};

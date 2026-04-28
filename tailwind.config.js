import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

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
            colors: {
                indigo: {
                    500: '#6366f1',
                    600: '#4f46e5',
                },
                slate: {
                    950: '#020617',
                }
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                outfit: ['Outfit', 'sans-serif'],
            },
            boxShadow: {
                'neon': '0 0 15px rgba(99, 102, 241, 0.4)',
                'tech': '0 0 20px -5px rgba(99, 102, 241, 0.15)',
            }
        },
    },

    plugins: [forms],
};
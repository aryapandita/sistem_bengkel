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
                bengkel: {
                    bg: '#E3FDFD',
                    card: '#CBF1F5',
                    hover: '#A6E3E9',
                    primary: '#71C9CE',
                    text: '#0E4B4F',
                },
            },
        },
    },

    plugins: [forms],
};

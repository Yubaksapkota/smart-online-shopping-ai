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
                sans: ['Jost', ...defaultTheme.fontFamily.sans],
                allura: ['Allura', 'cursive'],
            },
            colors: {
                'primary-dark': '#222222',
                'secondary-gray': '#767676',
                'accent-gold': '#b9a16b',
                'accent-red': '#ef4444',
                'bg-light': '#faf9f8',
                'border-gray': '#e5e5e5',
            },
        },
    },

    plugins: [forms],
};

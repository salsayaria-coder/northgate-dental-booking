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
            // Northgate Dental brand
            colors: {
                // Calm medical teal — the primary brand color.
                primary: {
                    50: '#effaf9',
                    100: '#d7f1f0',
                    200: '#b3e4e2',
                    300: '#81d0cf',
                    400: '#4db3b3',
                    500: '#2d9897',
                    600: '#0e7c7b', // base brand teal
                    700: '#0e6362',
                    800: '#104f4f',
                    900: '#124242',
                    950: '#042525',
                },
                // Warm amber accent, reserved for calls to action.
                accent: {
                    400: '#fbab3c',
                    500: '#f59723',
                    600: '#d97a0e',
                },
            },
            fontFamily: {
                sans: ['"Nunito Sans"', ...defaultTheme.fontFamily.sans],
                // Young Serif carries the headlines; body copy stays on Nunito Sans.
                display: ['"Young Serif"', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};

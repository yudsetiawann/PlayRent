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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['"Outfit"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                cream: {
                    50: '#FFFDF9',
                    100: '#FFF8EE',
                    200: '#F7EDE0',
                    300: '#EAD8C3',
                },
                espresso: {
                    900: '#23191E',
                    800: '#382A30',
                    700: '#54424A',
                    500: '#7D6A71',
                },
                coral: {
                    50: '#FFF2EE',
                    100: '#FFE0D6',
                    200: '#FFC0AD',
                    400: '#F27B5E',
                    500: '#E85D3F',
                    600: '#D14324',
                    700: '#AD3217',
                },
                sage: {
                    50: '#EFFAF5',
                    100: '#D7F3E5',
                    600: '#238360',
                    700: '#1B684C',
                },
                honey: {
                    50: '#FFF9EB',
                    100: '#FDECC8',
                    600: '#C97B12',
                    700: '#9E5C0A',
                },
                berry: {
                    50: '#FCF0F6',
                    100: '#F7D7E8',
                    600: '#8E3563',
                    700: '#6E264B',
                },
            },
            boxShadow: {
                'warm-sm': '0 4px 14px -4px rgba(56, 32, 24, 0.08), 0 2px 6px -2px rgba(56, 32, 24, 0.04)',
                'warm-md': '0 12px 28px -8px rgba(56, 32, 24, 0.12), 0 4px 10px -4px rgba(56, 32, 24, 0.06)',
                'warm-lg': '0 22px 44px -12px rgba(56, 32, 24, 0.16), 0 8px 16px -6px rgba(56, 32, 24, 0.07)',
                'tactile': '0 4px 0 0 rgba(173, 50, 23, 0.9)',
                'tactile-dark': '0 4px 0 0 rgba(35, 25, 30, 0.9)',
            },
        },
    },

    plugins: [forms],
};

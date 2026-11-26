import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: ['variant', '&:is(.dark, .dark *):not(.light-zone):not(.light-zone *)'], //
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                navy: {
                    50:  '#F0F4FA',
                    100: '#D9E2F0',
                    200: '#B3C5E1',
                    300: '#8CA8D2',
                    400: '#668BC3',
                    500: '#406EB4',
                    600: '#1E3A5F',
                    700: '#162C48',
                    800: '#0F1F33',
                    900: '#0A1522',
                    950: '#050B12',
                },
            },
            animation: {
                'fade-in': 'fadeIn 0.6s ease-in-out',
                'fade-in-up': 'fadeInUp 0.6s ease-out',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                fadeInUp: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
        },
    },

    plugins: [forms],
};
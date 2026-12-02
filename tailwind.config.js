import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                ink: {
                    DEFAULT: '#0A0A0A',
                    soft: '#262626',
                },
                paper: '#FFFFFF',
                canvas: '#F8FAFC',
                brutal: {
                    indigo: '#6366F1',
                    indigo2: '#686DE0',
                    purple: '#2E1A47',
                    'purple-deep': '#26143D',
                    yellow: '#FACC15',
                    pink: '#F472B6',
                    magenta: '#EC4899',
                    orange: '#FB923C',
                    teal: '#14B8A6',
                    lime: '#A3E635',
                    green: '#22C55E',
                    red: '#EF4444',
                    sky: '#38BDF8',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                display: ['"Archivo Black"', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                brutal: '4px 4px 0 0 #0A0A0A',
                'brutal-sm': '3px 3px 0 0 #0A0A0A',
                'brutal-xs': '2px 2px 0 0 #0A0A0A',
                'brutal-lg': '8px 8px 0 0 #0A0A0A',
                'brutal-xl': '12px 12px 0 0 #0A0A0A',
                'brutal-none': 'none',
                'brutal-yellow': '6px 6px 0 0 #FACC15',
                'brutal-pink': '6px 6px 0 0 #F472B6',
                'brutal-teal': '6px 6px 0 0 #14B8A6',
            },
        },
    },

    plugins: [forms],
};

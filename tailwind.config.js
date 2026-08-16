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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'clinic-bg': '#f6fbfa',
                'clinic-surface': '#ffffff',
                'clinic-border': '#e2e8f0',

                // Text scale — use these three, not raw slate values.
                'clinic-heading': '#0f172a',
                'clinic-text': '#475569',
                'clinic-muted': '#94a3b8',

                'clinic-accent': {
                    DEFAULT: '#0d9488',
                    hover: '#0f766e',
                    soft: '#f0fdfa',
                    ring: '#5eead4',
                },

                // Semantic status tokens, shared by badges/alerts/buttons.
                'clinic-success': { DEFAULT: '#059669', soft: '#ecfdf5', text: '#047857' },
                'clinic-warning': { DEFAULT: '#d97706', soft: '#fffbeb', text: '#b45309' },
                'clinic-danger': { DEFAULT: '#dc2626', soft: '#fef2f2', text: '#b91c1c' },
                'clinic-info': { DEFAULT: '#0284c7', soft: '#f0f9ff', text: '#0369a1' },
            },
            boxShadow: {
                card: '0 1px 2px 0 rgb(15 23 42 / 0.04), 0 1px 3px 0 rgb(15 23 42 / 0.06)',
                'card-hover': '0 4px 12px -2px rgb(15 23 42 / 0.08), 0 2px 6px -2px rgb(15 23 42 / 0.06)',
                accent: '0 4px 12px -2px rgb(13 148 136 / 0.35)',
            },
            transitionDuration: {
                DEFAULT: '150ms',
            },
        },
    },

    plugins: [forms],
};

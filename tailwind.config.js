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
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // MJS bikes marketplace palette
                primary: {
                    DEFAULT: '#F9561F',
                    hover: '#EF4006',
                },
                navy: '#1E3A8A',
                dark: '#111116',
                'dark-surface': '#1E1E24',
                success: '#10B981',
                warning: '#F59E0B',
                danger: '#EF4444',
                background: '#FFFFFF',
                'secondary-bg': '#F8F9FA',
                border: '#E9ECEF',
                'primary-text': '#1F2937',
                'secondary-text': '#6B7280',
                'success-text': '#065F46',
            },
            boxShadow: {
                soft: '0 4px 20px rgba(0, 0, 0, 0.03)',
                card: '0 4px 20px rgba(0, 0, 0, 0.03)',
                'card-hover': '0 12px 30px rgba(0, 0, 0, 0.08)',
                brand: '0 4px 10px rgba(249, 86, 31, 0.15)',
                'brand-lg': '0 6px 15px rgba(249, 86, 31, 0.25)',
            },
            borderRadius: {
                pill: '30px',
            },
            transitionTimingFunction: {
                smooth: 'cubic-bezier(0.4, 0, 0.2, 1)',
            },
        },
    },

    plugins: [forms],
};

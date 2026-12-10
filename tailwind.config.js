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
                display: ['"Space Grotesk"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Semantic Design Tokens (Light in :root, Dark in .theme-dark)
                canvas: 'var(--bg)',
                surface: 'var(--surface)',
                'surface-2': 'var(--surface-2)',
                line: 'var(--border)',
                ink: 'var(--text)',
                muted: 'var(--muted)',
                primary: {
                    DEFAULT: 'var(--primary)',
                    hover: 'var(--primary-hover)',
                    contrast: 'var(--primary-contrast)',
                },
                accent: {
                    DEFAULT: 'var(--accent)',
                    hover: 'var(--accent-hover)',
                    contrast: 'var(--accent-contrast)',
                },
                status: {
                    'available-bg': 'var(--status-available-bg)',
                    'available-fg': 'var(--status-available-fg)',
                    'available-border': 'var(--status-available-border)',
                    'in-use-bg': 'var(--status-in-use-bg)',
                    'in-use-fg': 'var(--status-in-use-fg)',
                    'in-use-border': 'var(--status-in-use-border)',
                    'booked-bg': 'var(--status-booked-bg)',
                    'booked-fg': 'var(--status-booked-fg)',
                    'booked-border': 'var(--status-booked-border)',
                    'maintenance-bg': 'var(--status-maintenance-bg)',
                    'maintenance-fg': 'var(--status-maintenance-fg)',
                    'maintenance-border': 'var(--status-maintenance-border)',
                    'overdue-bg': 'var(--status-overdue-bg)',
                    'overdue-fg': 'var(--status-overdue-fg)',
                    'overdue-border': 'var(--status-overdue-border)',
                },
                // Legacy aliases kept temporarily during migration (cleaned in Fase 6)
                cream: { 50: '#FFFDF9', 100: '#FFF8EE', 200: '#F7EDE0', 300: '#EAD8C3' },
                espresso: { 900: '#14161F', 800: '#1B2038', 700: '#5E6273', 500: '#6B6F80' },
                coral: { 50: '#FFF2EE', 100: '#FFE0D6', 200: '#FFC0AD', 400: '#FF7455', 500: '#FF5A36', 600: '#D43816', 700: '#B82E10' },
                sage: { 50: '#EFFAF5', 100: '#D7F3E5', 600: '#166534', 700: '#14532D' },
                honey: { 50: '#FFF9EB', 100: '#FDECC8', 600: '#92400E', 700: '#78350F' },
                berry: { 50: '#FCF0F6', 100: '#F7D7E8', 600: '#9F1239', 700: '#881337' },
            },
            borderRadius: {
                sm: '8px',
                md: '12px',
                lg: '16px',
                xl: '24px',
            },
            boxShadow: {
                card: 'var(--shadow-card)',
                elevated: 'var(--shadow-elevated)',
                'glow-primary': 'var(--glow-primary)',
                'glow-accent': 'var(--glow-accent)',
            },
        },
    },

    plugins: [forms],
};

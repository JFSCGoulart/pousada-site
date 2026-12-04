import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                serif: ['Cormorant Garamond', 'serif'],
                script: ['Great Vibes', 'cursive'],
            },
            colors: {
                primary: '#0F52BA',
                secondary: '#6CA6E4',
                background: '#F8F5EE',
                card: '#D4EAF7',
                accent: '#C9A87C',
                text: { DEFAULT: '#1E2A3E', light: '#5B6F8C' },
            },
        },
    },
    plugins: [forms, typography, require('tailwindcss-animate')],
};

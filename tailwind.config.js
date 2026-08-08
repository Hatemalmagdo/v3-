import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Tajawal', 'sans-serif', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: { DEFAULT: '#C09F62', foreground: '#ffffff', light: '#D8C396', dark: '#9D7F48' },
                background: '#FDFCF9',
                foreground: '#4A331C',
                card: '#ffffff',
                border: '#EAE5D9',
                muted: '#F2EEE6',
                destructive: 'hsl(0, 84%, 60%)',
                success: 'hsl(142, 71%, 45%)',
                warning: 'hsl(38, 92%, 50%)',
                tan: {
                    '50': '#faf8f2',
                    '100': '#f4efe0',
                    '200': '#e7ddc1',
                    '300': '#d8c699',
                    '400': '#caad78',
                    '500': '#bb9254',
                    '600': '#ad7f49',
                    '700': '#90663e',
                    '800': '#755337',
                    '900': '#5f452f',
                    '950': '#332317',
                }
            }
        },
    },
    plugins: [],
};

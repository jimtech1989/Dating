/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        '../trustheart_app/resources/views/**/*.blade.php',
        '../preview/**/*.html',
    ],
    theme: {
        extend: {
            colors: {
                love: {
                    red: '#E4293F',
                    'red-dark': '#C81B31',
                    'red-deep': '#B3122B',
                    'red-darker': '#96081F',
                    pink: '#FBE3E7',
                    'pink-soft': '#FFF1F3',
                    ink: '#22293A',
                    gray: '#6B7280',
                    gold: '#F4B740',
                },
            },
            fontFamily: {
                sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                display: ['"Playfair Display"', 'Georgia', 'serif'],
                script: ['"Dancing Script"', 'cursive'],
            },
        },
    },
    plugins: [],
};

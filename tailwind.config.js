/** @type {import('tailwindcss').Config} */
export default {
    darkMode: "class",
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                "primary": "#e25532",
                "primary-hover": "#c94626",
                "background-light": "#f8f6f6",
                "background-dark": "#211411",
                "surface-light": "#ffffff",
                "surface-dark": "#2a1a17",
                "text-main": "#1b110e",
                "text-sub": "#955e50",
                "olive-accent": "#5c6b48",
                "secondary-green": "#556b2f",
                "rating-yellow": "#dcb74b",
                "charcoal": "#1e1e1e",
                "olive": "#808000",
                "turmeric": "#E6A15C",
            },
            fontFamily: {
                "display": ["Manrope", "sans-serif"],
                "serif": ["Playfair Display", "serif"],
            },
            borderRadius: {
                "DEFAULT": "0.25rem",
                "lg": "0.5rem",
                "xl": "0.75rem",
                "2xl": "1rem",
                "full": "9999px"
            },
            boxShadow: {
                "soft": "0 10px 40px -10px rgba(0,0,0,0.15)",
            }
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
    ],
}

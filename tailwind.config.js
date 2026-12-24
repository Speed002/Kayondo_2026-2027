/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            colors: {
                // Kayondo Boda Loans theme: deep navy surfaces with a sky-blue accent.
                // Use these names everywhere instead of one-off hex values.
                brand: {
                    950: '#09203f', // page background (bottom of gradient)
                    900: '#1f3d54', // page background (top of gradient)
                    800: '#1c374d', // cards / panels
                    700: '#254660', // navigation, raised controls
                    600: '#2f5878', // hover on raised controls
                    500: '#3a6a8f', // borders that need to stand out
                },
                // Legacy names kept so existing markup keeps working
                'nav-blue': '#254660',
                'light-blue': '#1c374d',
                'transparent-dark': 'rgb(0 0 0 / 0.3)',
            },
            opacity: {
                15: '0.15',
                35: '0.35',
            },
            backgroundImage: {
                'app-gradient': 'linear-gradient(to top, #09203f 0%, #1f3d54 100%)',
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
    ],
}

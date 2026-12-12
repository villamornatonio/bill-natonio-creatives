/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{vue,js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        ink: '#20211f',
        muted: '#777970',
        paper: '#fff',
        cream: '#f5f3ee',
        accent: '#d9b52e',
        line: '#e9e7e1',
      },
      fontFamily: {
        sans: ["'DM Sans'", 'Arial', 'sans-serif'],
        serif: ["'Playfair Display'", 'Georgia', 'serif'],
      },
      screens: {
        sm: '640px',
        md: '768px',
        lg: '1024px',
        xl: '1280px',
      },
    },
  },
  plugins: [],
}

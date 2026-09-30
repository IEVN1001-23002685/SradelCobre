/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'primary': '#f9b426',
        'secondary': '#885f1a',
        'tertiary': '#a49d7a',
        'quaternary': '#e3e3cb',
        'quinary': '#2f2c2b',
        'primary-text': '#000000',
        'secondary-text': '#ffffff',
      },
      fontFamily: {
        'jost': ['Jost', 'sans-serif'],
        'lexend': ['Lexend Deca', 'sans-serif']
      },
    },
  },
  plugins: [],
}
/** @type {import('tailwindcss').Config} */
module.exports = {
  important: true,
  darkMode: ['selector', '[data-theme="dark"]'],
  content: [
    "./template-parts/**/*.php",
    "./**/*.php",
    "./js/**/*.js",
    "./*.php",
    "./inc/**/*.php",
    "./components/**/*.php",
    "./blocks/**/*.php",
    "./js/**/*.js"


  ],
  theme: {

    screens: {

      'sm': '640px',

      'md': '768px',

      'lg': '1024px',

      '2lg': '1161px',

      'xl': '1280px',

      'xxl': '1418px',

      '2xl': '1536px',

      '3xl': '1766px',

    },
    fontFamily: {
      monospace:['IBMPlexMono', 'monospace'],
      'body': ['"IBMPlexMono"'],
    },
    themes: ["light", "dark"],
    container: {
      center: true,
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
  ],
}
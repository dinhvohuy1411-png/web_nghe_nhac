module.exports = {
  darkMode: 'class',
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        primary: "#7f13ec",
        'background-light': '#f7f6f8',
        'background-dark': '#191022',
      },
      fontFamily: {
        display: ['"Spline Sans"', 'sans-serif'],
      },
    },
  },
}
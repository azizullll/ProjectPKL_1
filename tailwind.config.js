/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        blue: {
          950: '#0A2342', // Warna biru tua untuk navbar
        }
      },
      backgroundImage: {
        'wave': "url('data:image/svg+xml,%3Csvg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 1000 1000\" preserveAspectRatio=\"none\"%3E%3Cpath fill=\"%23FFFFFF\" d=\"M0,0 C500,200 500,800 1000,1000 L1000,0 Z\" opacity=\"0.1\"%3E%3C/path%3E%3C/svg%3E')"
      }
    },
  },
  plugins: [],
} 
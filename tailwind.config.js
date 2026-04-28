/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class',
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        // Palet warna Dark Mode sesuai referensi
        dark: {
          900: '#121212', // Background utama (Hitam pekat)
          800: '#1e1e1e', // Card/Panel background
          700: '#2d2d2d', // Border & Divider
        },
        primary: {
          500: '#22c55e', // Hijau terang
          600: '#16a34a', // Hijau agak gelap
        }
      }
    },
  },
  plugins: [],
}
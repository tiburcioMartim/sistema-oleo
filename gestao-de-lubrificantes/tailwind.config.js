/** @type {import('tailwindcss').Config} */
export default {
  content: ["./index.html", "./src/**/*.{js,ts,jsx,tsx}"],
  theme: {
    extend: {
      colors: {
        brand: {
          blue_dark: '#1a1f24',
          blue_1: '#181F27',
          blue_3: '#2b3541',
          verde_1: '#72c354',
          gray_light: '#b7b5ad',
        },
      },
    },
  },
  plugins: [],
}
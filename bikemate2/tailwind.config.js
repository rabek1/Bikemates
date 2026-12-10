/** Palette sampled from the BikeMate design tables, plus the amber accent and coffee hero color from the home-page reference. */
export default {
  content: ['./resources/**/*.blade.php', './resources/**/*.js'],
  theme: {
    extend: {
      colors: {
        navy: { DEFAULT: '#1e2741', deep: '#162338', soft: '#4a5468' },
        paper: '#f6f7f9',
        mist: '#f0f4f8',
        line: '#dee3ea',
        accent: { DEFAULT: '#e8a317', dark: '#c98a0b' },
        night: '#171717', // navbar / floating buttons
        coffee: '#3b3a3b', // hero fallback color; match it to your downloaded image
      },
      fontFamily: { sans: ['Urbanist', '"DejaVu Sans"', 'Verdana', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
    },
  },
  plugins: [],
};

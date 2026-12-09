module.exports = {
  content: ['./app/**/*.php', './public/assets/js/*.js'],
  safelist: ['urg-rendah', 'urg-sedang', 'urg-tinggi', 'urg-darurat', 'badge-menunggu', 'badge-diverifikasi', 'badge-diproses', 'badge-selesai', 'badge-ditolak', 'toast-success', 'toast-error', 'toast-info'],
  theme: {
    extend: {
      colors: {
        forest: '#1f3d2b', sand: '#e8dcc4', paper: '#faf8f3', ink: '#262a27', muted: '#625e55', stone: '#b9b2a4',
        violet: { DEFAULT: '#8b5cf6', dark: '#6d3fd9', deep: '#5b2fc0' },
      },
      fontFamily: { sans: ['Jakarta', 'system-ui', 'sans-serif'], display: ['Grotesk', 'Jakarta', 'sans-serif'] },
      boxShadow: { soft: '0 8px 28px -18px rgba(31,61,43,.35)' },
    },
  },
};

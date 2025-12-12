import { defineConfig } from 'tailwindcss/defaultConfig'

export default {
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.{js,jsx,ts,tsx,vue}',
  ],
  // Keep common gradient color utilities in production builds
  // (Some CI/scan setups may miss color/shade usage — safelist prevents accidental purge)
  safelist: [
    { pattern: /(^from-|^to-)(blue|indigo|gray|green|red|yellow|pink|purple)-\d{2,3}$/ },
    'bg-gradient-to-br'
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}

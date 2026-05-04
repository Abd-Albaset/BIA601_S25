/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class',
  content: [
        // مسارات ملفات Blade
        "./resources/**/*.blade.php",
        // مسارات ملفات JS و Vue إن وجدت
        "./resources/**/*.js",
        "./resources/**/*.vue",
  ],
  theme: {
    extend: {
        colors: {
    // === Backgrounds (Updated to Blue/White palette) ===
    'dark-primary': '#0B1120', 
    'dark-secondary': '#151C2C',
    'card-bg': '#1E293B',
    'border-line': '#334155',

    // === Text (Updated for better contrast) ===
    'text-primary': '#F8FAFC',
    'text-secondary': '#94A3B8',
    'text-tertiary': '#64748B',

    // === Accents (Names kept, Hashes changed to Blue) ===
    'accent-yellow': '#0052FF',  /* Now a Vibrant Blue */
    'button-yellow': '#3B82F6',  /* Now a Lighter Sky Blue */
    'success-green': '#10B981',
    'error-red': '#EF4444',

    // === Semantic Mapping (Unchanged) ===
    'primary-bg': 'var(--color-primary-bg)',
    'secondary-bg': 'var(--color-secondary-bg)',
    'element-bg': 'var(--color-element-bg)',
    'border': 'var(--color-border)',

    'primary-text': 'var(--color-primary-text)',
    'secondary-text': 'var(--color-secondary-text)',
    'tertiary-text': 'var(--color-tertiary-text)',
},
    },
  },
  plugins: [
      require('@tailwindcss/line-clamp'),
  ],
    safelist: [
        '!border-accent-yellow',
        '!text-accent-yellow',
        'bg-card-bg',
    ],

}


# TechFlow - Laravel + Vue Website

A clean, professional website built with **Laravel 12**, **Vue 3**, and **Inertia.js**.

## 📋 Pages Included

- **Home** (/) - Homepage with hero section, features, and statistics
- **Services** (/services) - Service offerings with detailed information
- **About** (/about) - Company information, mission, vision, and team
- **Contact** (/contact) - Contact form and information

## 🚀 Get Started

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup Application
```bash
php artisan key:generate
```

### 3. Run Development
```bash
# Terminal 1 - Frontend
npm run dev

# Terminal 2 - Backend (new terminal)
php artisan serve
```

### 4. Visit Application
**http://localhost:8000**

## 📦 Production Build
```bash
npm run build
```

## 🛠 Tech Stack

- **Backend**: Laravel 12
- **Frontend**: Vue 3
- **Bridge**: Inertia.js
- **Styling**: Tailwind CSS
- **Build Tool**: Vite

## 📁 Key Files

```
app/Http/Controllers/PageController.php  - Main controller
routes/web.php                           - Web routes
resources/js/pages/                      - Page components
resources/js/layouts/Layout.vue          - Main layout
resources/css/app.css                    - Styles
```

## 📚 Need Help?

Check `ARCHIVE/Documentation/` for:
- Setup guides
- Architecture details
- Customization instructions
- Troubleshooting

Or see `CLEANUP_SUMMARY.md` for what files are included.

## 📞 Resources

- [Laravel Docs](https://laravel.com/docs/12.x)
- [Vue Docs](https://vuejs.org)
- [Inertia Docs](https://inertiajs.com)
- [Tailwind Docs](https://tailwindcss.com)

---

**Clean, ready-to-use Laravel + Vue website** ✅

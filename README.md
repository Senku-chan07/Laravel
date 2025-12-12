# TechFlow - Laravel + Vue Website

A professional website built with **Laravel 12**, **Vue 3**, and **Inertia.js**.

## 📋 Pages

- **Home** (/) - Homepage with hero, features, and stats
- **Services** (/services) - Service offerings and benefits
- **About** (/about) - Company information and team
- **Contact** (/contact) - Contact form and information

## 🚀 Quick Start

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup
```bash
php artisan key:generate
```

### 3. Development
```bash
# Terminal 1
npm run dev

# Terminal 2
php artisan serve
```

Visit: **http://localhost:8000**

## 📦 Production Build
```bash
npm run build
```

## 📁 Project Structure

```
├── app/Http/Controllers/PageController.php
├── routes/web.php
├── resources/js/pages/ (Home, Services, About, Contact)
├── resources/js/layouts/Layout.vue
├── package.json
├── composer.json
├── vite.config.js
├── tailwind.config.js
├── .env
└── ARCHIVE/Documentation/ (setup guides, more details)
```

## 📚 Documentation

For detailed guides, see **ARCHIVE/Documentation/** folder.

## 📞 Resources

- [Laravel Docs](https://laravel.com/docs/12.x)
- [Vue Docs](https://vuejs.org)
- [Inertia Docs](https://inertiajs.com)
- [Tailwind Docs](https://tailwindcss.com)

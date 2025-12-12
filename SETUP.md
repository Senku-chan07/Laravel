# Quick Start Guide for TechFlow

This script contains the steps needed to get your Laravel + Vue application running.

## Step-by-Step Instructions

### 1. Navigate to Project Directory
```powershell
cd "C:\Users\CLienT\Documents\LaravelVueWebsite"
```

### 2. Install PHP Dependencies
```powershell
composer install
```

If Composer is not installed, follow this guide:
https://getcomposer.org/download/

### 3. Install Node Dependencies
```powershell
npm install
```

If npm is not installed, download Node.js from:
https://nodejs.org/ (LTS version recommended)

### 4. Generate Application Key
```powershell
php artisan key:generate
```

### 5. Build Frontend Assets (Development)
```powershell
npm run dev
```

This starts Vite in development mode with hot module replacement.

### 6. In a New Terminal, Start Laravel Server
```powershell
cd "C:\Users\CLienT\Documents\LaravelVueWebsite"
php artisan serve
```

This starts the development server on http://localhost:8000

### 7. Open in Browser
Navigate to: http://localhost:8000

## Production Build
When ready for production:
```powershell
npm run build
```

This will create optimized assets in the `public/build` directory.

## Project Structure
- **app/Http/Controllers/** - Laravel controllers
- **resources/js/pages/** - Vue page components
- **resources/js/layouts/** - Layout components
- **resources/js/app.js** - Main Vue entry point
- **routes/web.php** - Application routes
- **public/** - Served static assets

## Available Routes
- GET `/` - Home page
- GET `/services` - Services page
- GET `/about` - About Us page
- GET `/contact` - Contact Us page
- POST `/contact` - Contact form submission

## Troubleshooting

### Port Already in Use
If port 8000 is already in use:
```powershell
php artisan serve --port=8001
```

### npm Issues
Clear npm cache:
```powershell
npm cache clean --force
npm install
```

### Composer Issues
Update Composer:
```powershell
composer update
```

## Documentation Links
- [Laravel 12 Docs](https://laravel.com/docs/12.x)
- [Vue 3 Docs](https://vuejs.org)
- [Inertia.js Docs](https://inertiajs.com)
- [Tailwind CSS Docs](https://tailwindcss.com)
- [Vite Docs](https://vitejs.dev)

## Support
For issues or questions, refer to the README.md in the project root.

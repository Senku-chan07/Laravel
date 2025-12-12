# 🚀 Quick Reference & Commands

## ⚡ Essential Commands

### Initial Setup
```powershell
# Navigate to project
cd "C:\Users\CLienT\Documents\LaravelVueWebsite"

# Install all dependencies
composer install
npm install

# Generate application key
php artisan key:generate
```

### Development
```powershell
# Terminal 1: Start frontend development server
npm run dev

# Terminal 2: Start backend development server
php artisan serve
```

### Production Build
```powershell
# Build assets for production
npm run build

# Set production environment
# Edit .env: APP_ENV=production
# Edit .env: APP_DEBUG=false
```

## 🌍 Application URLs

| Component | URL |
|-----------|-----|
| Homepage | http://localhost:8000 |
| Services | http://localhost:8000/services |
| About | http://localhost:8000/about |
| Contact | http://localhost:8000/contact |
| Vite Dev Server | http://localhost:5173 (auto-proxy) |

## 📁 File Locations - Quick Reference

| What | Location |
|-----|----------|
| Page Routes | `routes/web.php` |
| Main Controller | `app/Http/Controllers/PageController.php` |
| Home Page | `resources/js/pages/Home.vue` |
| Services Page | `resources/js/pages/Services.vue` |
| About Page | `resources/js/pages/About.vue` |
| Contact Page | `resources/js/pages/Contact.vue` |
| Layout | `resources/js/layouts/Layout.vue` |
| CSS Styles | `resources/css/app.css` |
| Vue Entry Point | `resources/js/app.js` |
| Base Template | `resources/views/app.blade.php` |
| Environment Config | `.env` |
| Vite Config | `vite.config.js` |
| Tailwind Config | `tailwind.config.js` |

## 🎨 Customization Shortcuts

### Change Site Title
1. `resources/js/layouts/Layout.vue` - Line with "TechFlow"
2. `app/Http/Controllers/PageController.php` - Controller methods
3. `.env` - `APP_NAME=TechFlow`

### Change Primary Color
Search all `.vue` files for:
- `indigo-600` (primary blue)
- `indigo-700` (darker variant)
- `purple-600` (secondary)

Replace with your color (e.g., `blue-600`, `emerald-600`)

### Add New Page
1. Create `resources/js/pages/YourPage.vue`
2. Add method in `PageController.php`:
   ```php
   public function yourPage(): Response {
       return Inertia::render('YourPage', [/* data */]);
   }
   ```
3. Add route in `routes/web.php`:
   ```php
   Route::get('/your-page', [PageController::class, 'yourPage']);
   ```

### Update Contact Info
1. `resources/js/layouts/Layout.vue` - Footer section
2. `resources/js/pages/Contact.vue` - Contact cards

## 🔧 Troubleshooting Quick Fixes

| Problem | Solution |
|---------|----------|
| Port 8000 in use | `php artisan serve --port=8001` |
| npm modules error | `npm cache clean --force && npm install` |
| Composer error | `composer update && composer dump-autoload` |
| Assets not loading | `npm run build` |
| Hot reload not working | Stop/restart `npm run dev` |

## 📚 Project Structure - One Page

```
LaravelVueWebsite/
├── app/Http/Controllers/PageController.php (Main logic)
├── routes/web.php (5 routes)
├── resources/
│   ├── js/pages/ (Home.vue, Services.vue, About.vue, Contact.vue)
│   ├── js/layouts/Layout.vue (Navigation & footer)
│   └── css/app.css (Tailwind styles)
├── resources/views/app.blade.php (Entry template)
├── package.json (npm packages)
├── composer.json (PHP packages)
└── .env (Configuration)
```

## ✨ Features Summary

- ✅ 4 Beautiful Pages (Home, Services, About, Contact)
- ✅ Responsive Design (Mobile, Tablet, Desktop)
- ✅ Modern Tech Stack (Laravel 12, Vue 3, Vite)
- ✅ Professional Styling (Tailwind CSS)
- ✅ Contact Form (With validation)
- ✅ Navigation Menu (With active states)
- ✅ Professional Footer (With links & info)

## 🎯 Pages at a Glance

### Home (/)
- Hero section
- Features (3 items)
- Statistics (4 items)
- Call-to-action

### Services (/services)
- Service cards (4 services)
- Why choose us (6 benefits)
- Free consultation CTA

### About (/about)
- Company info
- Mission & Vision
- Core values (4)
- Team members (3)

### Contact (/contact)
- Contact info cards
- Contact form
- Guarantees section

## 🚀 Deployment Steps

1. **Prepare Code**
   - Update `.env` to production values
   - Run `npm run build`
   - Test locally

2. **Deploy to Server**
   - Upload files to web server
   - Setup PHP environment
   - Configure web server to serve `public/index.php`

3. **Post-Deployment**
   - Verify routes work
   - Check form handling
   - Monitor logs

## 📞 Support Links

- Laravel 12: https://laravel.com/docs/12.x
- Vue 3: https://vuejs.org
- Inertia: https://inertiajs.com
- Tailwind: https://tailwindcss.com
- Vite: https://vitejs.dev

## 🎓 Learning Path

1. **Start** → Run `npm run dev` & `php artisan serve`
2. **Explore** → Visit http://localhost:8000
3. **Edit** → Modify `.vue` files to see changes
4. **Customize** → Update colors, text, content
5. **Add** → Create new pages following patterns
6. **Deploy** → Push to production

## 💾 Important Files to Back Up

- `.env` (Configuration)
- `routes/web.php` (Routes)
- `app/Http/Controllers/PageController.php` (Logic)
- `resources/js/pages/` (Page components)
- `resources/js/layouts/Layout.vue` (Layout)

## 🔐 Security Notes

- Always set `APP_DEBUG=false` in production
- Validate all form inputs server-side
- Keep dependencies updated
- Use HTTPS in production
- Store sensitive data in `.env`

## ⚙️ Environment Variables

### Development
```
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

### Production
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

## 📊 Performance Tips

- Build assets: `npm run build`
- Use Vite's cache busting
- Optimize images before upload
- Lazy load components if needed
- Monitor Laravel Telescope in production

## 🎉 You're All Set!

Everything is ready to go. Start developing! 🚀

**Quick Start:**
```powershell
cd "C:\Users\CLienT\Documents\LaravelVueWebsite"
composer install
npm install
npm run dev        # Terminal 1
php artisan serve  # Terminal 2
# Visit http://localhost:8000
```

---

**Project Location**: `C:\Users\CLienT\Documents\LaravelVueWebsite`
**Status**: ✅ Complete and Ready to Use

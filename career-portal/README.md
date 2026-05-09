# CareerGuide.pk — Laravel 9 | Full Career Guidance Portal

## ⚡ Quick Setup (4 Commands)

```bash
composer install
cp .env.example .env && php artisan key:generate
# Edit .env: set DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan migrate && php artisan db:seed
php artisan serve
```

Visit: http://localhost:8000

## 🔑 Login Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@careerguide.pk | password |
| Counselor | sara@careerguide.pk | password |
| Counselor | usman@careerguide.pk | password |

## ✅ Admin Panel Features
- `/admin` — Dashboard with stats
- `/admin/counselors` — Add / Edit / Delete counselors
- `/admin/careers` — Add / Edit / Delete career fields
- `/admin/bookings` — View all bookings & update status
- `/admin/blogs` — Create / Edit / Delete blog posts

## ✅ Student Features  
- Career Quiz (10 questions AI matching)
- Explore 50+ careers with roadmaps
- Compare careers side by side
- Book counseling sessions
- Dashboard with saved careers & bookings

## 🎨 Theme
- Premium light theme with 3D animations
- Font Awesome 6 icons
- Alpine.js for interactivity
- Scroll-based fade animations
- Mobile responsive

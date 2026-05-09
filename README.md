# 🎓 CareerGuide.pk — Career Counseling Portal

A full-stack career guidance web application built with **Laravel 9** that connects Pakistani students with professional career counselors. Students can explore careers, take quizzes, book counseling sessions, and track their progress — all in one place.

---

## ✨ Features

### 👨‍🎓 Student Panel
- **OTP-based Registration** — Email verification via OTP during signup
- **Career Explorer** — Browse and compare career fields with roadmaps
- **Career Quiz** — AI-powered quiz to recommend suitable careers
- **Counselor Booking** — Book 1-on-1 sessions with counselors
- **Dashboard** — Track bookings, saved careers, and quiz results
- **Profile Management** — Update personal info and password

### 👨‍💼 Admin Panel
- **Dashboard** — Live stats, charts (monthly bookings, students, status breakdown)
- **Manage Counselors** — Add, edit, delete counselor profiles
- **Manage Bookings** — View all bookings, update statuses
- **Manage Careers** — Add/edit career fields and roadmaps
- **Manage Blogs** — Create and publish blog posts
- **Manage Users** — View all registered students

### 📧 Email Notifications
- OTP verification email on registration
- Booking confirmation email with session details

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8, Laravel 9 |
| Frontend | Blade Templates, Vanilla JS, Chart.js |
| Database | MySQL |
| Auth | Laravel Auth + Session |
| Email | Laravel Mail (SMTP) |
| Payment | Stripe PHP SDK |
| Styling | Custom CSS (dark theme) |

---

## 🚀 Installation

### Prerequisites
- PHP >= 8.0
- Composer
- MySQL
- Node.js & NPM (optional, for assets)

### Steps

```bash
# 1. Clone the repository
git clone  https://github.com/Malaika46/career_portal.git
cd career-portal

# 2. Install PHP dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Configure your .env file
# Set DB, MAIL, and STRIPE values (see below)

# 6. Run migrations and seeders
php artisan migrate --seed

# 7. Start the development server
php artisan serve
```

---

## ⚙️ Environment Setup (`.env`)

```env
APP_NAME="CareerGuide.pk"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=career_portal
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=careerguide.pkofficial@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="careerguide.pkofficial@gmail.com"
MAIL_FROM_NAME="Career Guide"

STRIPE_KEY=your_stripe_publishable_key
STRIPE_SECRET=your_stripe_secret_key
```

> 💡 For local testing, set `MAIL_MAILER=log` — OTP and emails will appear in `storage/logs/laravel.log`

---

## 🔑 Default Admin Credentials

```
Email:    admin-email
Password: Admin-password
```

> Login at: `/admin/login`

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/AdminController.php     # All admin features
│   │   ├── AuthController.php            # Login, Register, OTP, Profile
│   │   ├── BookingController.php         # Counselor booking flow
│   │   ├── CareerController.php          # Career pages & roadmaps
│   │   ├── DashboardController.php       # Student dashboard
│   │   ├── QuizController.php            # Career quiz
│   │   └── BlogController.php            # Blog pages
│   └── Middleware/
│       └── AdminMiddleware.php
├── Models/
│   ├── User.php
│   ├── Counselor.php
│   ├── Booking.php
│   ├── Career.php
│   ├── BlogPost.php
│   ├── QuizResult.php
│   └── SavedCareer.php
└── Mail/
    └── BookingConfirmed.php

resources/views/
├── admin/          # Admin panel views
├── student/        # Student dashboard views
├── emails/         # Email templates
├── layouts/        # app.blade.php, admin.blade.php
└── auth/           # Login, Register pages
```

---


---

## 🤝 Contributing

Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.

---

## 📄 License

This project is open-sourced under the [MIT License](LICENSE).

---

<p align="center">Built with ❤️ for Pakistani students — <strong>CareerGuide.pk</strong></p>

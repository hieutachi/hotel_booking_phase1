# 🏨 Hotel Booking System - Laravel Full Stack

Hệ thống đặt phòng khách sạn hoàn chỉnh với Laravel Backend + MySQL Database + Frontend.

## 📋 Tính Năng

### Backend (Laravel)
- ✅ Authentication (Login/Register)
- ✅ Hotel Management (CRUD)
- ✅ Room Management
- ✅ Booking System
- ✅ Search & Filter API
- ✅ User Dashboard
- ✅ Admin Dashboard

### Frontend (Blade Templates)
- ✅ Responsive Design (Tailwind CSS)
- ✅ Homepage với search
- ✅ Search Results với filters
- ✅ Hotel Detail Page
- ✅ Booking Flow
- ✅ User Profile
- ✅ Admin Panel

### Database (MySQL)
- ✅ Users (Authentication)
- ✅ Hotels
- ✅ Rooms
- ✅ Bookings
- ✅ Reviews
- ✅ Amenities

## 🚀 Hướng Dẫn Setup

### Yêu Cầu

- PHP >= 8.1
- Composer
- MySQL >= 8.0
- Node.js & NPM (cho frontend assets)

### Bước 1: Clone/Copy Project

```bash
cd hotel-booking-laravel
```

### Bước 2: Cài Đặt Dependencies

```bash
# Cài đặt PHP packages
composer install

# Cài đặt NPM packages
npm install
```

### Bước 3: Cấu Hình Environment

```bash
# Copy file .env.example thành .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

**Cấu hình database trong `.env`:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_booking
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Bước 4: Tạo Database

```sql
CREATE DATABASE hotel_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Bước 5: Chạy Migrations

```bash
# Chạy migrations
php artisan migrate

# Chạy seeders (sample data)
php artisan db:seed
```

### Bước 6: Build Frontend Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### Bước 7: Chạy Server

```bash
# Start Laravel server
php artisan serve

# Mở trình duyệt: http://localhost:8000
```

## 👤 Default Accounts

**Admin:**
- Email: admin@hotelhub.com
- Password: password

**User:**
- Email: user@hotelhub.com
- Password: password

## 📁 Cấu Trúc Project

```
hotel-booking-laravel/
├── app/
│   ├── Http/Controllers/    # Controllers
│   ├── Models/              # Eloquent Models
│   ├── Services/            # Business Logic
│   └── ...
├── database/
│   ├── migrations/          # Database migrations
│   ├── seeders/             # Database seeders
│   └── factories/           # Model factories
├── resources/
│   ├── views/               # Blade templates
│   └── js/                  # Frontend JavaScript
├── routes/
│   ├── web.php              # Web routes
│   └── api.php              # API routes
└── ...
```

## 🔧 Công Nghệ Sử Dụng

- **Backend:** Laravel 10
- **Database:** MySQL 8.0
- **Frontend:** Blade Templates + Tailwind CSS
- **Authentication:** Laravel Breeze
- **API:** Laravel API Resources

## 📚 Tài Liệu

- Xem `CURSOR-PROMPTS.md` để biết cách generate với Cursor AI
- Xem `SETUP-GUIDE.md` để biết hướng dẫn setup chi tiết

## 🐛 Troubleshooting

**Lỗi: Database connection failed**
- Kiểm tra .env file
- Đảm bảo MySQL đang chạy
- Verify database credentials

**Lỗi: npm install failed**
- Kiểm tra Node.js version (>= 16)
- Xóa node_modules và chạy lại

**Lỗi: Permission denied**
- Chạy: `chmod -R 775 storage bootstrap/cache`
- Chạy: `php artisan storage:link`

## 📄 License

MIT License

---

**Chúc bạn thành công! 🚀**




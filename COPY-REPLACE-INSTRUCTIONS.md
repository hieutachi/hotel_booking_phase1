# 📋 HƯỚNG DẪN COPY/REPLACE PROJECT

## ⚠️ QUAN TRỌNG

**KHÔNG COPY** các folder sau (sẽ được tạo lại sau):
- `vendor/` - PHP dependencies (sẽ cài lại bằng `composer install`)
- `node_modules/` - NPM dependencies (sẽ cài lại bằng `npm install`)
- `.env` - File cấu hình (sẽ copy từ `.env.example`)

---

## ✅ FILES & FOLDERS CẦN COPY

### 1. Cấu Trúc App (Backend)

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── AdminDashboardController.php
│   │   │   ├── AdminHotelController.php
│   │   │   └── AdminBookingController.php
│   │   ├── Auth/
│   │   │   ├── AuthenticatedSessionController.php
│   │   │   └── RegisteredUserController.php
│   │   ├── BookingController.php
│   │   ├── HotelController.php
│   │   └── ProfileController.php
│   └── Middleware/
│       └── AdminMiddleware.php
├── Models/
│   ├── User.php
│   ├── Hotel.php
│   ├── Room.php
│   ├── Booking.php
│   ├── Review.php
│   └── Amenity.php
└── Providers/
    └── AppServiceProvider.php
```

### 2. Database

```
database/
├── migrations/
│   ├── 2024_01_01_000001_create_hotels_table.php
│   ├── 2024_01_01_000002_create_rooms_table.php
│   ├── 2024_01_01_000003_create_bookings_table.php
│   ├── 2024_01_01_000004_create_reviews_table.php
│   ├── 2024_01_01_000005_create_amenities_table.php
│   └── 2024_01_01_000006_add_is_admin_to_users_table.php
└── seeders/
    └── DatabaseSeeder.php
```

### 3. Routes

```
routes/
├── web.php
├── api.php
├── auth.php
└── admin.php
```

### 4. Views (Frontend)

```
resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── admin/
    │   ├── layouts/
    │   │   └── app.blade.php
    │   ├── dashboard.blade.php
    │   ├── hotels/
    │   │   ├── index.blade.php
    │   │   ├── create.blade.php
    │   │   ├── edit.blade.php
    │   │   └── show.blade.php
    │   └── bookings/
    │       ├── index.blade.php
    │       └── show.blade.php
    ├── auth/
    │   ├── login.blade.php
    │   └── register.blade.php
    ├── hotels/
    │   ├── index.blade.php
    │   ├── search.blade.php
    │   └── detail.blade.php
    ├── bookings/
    │   ├── index.blade.php
    │   └── show.blade.php
    └── profile/
        └── edit.blade.php
```

### 5. Config Files

```
composer.json
package.json
env.example          (sẽ copy thành .env)
.gitignore
```

### 6. Documentation (Tùy chọn)

```
README.md
SETUP-GUIDE.md
TESTING-GUIDE.md
DATABASE-TEST-SCRIPTS.sql
COPY-REPLACE-INSTRUCTIONS.md  (file này)
START-HERE.md
... (các file docs khác)
```

---

## 🚀 CÁCH COPY/REPLACE

### Bước 1: Chuẩn Bị Project Laravel Mới

```bash
# Tạo Laravel project mới (nếu chưa có)
composer create-project laravel/laravel hotel-booking-laravel
cd hotel-booking-laravel
```

### Bước 2: Copy Files

**Copy các folder và files từ project này vào:**

1. **Copy App folder:**
   ```bash
   # Copy toàn bộ app/ folder
   cp -r source-project/app/* destination-project/app/
   ```

2. **Copy Database:**
   ```bash
   # Copy migrations
   cp -r source-project/database/migrations/* destination-project/database/migrations/
   
   # Copy seeders
   cp -r source-project/database/seeders/* destination-project/database/seeders/
   ```

3. **Copy Routes:**
   ```bash
   cp source-project/routes/*.php destination-project/routes/
   ```

4. **Copy Views:**
   ```bash
   # Xóa views mặc định nếu cần
   rm -rf destination-project/resources/views/welcome.blade.php
   
   # Copy views
   cp -r source-project/resources/views/* destination-project/resources/views/
   ```

5. **Copy Config Files:**
   ```bash
   cp source-project/composer.json destination-project/
   cp source-project/package.json destination-project/
   cp source-project/env.example destination-project/.env.example
   cp source-project/.gitignore destination-project/
   ```

### Bước 3: Cài Đặt Dependencies

```bash
cd destination-project

# Cài đặt PHP packages
composer install

# Cài đặt NPM packages
npm install
```

### Bước 4: Cấu Hình

```bash
# Copy .env.example thành .env
cp .env.example .env

# Generate app key
php artisan key:generate

# Cấu hình database trong .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=hotel_booking
# DB_USERNAME=root
# DB_PASSWORD=your_password
```

### Bước 5: Chạy Migrations

```bash
# Tạo database
mysql -u root -p
CREATE DATABASE hotel_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# Run migrations
php artisan migrate

# Seed data
php artisan db:seed
```

### Bước 6: Test

```bash
# Start server
php artisan serve

# Mở: http://localhost:8000
```

---

## 📝 CHECKLIST SAU KHI COPY

Sau khi copy, kiểm tra:

### Backend
- [ ] `app/Http/Controllers/` - Tất cả controllers
- [ ] `app/Models/` - Tất cả models
- [ ] `app/Http/Middleware/` - Middleware
- [ ] `routes/` - Tất cả route files

### Database
- [ ] `database/migrations/` - Tất cả migrations
- [ ] `database/seeders/` - DatabaseSeeder.php

### Frontend
- [ ] `resources/views/` - Tất cả Blade views
- [ ] `resources/views/layouts/` - Layout files
- [ ] `resources/views/admin/` - Admin views

### Config
- [ ] `composer.json` - PHP dependencies
- [ ] `package.json` - NPM dependencies
- [ ] `.env.example` - Environment template
- [ ] `.gitignore` - Git ignore rules

### Dependencies
- [ ] `composer install` - Chạy thành công
- [ ] `npm install` - Chạy thành công

### Database
- [ ] `php artisan migrate` - Chạy thành công
- [ ] `php artisan db:seed` - Chạy thành công

### Server
- [ ] `php artisan serve` - Server chạy
- [ ] Homepage load được
- [ ] Login hoạt động
- [ ] Admin panel accessible

---

## ⚠️ LƯU Ý

### 1. Thứ Tự Migrations

Đảm bảo migrations chạy theo thứ tự đúng:
1. `create_users_table.php` (Laravel default)
2. `create_hotels_table.php`
3. `create_rooms_table.php`
4. `create_bookings_table.php`
5. `create_reviews_table.php`
6. `create_amenities_table.php`
7. `add_is_admin_to_users_table.php` (sau users table)

### 2. Routes Conflicts

Nếu project Laravel mới có routes mặc định, có thể cần:
- Xóa hoặc comment routes mặc định trong `routes/web.php`
- Đảm bảo `routes/auth.php` và `routes/admin.php` được require

### 3. Middleware Registration

Nếu gặp lỗi "Admin middleware not found":
- Kiểm tra `AppServiceProvider.php` đã có
- Hoặc middleware đã được check trong controller constructor

### 4. Environment Variables

Đảm bảo `.env` được cấu hình đúng:
- `APP_KEY` (chạy `php artisan key:generate`)
- `DB_*` settings
- `APP_URL`

---

## 🔧 TROUBLESHOOTING

### Lỗi: "Class not found"
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

### Lỗi: "Route not found"
```bash
php artisan route:clear
php artisan route:list  # Kiểm tra routes
```

### Lỗi: "View not found"
- Kiểm tra `resources/views/` có đầy đủ files
- Clear cache: `php artisan view:clear`

### Lỗi: "Migration failed"
- Kiểm tra database connection trong `.env`
- Kiểm tra migration files có đầy đủ
- Chạy: `php artisan migrate:fresh --seed`

---

## ✅ KẾT QUẢ

Sau khi hoàn thành, bạn sẽ có:
- ✅ Backend hoàn chỉnh
- ✅ Frontend hoàn chỉnh
- ✅ Admin Panel hoàn chỉnh
- ✅ Database với sample data
- ✅ Ready to run!

---

**Chúc bạn thành công! 🚀**


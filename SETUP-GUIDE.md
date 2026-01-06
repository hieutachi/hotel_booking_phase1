# 📚 HƯỚNG DẪN SETUP ĐẦY ĐỦ - Hotel Booking System Laravel

## Yêu Cầu Hệ Thống

### Bắt Buộc
- **PHP**: >= 8.1
- **Composer**: Latest version
- **MySQL**: >= 8.0 hoặc MariaDB >= 10.3
- **Node.js**: >= 16.0
- **NPM**: >= 7.0

### Khuyến Nghị
- **Laravel**: 10.x
- **Web Server**: Apache hoặc Nginx
- **PHP Extensions**: 
  - OpenSSL
  - PDO
  - Mbstring
  - Tokenizer
  - XML
  - Ctype
  - JSON
  - BCMath
  - Fileinfo

## Bước 1: Cài Đặt Laravel (Nếu Chưa Có)

### Option 1: Sử Dụng Laravel Installer

```bash
# Cài đặt Laravel installer global
composer global require laravel/installer

# Tạo project mới
laravel new hotel-booking-laravel
cd hotel-booking-laravel
```

### Option 2: Sử Dụng Composer

```bash
# Tạo project mới
composer create-project laravel/laravel hotel-booking-laravel
cd hotel-booking-laravel
```

### Option 3: Copy Project Hiện Tại

Nếu bạn đã có project này:
```bash
cd hotel-booking-laravel
```

## Bước 2: Cài Đặt Dependencies

```bash
# Cài đặt PHP packages
composer install

# Cài đặt NPM packages
npm install
```

## Bước 3: Cấu Hình Environment

### Tạo File .env

**Lưu ý:** Nếu file `.env.example` không tồn tại, xem `CREATE-ENV-FILE.md` để tạo file.

```bash
# Copy file .env.example
cp .env.example .env

# Hoặc trên Windows:
Copy-Item .env.example .env

# Hoặc tạo file .env mới với nội dung:
```

**File .env:**
```env
APP_NAME="Hotel Booking System"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_booking
DB_USERNAME=root
DB_PASSWORD=your_mysql_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@hotelhub.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Generate Application Key

```bash
php artisan key:generate
```

## Bước 4: Cấu Hình Database

### Tạo Database MySQL

```sql
-- Đăng nhập MySQL
mysql -u root -p

-- Tạo database
CREATE DATABASE hotel_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Tạo user (optional)
CREATE USER 'hoteluser'@'localhost' IDENTIFIED BY 'password';
GRANT ALL PRIVILEGES ON hotel_booking.* TO 'hoteluser'@'localhost';
FLUSH PRIVILEGES;

-- Exit
EXIT;
```

### Cập Nhật .env

Đảm bảo thông tin database trong `.env` đúng:
```env
DB_DATABASE=hotel_booking
DB_USERNAME=root  # hoặc hoteluser
DB_PASSWORD=your_password
```

### Test Database Connection

```bash
php artisan tinker
>>> DB::connection()->getPdo();
# Nếu không có lỗi, connection thành công
```

## Bước 5: Chạy Migrations

```bash
# Chạy migrations để tạo tables
php artisan migrate

# Kiểm tra tables đã tạo
php artisan db:show
```

**Tables sẽ được tạo:**
- users
- hotels
- rooms
- bookings
- reviews
- amenities
- hotel_amenities

## Bước 6: Chạy Seeders

```bash
# Chạy seeder để tạo sample data
php artisan db:seed

# Hoặc chạy với class cụ thể
php artisan db:seed --class=DatabaseSeeder
```

**Sample data sẽ được tạo:**
- 2 users (admin và user)
- 6 hotels
- 24 rooms (4 room types × 6 hotels)
- Amenities
- Reviews
- Sample bookings

## Bước 7: Cài Đặt Authentication (Laravel Breeze - Optional)

Nếu chưa có authentication:

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run dev
php artisan migrate
```

**Hoặc chỉ cần tạo User model migration:**
```bash
php artisan make:migration create_users_table
# (File migration đã được Laravel tạo sẵn)
```

## Bước 8: Build Frontend Assets

```bash
# Development mode (watch for changes)
npm run dev

# Hoặc production build
npm run build
```

**Nếu dùng Tailwind CDN (như trong views):**
- Không cần build, chỉ cần chạy server

## Bước 9: Chạy Development Server

```bash
# Start Laravel development server
php artisan serve

# Server sẽ chạy tại: http://localhost:8000
```

### Hoặc Sử Dụng Laravel Sail (Docker)

```bash
# Cài đặt Sail
composer require laravel/sail --dev
php artisan sail:install

# Start containers
./vendor/bin/sail up

# Chạy migrations
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed
```

## Bước 10: Kiểm Tra

### Test Routes

```bash
# List all routes
php artisan route:list
```

### Test Application

1. Mở browser: `http://localhost:8000`
2. Đăng ký tài khoản mới hoặc đăng nhập với:
   - Email: `admin@hotelhub.com`
   - Password: `password`
3. Test các tính năng:
   - Trang chủ
   - Tìm kiếm khách sạn
   - Xem chi tiết khách sạn
   - Đặt phòng
   - Xem đặt phòng của tôi

## Bước 11: Cấu Hình Storage (Nếu Cần Upload Files)

```bash
# Tạo symbolic link
php artisan storage:link

# Đảm bảo permissions
chmod -R 775 storage bootstrap/cache
```

## Troubleshooting

### Lỗi: SQLSTATE[HY000] [2002] Connection refused

**Nguyên nhân:** MySQL không chạy hoặc sai host/port

**Giải pháp:**
```bash
# Kiểm tra MySQL đang chạy
sudo service mysql status  # Linux
# hoặc
brew services list  # macOS

# Start MySQL nếu chưa chạy
sudo service mysql start
```

### Lỗi: SQLSTATE[42000] Access denied

**Nguyên nhân:** Sai username/password

**Giải pháp:**
- Kiểm tra `.env` file
- Verify MySQL credentials
- Test connection: `mysql -u root -p`

### Lỗi: Class 'App\Models\Hotel' not found

**Nguyên nhân:** Autoload chưa update

**Giải pháp:**
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

### Lỗi: npm install failed

**Nguyên nhân:** Node.js version không đúng

**Giải pháp:**
```bash
# Kiểm tra Node version
node --version  # Cần >= 16

# Update Node.js nếu cần
# Hoặc dùng nvm
nvm install 16
nvm use 16
```

### Lỗi: Permission denied (storage, cache)

**Giải pháp:**
```bash
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache  # Linux
```

## Cấu Hình Production

### 1. Update .env

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

### 2. Optimize

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### 3. Build Assets

```bash
npm run build
```

## Next Steps

1. ✅ Setup hoàn tất
2. 📖 Xem `CURSOR-PROMPTS.md` để generate code với Cursor AI
3. 🎨 Customize frontend design
4. 🔒 Implement payment gateway
5. 📧 Setup email notifications
6. 📊 Add analytics
7. 🚀 Deploy to production

---

**Chúc bạn setup thành công! 🚀**


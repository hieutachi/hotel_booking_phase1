# 🔧 Hướng Dẫn Tạo File .env

## Vấn Đề

File `.env.example` có thể không tồn tại sau khi clone/copy project.

## Giải Pháp

### Cách 1: Copy từ file env.example (Nếu có)

```bash
# Windows (PowerShell)
cd hotel-booking-laravel
Copy-Item env.example .env.example
Copy-Item env.example .env

# Windows (CMD)
cd hotel-booking-laravel
copy env.example .env.example
copy env.example .env

# Linux/Mac
cd hotel-booking-laravel
cp env.example .env.example
cp env.example .env
```

### Cách 2: Tạo File .env Thủ Công

Tạo file `.env` trong folder `hotel-booking-laravel` với nội dung sau:

```env
APP_NAME="Hotel Booking System"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_booking
DB_USERNAME=root
DB_PASSWORD=your_mysql_password_here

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
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

**Lưu ý:** Thay `your_mysql_password_here` bằng mật khẩu MySQL thực tế của bạn.

### Cách 3: Dùng Laravel Artisan (Nếu Laravel đã cài đặt)

```bash
cd hotel-booking-laravel
php artisan install
# Hoặc nếu đã có Laravel
php artisan key:generate
```

## Sau Khi Tạo File .env

1. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

2. **Cập nhật Database Config:**
   - Mở file `.env`
   - Thay đổi:
     - `DB_DATABASE=hotel_booking`
     - `DB_USERNAME=root` (hoặc username của bạn)
     - `DB_PASSWORD=your_password` (mật khẩu MySQL)

3. **Test Connection:**
   ```bash
   php artisan tinker
   >>> DB::connection()->getPdo();
   # Nếu không có lỗi = thành công!
   ```

## Kiểm Tra File Đã Tạo

```bash
# Windows
dir .env

# Linux/Mac
ls -la .env
```

---

**Sau khi tạo .env, tiếp tục với bước 3: Generate Application Key**




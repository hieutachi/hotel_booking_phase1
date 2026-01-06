# 🔧 KHẮC PHỤC LỖI: File .env.example Không Tồn Tại

## Vấn Đề

Khi chạy lệnh:
```bash
cp .env.example .env
```

Gặp lỗi:
```
cp: cannot stat '.env.example': No such file or directory
```

## Giải Pháp

### ✅ Giải Pháp 1: Tạo File .env Trực Tiếp (Khuyến Nghị)

Tạo file `.env` trong folder `hotel-booking-laravel` với nội dung sau:

**Windows (Notepad, VS Code, hoặc bất kỳ editor nào):**
1. Mở folder `hotel-booking-laravel`
2. Tạo file mới tên `.env` (không có extension)
3. Copy nội dung dưới đây vào:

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
DB_PASSWORD=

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

**Quan trọng:** 
- Thay `DB_PASSWORD=` bằng mật khẩu MySQL của bạn
- Ví dụ: `DB_PASSWORD=yourpassword123`

### ✅ Giải Pháp 2: Dùng Command Line

**Windows PowerShell:**
```powershell
cd hotel-booking-laravel

# Tạo file .env từ nội dung
@"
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
DB_PASSWORD=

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
MAIL_FROM_NAME="`${APP_NAME}"
"@ | Out-File -FilePath .env -Encoding utf8
```

**Linux/Mac:**
```bash
cd hotel-booking-laravel

cat > .env << 'EOF'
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
DB_PASSWORD=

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
EOF
```

### ✅ Giải Pháp 3: Copy từ File env.example

Nếu bạn thấy file `env.example` trong folder:

**Windows:**
```powershell
Copy-Item env.example .env
```

**Linux/Mac:**
```bash
cp env.example .env
```

## Sau Khi Tạo File .env

1. **Cập nhật Database Password:**
   - Mở file `.env`
   - Tìm dòng `DB_PASSWORD=`
   - Thay bằng mật khẩu MySQL của bạn
   - Ví dụ: `DB_PASSWORD=mypassword123`

2. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

3. **Kiểm tra file đã tạo:**
   ```bash
   # Windows
   dir .env
   
   # Linux/Mac
   ls -la .env
   ```

## Tiếp Theo

Sau khi tạo `.env`, tiếp tục với:
- Bước 3: Generate Application Key (`php artisan key:generate`)
- Bước 4: Cấu hình Database
- Bước 5: Chạy Migrations

---

**Lưu ý:** File `.env` chứa thông tin nhạy cảm, KHÔNG commit vào Git!




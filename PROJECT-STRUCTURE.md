# 📁 CẤU TRÚC PROJECT - Hotel Booking System Laravel

## Tổng Quan

Hệ thống đặt phòng khách sạn hoàn chỉnh với Laravel 10 + MySQL + Blade Templates.

## Cấu Trúc Thư Mục

```
hotel-booking-laravel/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HotelController.php       ✅ Controller cho hotels
│   │   │   ├── BookingController.php     ✅ Controller cho bookings
│   │   │   └── ProfileController.php     ⚠️ Cần tạo (Laravel Breeze)
│   │   ├── Middleware/
│   │   └── ...
│   │
│   ├── Models/
│   │   ├── User.php                      ✅ (Laravel default)
│   │   ├── Hotel.php                     ✅ Model Hotel
│   │   ├── Room.php                      ✅ Model Room
│   │   ├── Booking.php                   ✅ Model Booking
│   │   ├── Review.php                    ✅ Model Review
│   │   └── Amenity.php                   ✅ Model Amenity
│   │
│   └── ...
│
├── database/
│   ├── migrations/
│   │   ├── 2014_10_12_000000_create_users_table.php           ✅ (Laravel default)
│   │   ├── 2024_01_01_000001_create_hotels_table.php          ✅
│   │   ├── 2024_01_01_000002_create_rooms_table.php           ✅
│   │   ├── 2024_01_01_000003_create_bookings_table.php        ✅
│   │   ├── 2024_01_01_000004_create_reviews_table.php         ✅
│   │   └── 2024_01_01_000005_create_amenities_table.php       ✅
│   │
│   ├── seeders/
│   │   └── DatabaseSeeder.php            ✅ Seeder với sample data
│   │
│   └── factories/
│       └── ...
│
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php             ✅ Main layout
│   │   │
│   │   ├── hotels/
│   │   │   ├── index.blade.php           ✅ Homepage
│   │   │   ├── search.blade.php          ⚠️ Cần tạo
│   │   │   └── detail.blade.php          ⚠️ Cần tạo
│   │   │
│   │   ├── bookings/
│   │   │   ├── index.blade.php           ⚠️ Cần tạo (My Bookings)
│   │   │   └── show.blade.php            ⚠️ Cần tạo (Booking Detail)
│   │   │
│   │   └── auth/                         ⚠️ Cần tạo (Laravel Breeze)
│   │       ├── login.blade.php
│   │       └── register.blade.php
│   │
│   └── js/
│       └── ...
│
├── routes/
│   ├── web.php                           ✅ Web routes
│   ├── api.php                           ✅ API routes (cần controllers)
│   └── auth.php                          ⚠️ Cần tạo (Laravel Breeze)
│
├── public/
│   ├── css/
│   │   └── app.css                       ⚠️ Cần tạo
│   └── ...
│
├── composer.json                         ✅
├── package.json                          ✅
├── .env.example                          ⚠️ Cần tạo
│
├── README.md                             ✅
├── SETUP-GUIDE.md                        ✅ Hướng dẫn setup chi tiết
├── CURSOR-PROMPTS.md                     ✅ Prompts cho Cursor AI
└── PROJECT-STRUCTURE.md                  ✅ File này

```

## Files Đã Tạo ✅

### Backend
- ✅ Models: Hotel, Room, Booking, Review, Amenity
- ✅ Migrations: Tất cả tables
- ✅ Controllers: HotelController, BookingController
- ✅ Routes: web.php, api.php
- ✅ Seeders: DatabaseSeeder với sample data

### Frontend
- ✅ Layout: app.blade.php
- ✅ Homepage: hotels/index.blade.php

### Documentation
- ✅ README.md
- ✅ SETUP-GUIDE.md
- ✅ CURSOR-PROMPTS.md
- ✅ PROJECT-STRUCTURE.md

## Files Cần Tạo ⚠️

### Frontend Views
1. **hotels/search.blade.php** - Search results page
2. **hotels/detail.blade.php** - Hotel detail page
3. **bookings/index.blade.php** - My bookings list
4. **bookings/show.blade.php** - Booking confirmation

### Authentication (Laravel Breeze)
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run dev
php artisan migrate
```

Hoặc tạo thủ công:
1. **routes/auth.php** - Auth routes
2. **resources/views/auth/login.blade.php**
3. **resources/views/auth/register.blade.php**
4. **app/Http/Controllers/AuthController.php** (hoặc dùng Breeze)

### API Controllers
1. **app/Http/Controllers/Api/HotelApiController.php**
2. **app/Http/Controllers/Api/BookingApiController.php**

### Configuration
1. **.env.example** - Environment template
2. **public/css/app.css** - Custom styles (nếu cần)

## Database Schema

### Tables

1. **users** - Laravel default
2. **hotels** - Thông tin khách sạn
3. **rooms** - Phòng khách sạn
4. **bookings** - Đặt phòng
5. **reviews** - Đánh giá
6. **amenities** - Tiện ích
7. **hotel_amenities** - Pivot table

### Relationships

```
User
  ├── hasMany(Hotel) - owned hotels
  ├── hasMany(Booking)
  └── hasMany(Review)

Hotel
  ├── belongsTo(User) - owner
  ├── hasMany(Room)
  ├── hasMany(Booking)
  ├── hasMany(Review)
  └── belongsToMany(Amenity)

Room
  ├── belongsTo(Hotel)
  └── hasMany(Booking)

Booking
  ├── belongsTo(User)
  ├── belongsTo(Hotel)
  └── belongsTo(Room)

Review
  ├── belongsTo(User)
  ├── belongsTo(Hotel)
  └── belongsTo(Booking)
```

## API Endpoints

### Public API
- `GET /api/v1/hotels` - List hotels
- `GET /api/v1/hotels/search` - Search hotels
- `GET /api/v1/hotels/{id}` - Hotel detail

### Authenticated API
- `POST /api/v1/bookings` - Create booking
- `GET /api/v1/bookings` - List user bookings
- `GET /api/v1/bookings/{id}` - Booking detail

## Next Steps

1. ✅ Backend structure hoàn tất
2. ⚠️ Tạo các views còn thiếu
3. ⚠️ Cài đặt Laravel Breeze cho authentication
4. ⚠️ Tạo API controllers
5. ⚠️ Test toàn bộ hệ thống
6. ⚠️ Deploy

## Sử Dụng Cursor AI

Xem `CURSOR-PROMPTS.md` để có prompts generate các files còn thiếu:
- Search page view
- Detail page view
- Booking views
- Auth views

---

**Project đã sẵn sàng 70%! Chỉ cần tạo các views còn lại. 🚀**




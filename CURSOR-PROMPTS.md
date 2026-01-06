# 🚀 PROMPTS CHO CURSOR AI - Laravel Hotel Booking System

File này chứa các prompts để generate toàn bộ hệ thống Hotel Booking với Laravel bằng Cursor AI.

## 📋 Cấu Trúc Prompts

### Phase 1: Database & Models

### Prompt 1.1: Create Hotels Migration

```markdown
Context:
Đang xây dựng Hotel Booking System với Laravel 10 và MySQL.
Cần tạo migration cho bảng hotels.

Task:
Tạo Laravel migration file để tạo bảng hotels với các cột sau:

Requirements:
1. Columns:
   - id (primary key, auto increment)
   - name (string, required)
   - description (text, nullable)
   - address (string, required)
   - city (string, required)
   - province (string, required)
   - country (string, default: 'Vietnam')
   - phone (string, nullable)
   - email (string, nullable)
   - website (string, nullable)
   - latitude (decimal 10,8, nullable)
   - longitude (decimal 11,8, nullable)
   - rating (decimal 3,2, default: 0)
   - review_count (integer, default: 0)
   - main_image (string, nullable)
   - images (json, nullable) - array of image URLs
   - is_active (boolean, default: true)
   - user_id (foreign key to users, nullable, onDelete: set null)
   - timestamps (created_at, updated_at)

2. Indexes:
   - Index on city, province
   - Index on is_active
   - Foreign key constraint on user_id

Output Format:
- Laravel migration file
- Use proper up() and down() methods
- Include timestamps
- Use Schema facade

File name: create_hotels_table.php
```

### Prompt 1.2: Create Hotel Model

```markdown
Context:
Tạo Eloquent Model cho Hotel với relationships và methods.

Task:
Tạo Hotel model với:

Requirements:
1. Fillable fields:
   - name, description, address, city, province, country
   - phone, email, website
   - latitude, longitude
   - rating, review_count
   - main_image, images
   - is_active, user_id

2. Casts:
   - images: array
   - is_active: boolean
   - rating: decimal:2
   - latitude, longitude: decimal:8

3. Relationships:
   - belongsTo(User::class) - owner/admin
   - hasMany(Room::class)
   - hasMany(Booking::class)
   - hasMany(Review::class)
   - belongsToMany(Amenity::class, 'hotel_amenities')

4. Scopes:
   - scopeActive($query) - filter active hotels

5. Methods:
   - updateRating() - calculate and update average rating from reviews

Output Format:
- Eloquent Model file
- Use HasFactory trait
- Proper type hints
- PHPDoc comments

File: app/Models/Hotel.php
```

### Prompt 1.3: Create Rooms Migration & Model

```markdown
Context:
Tạo migration và model cho bảng rooms (phòng khách sạn).

Task:
1. Migration: Tạo bảng rooms với:
   - hotel_id (foreign key)
   - name, description
   - room_type (Single, Double, Suite, Villa)
   - max_guests, size_sqm
   - bed_type
   - price_per_night
   - total_rooms (số lượng phòng loại này)
   - amenities (json array)
   - image
   - is_active

2. Model: Tạo Room model với:
   - Relationships: belongsTo(Hotel), hasMany(Booking)
   - Method: isAvailable($checkIn, $checkOut) - check room availability
   - Scope: scopeActive

File: database/migrations/create_rooms_table.php
File: app/Models/Room.php
```

### Prompt 1.4: Create Bookings Migration & Model

```markdown
Context:
Tạo migration và model cho bảng bookings (đặt phòng).

Task:
1. Migration: Tạo bảng bookings với:
   - booking_reference (unique string: BK-2024-XXXXXX)
   - user_id, hotel_id, room_id (foreign keys)
   - check_in_date, check_out_date
   - number_of_guests, number_of_nights
   - room_price_per_night
   - subtotal, taxes, service_fee, discount, total_amount
   - guest_name, guest_email, guest_phone
   - special_requests
   - status (enum: pending, confirmed, cancelled, completed)
   - cancelled_at, cancellation_reason

2. Model: Tạo Booking model với:
   - Auto-generate booking_reference on create
   - Relationships: belongsTo(User), belongsTo(Hotel), belongsTo(Room)
   - Method: cancel($reason) - cancel booking
   - Scopes: scopeConfirmed, scopePending

File: database/migrations/create_bookings_table.php
File: app/Models/Booking.php
```

---

### Phase 2: Controllers & Routes

### Prompt 2.1: Create HotelController

```markdown
Context:
Tạo controller để xử lý logic hotels: list, search, detail.

Task:
Tạo HotelController với các methods:

Requirements:
1. index() - Display homepage với featured hotels
   - Get 6 active hotels
   - Order by rating desc
   - Return view: hotels.index

2. search(Request $request) - Search hotels với filters
   - Filter by: location (city/province/address)
   - Filter by: price range (from rooms)
   - Filter by: rating
   - Filter by: amenities
   - Sort: price-asc, price-desc, rating-desc
   - Paginate: 12 per page
   - Return view: hotels.search

3. show(Hotel $hotel) - Display hotel detail
   - Load: rooms, amenities, reviews
   - Get available rooms for check-in/check-out dates
   - Return view: hotels.detail

Output Format:
- Laravel Controller
- Use dependency injection
- Proper validation
- Error handling

File: app/Http/Controllers/HotelController.php
```

### Prompt 2.2: Create BookingController

```markdown
Context:
Tạo controller để xử lý bookings: create, show, list, cancel.

Task:
Tạo BookingController với:

Requirements:
1. store(Request $request) - Create new booking
   - Validate: hotel_id, room_id, dates, guests, guest info
   - Check room availability
   - Calculate: nights, subtotal, taxes, total
   - Create booking với status 'confirmed'
   - Return redirect với success message

2. show(Booking $booking) - Show booking details
   - Load relationships: hotel, room, user
   - Return view: bookings.show

3. myBookings() - List user's bookings
   - Get bookings for authenticated user
   - Paginate: 10 per page
   - Return view: bookings.index

4. cancel(Booking $booking) - Cancel booking
   - Check authorization
   - Update status to 'cancelled'
   - Return redirect

Output Format:
- Laravel Controller
- Use Auth facade
- Proper validation rules
- Error handling

File: app/Http/Controllers/BookingController.php
```

### Prompt 2.3: Create Web Routes

```markdown
Context:
Tạo routes cho web application.

Task:
Tạo file routes/web.php với:

Requirements:
1. Public routes:
   - GET / → HotelController@index (home)
   - GET /search → HotelController@search
   - GET /hotels/{hotel} → HotelController@show

2. Auth routes (require authentication):
   - POST /bookings → BookingController@store
   - GET /my-bookings → BookingController@myBookings
   - GET /bookings/{booking} → BookingController@show
   - POST /bookings/{booking}/cancel → BookingController@cancel

3. Include Laravel Breeze auth routes:
   - require __DIR__.'/auth.php';

Output Format:
- Laravel routes file
- Use Route facade
- Name all routes
- Group auth routes with middleware

File: routes/web.php
```

---

### Phase 3: Views (Blade Templates)

### Prompt 3.1: Create Main Layout

```markdown
Context:
Tạo Blade layout chính cho application.

Task:
Tạo resources/views/layouts/app.blade.php với:

Requirements:
1. HTML structure:
   - DOCTYPE, html, head, body
   - Meta tags (charset, viewport)
   - Title: @yield('title')

2. Navigation bar:
   - Logo "HotelHub"
   - Links: Home, Hotels
   - Auth links: Login/Register hoặc User menu (My Bookings, Profile, Logout)

3. Main content:
   - @yield('content')

4. Footer:
   - Copyright info

5. Include Tailwind CSS (CDN):
   - <script src="https://cdn.tailwindcss.com"></script>

6. Custom CSS/JS:
   - @stack('styles')
   - @stack('scripts')

Output Format:
- Blade template
- Use @extends, @yield
- Responsive navigation
- Tailwind CSS classes

File: resources/views/layouts/app.blade.php
```

### Prompt 3.2: Create Homepage View

```markdown
Context:
Tạo homepage view với search bar và featured hotels.

Task:
Tạo resources/views/hotels/index.blade.php với:

Requirements:
1. Hero section:
   - Title: "Tìm Khách Sạn Hoàn Hảo Cho Bạn"
   - Search form với:
     * Location input
     * Check-in date picker
     * Check-out date picker
     * Guests number input
     * Search button

2. Featured Hotels section:
   - Grid layout (3 columns desktop, 1 mobile)
   - Each hotel card:
     * Image
     * Name, location
     * Rating với review count
     * Price (min price from rooms)
     * "Xem chi tiết" button

3. Stats section:
   - 3 cards: Total hotels, Total bookings, Average rating

4. Use Tailwind CSS
5. Responsive design

Output Format:
- Blade template extending layouts.app
- Use @extends, @section
- Loop through $hotels variable
- Laravel Blade syntax

File: resources/views/hotels/index.blade.php
```

---

### Phase 4: Seeders

### Prompt 4.1: Create Database Seeder

```markdown
Context:
Tạo seeder để populate database với sample data.

Task:
Tạo DatabaseSeeder với:

Requirements:
1. Create users:
   - Admin: admin@hotelhub.com / password
   - User: user@hotelhub.com / password

2. Create amenities:
   - WiFi, Pool, Gym, Parking, Restaurant, Spa, etc.
   - Với icons và categories

3. Create hotels (6 hotels):
   - Grand Hotel Hanoi
   - Saigon Riverside
   - Da Nang Beach Resort
   - Halong Bay View
   - Hue Imperial Hotel
   - Nha Trang Ocean Villa
   - Mỗi hotel có: name, description, address, city, rating, images
   - Attach random amenities

4. Create rooms cho mỗi hotel (4 types):
   - Single, Double Deluxe, Double Superior, Suite
   - Với prices, amenities

5. Create reviews (10-20 per hotel):
   - Random ratings 4-5
   - Sample comments

6. Update hotel ratings từ reviews

Output Format:
- Laravel Seeder class
- Use Model factories hoặc create() methods
- Proper relationships
- Faker for random data

File: database/seeders/DatabaseSeeder.php
```

---

## 🎯 Workflow với Cursor

### Bước 1: Setup Project

```bash
# Tạo Laravel project
laravel new hotel-booking-laravel
cd hotel-booking-laravel
```

### Bước 2: Generate với Cursor

**Cho mỗi prompt:**
1. Copy prompt từ file này
2. Paste vào Cursor Composer (Cmd+K)
3. Generate code
4. Review và fix nếu cần
5. Test

### Bước 3: Chạy Migrations & Seeders

```bash
php artisan migrate
php artisan db:seed
```

### Bước 4: Test Application

```bash
php artisan serve
# Mở http://localhost:8000
```

## 📝 Tips

1. **Generate từng phần:** Không generate tất cả cùng lúc
2. **Review code:** Luôn review output trước khi save
3. **Test thường xuyên:** Test sau mỗi major component
4. **Fix issues:** Dùng refinement prompts nếu cần

## 🔄 Refinement Prompts

Nếu output không đúng, dùng prompts sau:

**Fix Migration:**
```
Migration có lỗi. Fix:
- [Specific issue]
- Ensure proper foreign key constraints
- Add indexes where needed
```

**Fix Model:**
```
Model thiếu relationship. Add:
- [Relationship name] relationship
- Proper return types
- PHPDoc comments
```

**Fix Controller:**
```
Controller cần validation. Add:
- Request validation rules
- Error handling
- Proper redirects
```

---

**Chúc bạn generate thành công với Cursor AI! 🚀**




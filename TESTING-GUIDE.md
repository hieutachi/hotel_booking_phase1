# 🧪 HƯỚNG DẪN KIỂM THỬ DATABASE VÀ WEBSITE

## Tổng Quan

File này hướng dẫn cách kiểm thử toàn bộ hệ thống Hotel Booking sau khi setup xong.

---

## PHẦN 1: KIỂM THỬ DATABASE

### 1.1. Kiểm Tra Migrations

```bash
# Chạy migrations
php artisan migrate

# Kiểm tra tables đã tạo
php artisan db:show

# Hoặc kiểm tra trực tiếp trong MySQL
mysql -u root -p
USE hotel_booking;
SHOW TABLES;
```

**Kết quả mong đợi:**
```
Tables:
- users
- hotels
- rooms
- bookings
- reviews
- amenities
- hotel_amenities
- migrations
- password_resets (nếu có)
```

### 1.2. Kiểm Tra Seeders

```bash
# Chạy seeders
php artisan db:seed

# Hoặc refresh toàn bộ
php artisan migrate:fresh --seed
```

**Kiểm tra dữ liệu trong database:**

```sql
-- Kiểm tra users
SELECT id, name, email, is_admin FROM users;
-- Kết quả: 2 users (1 admin, 1 user)

-- Kiểm tra hotels
SELECT id, name, city, rating FROM hotels;
-- Kết quả: 6 hotels

-- Kiểm tra rooms
SELECT id, hotel_id, name, price_per_night FROM rooms LIMIT 5;
-- Kết quả: 24 rooms (4 types × 6 hotels)

-- Kiểm tra amenities
SELECT * FROM amenities;
-- Kết quả: 8 amenities

-- Kiểm tra bookings
SELECT booking_reference, hotel_id, status, total_amount FROM bookings LIMIT 5;
-- Kết quả: Sample bookings
```

### 1.3. Kiểm Tra Relationships

**Test trong Tinker:**

```bash
php artisan tinker
```

```php
// Test Hotel relationships
$hotel = App\Models\Hotel::first();
$hotel->rooms; // Should return collection of rooms
$hotel->amenities; // Should return collection of amenities
$hotel->bookings; // Should return collection of bookings
$hotel->reviews; // Should return collection of reviews

// Test Room relationships
$room = App\Models\Room::first();
$room->hotel; // Should return hotel
$room->bookings; // Should return bookings

// Test Booking relationships
$booking = App\Models\Booking::first();
$booking->hotel; // Should return hotel
$booking->room; // Should return room
$booking->user; // Should return user (if exists)

// Test User relationships
$user = App\Models\User::where('is_admin', true)->first();
$user->is_admin; // Should return true
$user->bookings; // Should return user's bookings
```

### 1.4. Kiểm Tra Constraints & Validations

```php
// Test room availability
$room = App\Models\Room::first();
$checkIn = now()->addDays(7);
$checkOut = now()->addDays(10);
$room->isAvailable($checkIn, $checkOut); // Should return boolean

// Test hotel rating update
$hotel = App\Models\Hotel::first();
$hotel->updateRating(); // Should update rating from reviews
$hotel->rating; // Should reflect average rating
```

---

## PHẦN 2: KIỂM THỬ WEBSITE - FRONTEND

### 2.1. Trang Chủ (Homepage)

**URL:** `http://localhost:8000`

**Kiểm tra:**
- [ ] Logo và navigation hiển thị
- [ ] Search bar có 4 inputs (Location, Check-in, Check-out, Guests)
- [ ] Featured hotels grid hiển thị 6 hotels
- [ ] Stats section hiển thị 3 stats
- [ ] Footer hiển thị
- [ ] Responsive trên mobile (320px, 375px)
- [ ] Responsive trên tablet (768px)
- [ ] Responsive trên desktop (1024px+)

**Test search:**
1. Nhập location: "Hà Nội"
2. Chọn dates
3. Chọn số guests
4. Click "Tìm kiếm"
5. Kiểm tra redirect đến `/search`

### 2.2. Trang Tìm Kiếm (Search Results)

**URL:** `http://localhost:8000/search`

**Kiểm tra:**
- [ ] Filter sidebar hiển thị (left side)
- [ ] Results grid hiển thị hotels
- [ ] Sort dropdown hoạt động
- [ ] Filter by price: nhập min/max, click "Áp dụng"
- [ ] Filter by rating: chọn 4-5 sao, check results
- [ ] Filter by amenities: chọn WiFi, check results
- [ ] Pagination hoạt động (nếu có nhiều hơn 12 results)

### 2.3. Trang Chi Tiết Khách Sạn

**URL:** `http://localhost:8000/hotels/{id}` (ví dụ: `/hotels/1`)

**Kiểm tra:**
- [ ] Hotel image hiển thị
- [ ] Hotel name, location, rating hiển thị
- [ ] Description section
- [ ] Amenities grid hiển thị
- [ ] Available rooms list hiển thị
- [ ] Reviews section (nếu có)
- [ ] Booking card (right sidebar):
  - [ ] Date pickers hoạt động
  - [ ] Guests input hoạt động
  - [ ] Price calculator tự động update khi đổi dates
  - [ ] "Đặt ngay" button (nếu đã login)
  - [ ] "Đăng nhập để đặt phòng" (nếu chưa login)

**Test booking (nếu đã login):**
1. Chọn check-in date
2. Chọn check-out date
3. Chọn số guests
4. Click "Đặt ngay"
5. Kiểm tra redirect đến booking page

### 2.4. Trang Đặt Phòng (Booking)

**URL:** `http://localhost:8000/bookings/{id}`

**Kiểm tra:**
- [ ] Hotel info hiển thị
- [ ] Booking details (dates, guests, nights)
- [ ] Guest information form:
  - [ ] Name input
  - [ ] Email input
  - [ ] Phone input
  - [ ] Special requests textarea
- [ ] Price summary đúng
- [ ] "Xác nhận đặt phòng" button
- [ ] Click button → Show confirmation modal với booking reference

### 2.5. Trang Đặt Phòng Của Tôi

**URL:** `http://localhost:8000/my-bookings` (cần login)

**Kiểm tra:**
- [ ] List tất cả bookings của user
- [ ] Mỗi booking card hiển thị:
  - [ ] Hotel name
  - [ ] Dates
  - [ ] Status badge (color-coded)
  - [ ] Total price
  - [ ] Actions (View detail, Cancel)
- [ ] Click "Xem chi tiết" → Navigate to booking detail
- [ ] Click "Hủy đặt phòng" → Confirmation → Cancel booking

### 2.6. Trang Đăng Nhập / Đăng Ký

**URL:** 
- Login: `http://localhost:8000/login`
- Register: `http://localhost:8000/register`

**Kiểm tra Login:**
- [ ] Email input
- [ ] Password input
- [ ] Remember me checkbox
- [ ] Login button
- [ ] "Chưa có tài khoản? Đăng ký" link
- [ ] Test login với: `admin@hotelhub.com` / `password`
- [ ] Sau login → Redirect về homepage hoặc intended page

**Kiểm tra Register:**
- [ ] Full name input
- [ ] Email input
- [ ] Password input (min 8 chars)
- [ ] Confirm password input
- [ ] Terms checkbox
- [ ] Register button
- [ ] Validation: Passwords must match
- [ ] After register → Auto login → Redirect

### 2.7. Trang Profile

**URL:** `http://localhost:8000/profile` (cần login)

**Kiểm tra:**
- [ ] Display current name & email
- [ ] Update profile form
- [ ] Change password form
- [ ] Save changes → Success message

---

## PHẦN 3: KIỂM THỬ ADMIN PANEL

### 3.1. Admin Dashboard

**URL:** `http://localhost:8000/admin` hoặc `/admin/dashboard` (cần admin login)

**Đăng nhập Admin:**
- Email: `admin@hotelhub.com`
- Password: `password`

**Kiểm tra:**
- [ ] Sidebar navigation hiển thị
- [ ] 4 KPI cards:
  - [ ] Total Revenue (với trend %)
  - [ ] Total Bookings (với trend)
  - [ ] Total Users
  - [ ] Total Hotels
- [ ] Recent bookings table (10 latest)
- [ ] Top hotels section

### 3.2. Quản Lý Khách Sạn

**URL:** `http://localhost:8000/admin/hotels`

**Kiểm tra:**
- [ ] Hotels table hiển thị
- [ ] Columns: ID, Tên, Địa điểm, Đánh giá, Trạng thái, Thao tác
- [ ] Pagination hoạt động
- [ ] "Thêm Khách Sạn" button
- [ ] Actions: Xem, Sửa, Xóa

**Test Create Hotel:**
1. Click "Thêm Khách Sạn"
2. Fill form:
   - Name: "Test Hotel"
   - Address: "123 Test St"
   - City: "Test City"
   - Province: "Test Province"
   - Select amenities
3. Click "Tạo Khách Sạn"
4. Kiểm tra redirect và success message
5. Verify hotel xuất hiện trong list

**Test Edit Hotel:**
1. Click "Sửa" trên một hotel
2. Update thông tin
3. Click "Cập Nhật"
4. Verify changes saved

**Test Delete Hotel:**
1. Click "Xóa" trên một hotel
2. Confirm deletion
3. Verify hotel removed from list

### 3.3. Quản Lý Đặt Phòng

**URL:** `http://localhost:8000/admin/bookings`

**Kiểm tra:**
- [ ] Filters:
  - [ ] Search box (tìm theo mã, tên, email)
  - [ ] Status filter (pending, confirmed, cancelled, completed)
  - [ ] Date range filter
- [ ] Bookings table hiển thị
- [ ] Columns: Mã, Khách sạn, Khách hàng, Ngày, Trạng thái, Tổng, Thao tác
- [ ] Click "Chi tiết" → Navigate to booking detail

**Test Update Status:**
1. Click "Chi tiết" trên một booking
2. Change status dropdown
3. Click "Cập nhật"
4. Verify status changed

---

## PHẦN 4: KIỂM THỬ API (Nếu Cần)

### 4.1. Public API Endpoints

```bash
# List hotels
curl http://localhost:8000/api/v1/hotels

# Search hotels
curl "http://localhost:8000/api/v1/hotels/search?location=Hanoi"

# Hotel detail
curl http://localhost:8000/api/v1/hotels/1
```

---

## PHẦN 5: KIỂM THỬ RESPONSIVE

### 5.1. Mobile (320px - 640px)

Test trên:
- iPhone SE (375px)
- iPhone 12 (390px)
- Samsung Galaxy (360px)

**Kiểm tra:**
- [ ] Navigation menu responsive (hamburger menu nếu có)
- [ ] Search bar stacks vertically
- [ ] Hotel cards: 1 column
- [ ] Filters: Modal/bottom sheet
- [ ] Tables: Horizontal scroll hoặc stacked layout
- [ ] Touch targets: ≥ 44px × 44px

### 5.2. Tablet (641px - 1024px)

**Kiểm tra:**
- [ ] Hotel cards: 2 columns
- [ ] Filters: Sidebar hoặc top
- [ ] Tables: Responsive
- [ ] Forms: 2 columns where appropriate

### 5.3. Desktop (1024px+)

**Kiểm tra:**
- [ ] Full layout
- [ ] Hotel cards: 3-4 columns
- [ ] Sidebar filters
- [ ] Tables: Full width
- [ ] Optimal spacing

---

## PHẦN 6: KIỂM THỬ CHỨC NĂNG

### 6.1. Booking Flow - End to End

**Scenario 1: User chưa đăng nhập**

1. Homepage → Search hotels
2. View hotel detail
3. Click "Đặt ngay" → Redirect to login
4. Login hoặc Register
5. Back to hotel detail
6. Select dates, guests
7. Click "Đặt ngay"
8. Fill booking form
9. Click "Xác nhận đặt phòng"
10. Verify booking created → Show confirmation
11. Check "Đặt phòng của tôi" → Booking appears

**Scenario 2: User đã đăng nhập**

1. Login first
2. Search → View hotel → Book
3. Complete booking flow
4. Verify booking in "My Bookings"

### 6.2. Admin Management Flow

**Scenario:**

1. Login as admin
2. Go to Admin Dashboard
3. View hotels list
4. Create new hotel
5. Edit hotel
6. View bookings list
7. Update booking status
8. View statistics

### 6.3. Search & Filter Flow

**Test Cases:**

1. Search by location → Results filtered
2. Filter by price range → Results filtered
3. Filter by rating → Results filtered
4. Filter by amenities → Results filtered
5. Multiple filters combined → Results correct
6. Sort by price/rating → Results sorted
7. Reset filters → All results shown

---

## PHẦN 7: KIỂM THỬ DỮ LIỆU

### 7.1. Sample Data Verification

Sau khi chạy `php artisan db:seed`, kiểm tra:

```sql
-- Kiểm tra số lượng records
SELECT 'users' as table_name, COUNT(*) as count FROM users
UNION ALL
SELECT 'hotels', COUNT(*) FROM hotels
UNION ALL
SELECT 'rooms', COUNT(*) FROM rooms
UNION ALL
SELECT 'bookings', COUNT(*) FROM bookings
UNION ALL
SELECT 'reviews', COUNT(*) FROM reviews
UNION ALL
SELECT 'amenities', COUNT(*) FROM amenities;
```

**Kết quả mong đợi:**
- users: 2
- hotels: 6
- rooms: 24
- bookings: 6 (hoặc nhiều hơn)
- reviews: 60-120 (10-20 per hotel)
- amenities: 8

### 7.2. Data Integrity

```sql
-- Kiểm tra foreign keys
SELECT COUNT(*) FROM rooms WHERE hotel_id NOT IN (SELECT id FROM hotels);
-- Kết quả: 0 (no orphaned rooms)

SELECT COUNT(*) FROM bookings WHERE hotel_id NOT IN (SELECT id FROM hotels);
-- Kết quả: 0 (no orphaned bookings)

SELECT COUNT(*) FROM reviews WHERE hotel_id NOT IN (SELECT id FROM hotels);
-- Kết quả: 0 (no orphaned reviews)
```

---

## PHẦN 8: KIỂM THỬ LỖI (Error Handling)

### 8.1. Invalid Routes

**Test:**
- [ ] `/hotels/999` → 404 error hoặc message
- [ ] `/bookings/999` → 404 error hoặc message
- [ ] `/admin` (không login) → Redirect to login
- [ ] `/admin` (user không phải admin) → 403 error

### 8.2. Form Validation

**Test Booking Form:**
- [ ] Empty required fields → Show errors
- [ ] Invalid email format → Show error
- [ ] Check-out < Check-in → Show error
- [ ] Past dates → Show error

### 8.3. Database Errors

**Test:**
- [ ] Disconnect database → Show appropriate error
- [ ] Invalid data → Validation errors

---

## PHẦN 9: PERFORMANCE TESTING

### 9.1. Page Load Times

Test với browser DevTools:

```javascript
// In browser console
performance.timing.loadEventEnd - performance.timing.navigationStart
```

**Target:** < 2 seconds

### 9.2. Database Queries

Enable query logging:

```php
// In AppServiceProvider
DB::listen(function ($query) {
    Log::info($query->sql);
});
```

**Check:**
- [ ] No N+1 queries
- [ ] Queries use indexes
- [ ] Pagination limits results

---

## PHẦN 10: SECURITY TESTING

### 10.1. Authentication

- [ ] Cannot access `/admin` without login
- [ ] Cannot access `/my-bookings` without login
- [ ] Cannot access other user's bookings
- [ ] Cannot access admin panel as regular user

### 10.2. Authorization

- [ ] Regular user cannot access admin routes
- [ ] User can only cancel own bookings
- [ ] CSRF protection works

---

## CHECKLIST TỔNG KẾT

### Backend
- [ ] Migrations chạy thành công
- [ ] Seeders tạo đủ dữ liệu
- [ ] Models relationships hoạt động
- [ ] Controllers xử lý requests đúng
- [ ] Validation hoạt động

### Frontend
- [ ] Tất cả pages render đúng
- [ ] Forms hoạt động
- [ ] Navigation works
- [ ] Responsive trên tất cả devices
- [ ] Images load correctly

### Admin Panel
- [ ] Dashboard hiển thị statistics
- [ ] CRUD hotels hoạt động
- [ ] Manage bookings hoạt động
- [ ] Filters và search hoạt động

### Integration
- [ ] Booking flow end-to-end
- [ ] User flow end-to-end
- [ ] Admin flow end-to-end
- [ ] Data persistence works

---

## QUICK TEST COMMANDS

```bash
# Reset database và seed lại
php artisan migrate:fresh --seed

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# List routes
php artisan route:list

# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

---

**Sau khi hoàn thành tất cả tests, hệ thống đã sẵn sàng sử dụng! ✅**



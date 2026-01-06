# ✅ CHECKLIST TRƯỚC KHI COPY

## Kiểm Tra Files & Folders

### 📁 Backend Files

- [ ] `app/Http/Controllers/HotelController.php`
- [ ] `app/Http/Controllers/BookingController.php`
- [ ] `app/Http/Controllers/ProfileController.php`
- [ ] `app/Http/Controllers/Admin/AdminDashboardController.php`
- [ ] `app/Http/Controllers/Admin/AdminHotelController.php`
- [ ] `app/Http/Controllers/Admin/AdminBookingController.php`
- [ ] `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
- [ ] `app/Http/Controllers/Auth/RegisteredUserController.php`
- [ ] `app/Http/Middleware/AdminMiddleware.php`
- [ ] `app/Models/User.php`
- [ ] `app/Models/Hotel.php`
- [ ] `app/Models/Room.php`
- [ ] `app/Models/Booking.php`
- [ ] `app/Models/Review.php`
- [ ] `app/Models/Amenity.php`
- [ ] `app/Providers/AppServiceProvider.php`

### 📁 Database Files

- [ ] `database/migrations/2024_01_01_000001_create_hotels_table.php`
- [ ] `database/migrations/2024_01_01_000002_create_rooms_table.php`
- [ ] `database/migrations/2024_01_01_000003_create_bookings_table.php`
- [ ] `database/migrations/2024_01_01_000004_create_reviews_table.php`
- [ ] `database/migrations/2024_01_01_000005_create_amenities_table.php`
- [ ] `database/migrations/2024_01_01_000006_add_is_admin_to_users_table.php`
- [ ] `database/seeders/DatabaseSeeder.php`

### 📁 Routes Files

- [ ] `routes/web.php`
- [ ] `routes/api.php`
- [ ] `routes/auth.php`
- [ ] `routes/admin.php`

### 📁 Views Files

- [ ] `resources/views/layouts/app.blade.php`
- [ ] `resources/views/admin/layouts/app.blade.php`
- [ ] `resources/views/admin/dashboard.blade.php`
- [ ] `resources/views/admin/hotels/index.blade.php`
- [ ] `resources/views/admin/hotels/create.blade.php`
- [ ] `resources/views/admin/hotels/edit.blade.php`
- [ ] `resources/views/admin/hotels/show.blade.php`
- [ ] `resources/views/admin/bookings/index.blade.php`
- [ ] `resources/views/admin/bookings/show.blade.php`
- [ ] `resources/views/auth/login.blade.php`
- [ ] `resources/views/auth/register.blade.php`
- [ ] `resources/views/hotels/index.blade.php`
- [ ] `resources/views/hotels/search.blade.php`
- [ ] `resources/views/hotels/detail.blade.php`
- [ ] `resources/views/bookings/index.blade.php`
- [ ] `resources/views/bookings/show.blade.php`
- [ ] `resources/views/profile/edit.blade.php`

### 📄 Config Files

- [ ] `composer.json`
- [ ] `package.json`
- [ ] `env.example`
- [ ] `.gitignore`

---

## ⚠️ QUAN TRỌNG

### KHÔNG COPY:
- ❌ `vendor/` folder
- ❌ `node_modules/` folder
- ❌ `.env` file (sẽ copy từ `.env.example`)

### SAU KHI COPY:

1. [ ] Chạy `composer install`
2. [ ] Chạy `npm install`
3. [ ] Copy `.env.example` thành `.env`
4. [ ] Chạy `php artisan key:generate`
5. [ ] Cấu hình database trong `.env`
6. [ ] Chạy `php artisan migrate`
7. [ ] Chạy `php artisan db:seed`
8. [ ] Chạy `php artisan serve`
9. [ ] Test homepage: http://localhost:8000
10. [ ] Test login: admin@hotelhub.com / password
11. [ ] Test admin panel: http://localhost:8000/admin

---

## ✅ VERIFICATION

- [ ] Tất cả files trong checklist đã có
- [ ] Không có lỗi khi chạy `composer install`
- [ ] Không có lỗi khi chạy `npm install`
- [ ] Migrations chạy thành công
- [ ] Seeders chạy thành công
- [ ] Server start được
- [ ] Homepage load được
- [ ] Login hoạt động
- [ ] Admin panel accessible

---

**Nếu tất cả items đã checked ✅, project sẵn sàng copy!**


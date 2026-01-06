-- ============================================
-- SCRIPTS KIỂM THỬ DATABASE
-- Hotel Booking System
-- ============================================

-- 1. KIỂM TRA TABLES ĐÃ TẠO
-- ============================================
SHOW TABLES;

-- Kết quả mong đợi:
-- users, hotels, rooms, bookings, reviews, amenities, hotel_amenities, migrations

-- ============================================
-- 2. KIỂM TRA SỐ LƯỢNG RECORDS
-- ============================================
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

-- Kết quả mong đợi sau khi seed:
-- users: 2
-- hotels: 6
-- rooms: 24
-- bookings: 6-12
-- reviews: 60-120
-- amenities: 8

-- ============================================
-- 3. KIỂM TRA USERS
-- ============================================
SELECT id, name, email, is_admin, email_verified_at 
FROM users;

-- Kiểm tra:
-- - Có 1 user với is_admin = 1 (admin@hotelhub.com)
-- - Có 1 user với is_admin = 0 (user@hotelhub.com)

-- ============================================
-- 4. KIỂM TRA HOTELS
-- ============================================
SELECT id, name, city, province, rating, review_count, is_active
FROM hotels
ORDER BY rating DESC;

-- Kiểm tra:
-- - Có 6 hotels
-- - Ratings từ 4.4 đến 4.8
-- - Tất cả đều có reviews

-- ============================================
-- 5. KIỂM TRA ROOMS
-- ============================================
SELECT 
    h.name as hotel_name,
    r.name as room_name,
    r.room_type,
    r.price_per_night,
    r.max_guests,
    r.total_rooms
FROM rooms r
JOIN hotels h ON r.hotel_id = h.id
ORDER BY h.name, r.price_per_night;

-- Kiểm tra:
-- - Mỗi hotel có 4 room types
-- - Prices hợp lý
-- - Total rooms > 0

-- ============================================
-- 6. KIỂM TRA BOOKINGS
-- ============================================
SELECT 
    b.booking_reference,
    h.name as hotel_name,
    b.guest_name,
    b.check_in_date,
    b.check_out_date,
    b.number_of_nights,
    b.status,
    b.total_amount
FROM bookings b
JOIN hotels h ON b.hotel_id = h.id
ORDER BY b.created_at DESC;

-- Kiểm tra:
-- - Booking references unique (BK-YYYY-XXXXXX)
-- - Dates hợp lý (check-out > check-in)
-- - Total amounts > 0
-- - Status values: pending, confirmed, cancelled, completed

-- ============================================
-- 7. KIỂM TRA REVIEWS
-- ============================================
SELECT 
    h.name as hotel_name,
    r.rating,
    r.comment,
    r.is_verified,
    r.is_published,
    u.name as reviewer_name
FROM reviews r
JOIN hotels h ON r.hotel_id = h.id
LEFT JOIN users u ON r.user_id = u.id
ORDER BY h.name, r.created_at DESC;

-- Kiểm tra:
-- - Ratings từ 1-5
-- - Most reviews is_published = 1
-- - Ratings match hotel average

-- ============================================
-- 8. KIỂM TRA AMENITIES
-- ============================================
SELECT * FROM amenities ORDER BY category, name;

-- Kiểm tra:
-- - Có 8 amenities
-- - Có categories: Room, Facility, Service

-- ============================================
-- 9. KIỂM TRA HOTEL_AMENITIES (PIVOT)
-- ============================================
SELECT 
    h.name as hotel_name,
    COUNT(ha.amenity_id) as amenity_count,
    GROUP_CONCAT(a.name SEPARATOR ', ') as amenities
FROM hotels h
LEFT JOIN hotel_amenities ha ON h.id = ha.hotel_id
LEFT JOIN amenities a ON ha.amenity_id = a.id
GROUP BY h.id, h.name
ORDER BY amenity_count DESC;

-- Kiểm tra:
-- - Mỗi hotel có 4-6 amenities
-- - No NULL values

-- ============================================
-- 10. KIỂM TRA DATA INTEGRITY (FOREIGN KEYS)
-- ============================================

-- Check orphaned rooms
SELECT COUNT(*) as orphaned_rooms
FROM rooms r
LEFT JOIN hotels h ON r.hotel_id = h.id
WHERE h.id IS NULL;
-- Kết quả mong đợi: 0

-- Check orphaned bookings
SELECT COUNT(*) as orphaned_bookings
FROM bookings b
LEFT JOIN hotels h ON b.hotel_id = h.id
WHERE h.id IS NULL;
-- Kết quả mong đợi: 0

-- Check orphaned reviews
SELECT COUNT(*) as orphaned_reviews
FROM reviews r
LEFT JOIN hotels h ON r.hotel_id = h.id
WHERE h.id IS NULL;
-- Kết quả mong đợi: 0

-- ============================================
-- 11. KIỂM TRA BUSINESS LOGIC
-- ============================================

-- Check booking dates logic
SELECT 
    booking_reference,
    check_in_date,
    check_out_date,
    DATEDIFF(check_out_date, check_in_date) as calculated_nights,
    number_of_nights,
    CASE 
        WHEN DATEDIFF(check_out_date, check_in_date) = number_of_nights THEN 'OK'
        ELSE 'MISMATCH'
    END as status
FROM bookings;
-- Tất cả phải là 'OK'

-- Check booking totals calculation
SELECT 
    booking_reference,
    room_price_per_night,
    number_of_nights,
    room_price_per_night * number_of_nights as calculated_subtotal,
    subtotal,
    taxes,
    service_fee,
    (subtotal + taxes + service_fee) as calculated_total,
    total_amount,
    CASE 
        WHEN ABS((subtotal + taxes + service_fee) - total_amount) < 0.01 THEN 'OK'
        ELSE 'MISMATCH'
    END as total_status
FROM bookings;
-- Tất cả phải là 'OK'

-- ============================================
-- 12. KIỂM TRA HOTEL RATINGS
-- ============================================

-- So sánh hotel rating với average reviews
SELECT 
    h.id,
    h.name,
    h.rating as hotel_rating,
    h.review_count as hotel_review_count,
    AVG(r.rating) as calculated_avg_rating,
    COUNT(r.id) as actual_review_count,
    CASE 
        WHEN ABS(h.rating - AVG(r.rating)) < 0.1 THEN 'OK'
        ELSE 'NEEDS_UPDATE'
    END as rating_status
FROM hotels h
LEFT JOIN reviews r ON h.id = r.hotel_id AND r.is_published = 1
GROUP BY h.id, h.name, h.rating, h.review_count;

-- ============================================
-- 13. SAMPLE QUERIES CHO TESTING
-- ============================================

-- Tìm hotels ở Hà Nội
SELECT name, address, rating FROM hotels WHERE city LIKE '%Hà Nội%';

-- Tìm rooms có giá < $100
SELECT h.name, r.name, r.price_per_night 
FROM rooms r
JOIN hotels h ON r.hotel_id = h.id
WHERE r.price_per_night < 100
ORDER BY r.price_per_night;

-- Tìm bookings trong tháng này
SELECT 
    booking_reference,
    guest_name,
    h.name as hotel_name,
    total_amount,
    status
FROM bookings b
JOIN hotels h ON b.hotel_id = h.id
WHERE MONTH(b.created_at) = MONTH(CURDATE())
AND YEAR(b.created_at) = YEAR(CURDATE());

-- Tổng doanh thu theo hotel
SELECT 
    h.name,
    COUNT(b.id) as booking_count,
    SUM(b.total_amount) as total_revenue
FROM hotels h
LEFT JOIN bookings b ON h.id = b.hotel_id AND b.status = 'confirmed'
GROUP BY h.id, h.name
ORDER BY total_revenue DESC;

-- ============================================
-- 14. RESET & CLEANUP (Cẩn thận!)
-- ============================================

-- XÓA TẤT CẢ DỮ LIỆU (Chỉ dùng khi test)
-- SET FOREIGN_KEY_CHECKS = 0;
-- TRUNCATE TABLE bookings;
-- TRUNCATE TABLE reviews;
-- TRUNCATE TABLE hotel_amenities;
-- TRUNCATE TABLE rooms;
-- TRUNCATE TABLE hotels;
-- TRUNCATE TABLE amenities;
-- SET FOREIGN_KEY_CHECKS = 1;

-- Sau đó chạy lại: php artisan db:seed

-- ============================================
-- KẾT THÚC
-- ============================================



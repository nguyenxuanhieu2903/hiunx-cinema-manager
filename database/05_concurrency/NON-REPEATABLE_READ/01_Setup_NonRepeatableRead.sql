USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 3. NON-REPEATABLE READ (ĐỌC KHÔNG LẶP LẠI)
   FILE: 01_Setup_NonRepeatableRead.sql
   MỤC ĐÍCH:
   - Kiểm tra và reset giá vé cơ bản của Loại vé 1 (Vé Thường) về 45.000 VNĐ.
   ============================================================ */

-- 1. Xem giá vé hiện tại của loại vé 1
SELECT 
    MaGiaVe,
    MaLoaiVe,
    GiaVeCoBan,
    NgayApDung,
    NgayKetThuc
FROM GIA_VE
WHERE MaLoaiVe = 1;

-- 2. Reset giá vé về 45.000 VNĐ
UPDATE GIA_VE
SET GiaVeCoBan = 45000
WHERE MaLoaiVe = 1;

-- 3. Xác nhận lại dữ liệu
SELECT 
    MaGiaVe,
    MaLoaiVe,
    GiaVeCoBan,
    NgayApDung,
    NgayKetThuc
FROM GIA_VE
WHERE MaLoaiVe = 1;
GO

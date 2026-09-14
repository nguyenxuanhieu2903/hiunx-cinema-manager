USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 4. PHANTOM READ (BÓNG MA DỮ LIỆU)
   SESSION 1: KHÁCH HÀNG TRA CỨU SUẤT CHIẾU (UNSAFE - REPEATABLE READ)
   
   KỊCH BẢN:
   - Dù T1 đã dùng mức REPEATABLE READ (mức cao có thể chống Non-repeatable read),
     nhưng REPEATABLE READ CHỈ KHÓA CÁC DÒNG ĐANG TỒN TẠI, KHÔNG KHÓA ĐƯỢC KHOẢNG (RANGE).
   - Lần 1: Khách đếm số lượng suất chiếu của Phim 1001 ngày 2026-09-12 (nhìn thấy 1 suất).
   - Giả lập khách đang xem chi tiết suất chiếu (Delay 10 giây).
   - Trong lúc này, Admin (T2) INSERT thêm 1 suất chiếu mới thỏa điều kiện trên và COMMIT.
   - Lần 2: Khách đếm lại thì thấy tăng lên 2 suất (xuất hiện thêm 1 dòng "bóng ma").
   => KẾT QUẢ: Bị lỗi PHANTOM READ do REPEATABLE READ không ngăn được lệnh INSERT!
   ============================================================ */

SET TRANSACTION ISOLATION LEVEL REPEATABLE READ;
GO

BEGIN TRANSACTION;

PRINT N'>>> [T1 - Khách Hàng] Bắt đầu tra cứu lịch chiếu với mức REPEATABLE READ...';

-- Lần đọc 1: Đếm và xem danh sách
PRINT N'>>> [T1 - Khách Hàng] LẦN ĐỌC 1: Danh sách suất chiếu hiện có:';
SELECT 
    MaSuatChieu,
    MaPhim,
    MaPhong,
    NgayChieu,
    GioBatDau,
    N'Lần đọc 1' AS GhiChu
FROM SUAT_CHIEU
WHERE MaPhim = 1001
  AND NgayChieu = '2026-09-12';

SELECT 
    COUNT(*) AS SoLuong_Lan1
FROM SUAT_CHIEU
WHERE MaPhim = 1001
  AND NgayChieu = '2026-09-12';

PRINT N'>>> [T1 - Khách Hàng] Đang xem xét lịch chiếu trong 10 giây...';
WAITFOR DELAY '00:00:10';

-- Lần đọc 2: Đọc lại cùng điều kiện
PRINT N'>>> [T1 - Khách Hàng] LẦN ĐỌC 2: Kiểm tra lại cùng điều kiện:';
SELECT 
    MaSuatChieu,
    MaPhim,
    MaPhong,
    NgayChieu,
    GioBatDau,
    N'Lần đọc 2' AS GhiChu
FROM SUAT_CHIEU
WHERE MaPhim = 1001
  AND NgayChieu = '2026-09-12';

SELECT 
    COUNT(*) AS SoLuong_Lan2
FROM SUAT_CHIEU
WHERE MaPhim = 1001
  AND NgayChieu = '2026-09-12';

COMMIT TRANSACTION;

PRINT N'>>> [T1 - Khách Hàng] KẾT QUẢ: Xuất hiện thêm dòng bóng ma mới (PHANTOM READ) mà REPEATABLE READ không ngăn được!';
GO

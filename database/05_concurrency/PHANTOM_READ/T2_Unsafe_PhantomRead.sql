USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 4. PHANTOM READ (BÓNG MA DỮ LIỆU)
   SESSION 2: ADMIN THÊM SUẤT CHIẾU MỚI (UNSAFE)
   
   HƯỚNG DẪN DEMO:
   1. Mở file T1_Unsafe_PhantomRead.sql và ấn Execute (F5).
   2. Ngay lập tức (trong 2-4 giây đầu), mở file này và ấn Execute (F5).
   
   KỊCH BẢN:
   - Admin chèn thêm suất chiếu mới (MaSuatChieu = 99999) cho phim 1001 ngày 2026-09-12.
   - Vì T1 chỉ ở mức REPEATABLE READ (chỉ khóa dòng có sẵn), không ngăn cản INSERT.
   - Admin chèn và COMMIT thành công ngay lập tức.
   - Gây ra hiện tượng Phantom Read cho lần đọc tiếp theo của T1!
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T2 - Admin] Bắt đầu thêm suất chiếu mới vào ngày 2026-09-12...';
WAITFOR DELAY '00:00:02';

-- Chèn suất chiếu mới (thỏa mãn điều kiện WHERE của T1)
INSERT INTO SUAT_CHIEU
(
    MaSuatChieu,
    MaPhim,
    MaPhong,
    NgayChieu,
    GioBatDau,
    GioKetThuc,
    TrangThaiSuatChieu
)
VALUES
(
    99999,
    1001,
    301,
    '2026-09-12',
    '21:30',
    '23:27',
    N'Đang chiếu'
);

COMMIT TRANSACTION;

PRINT N'>>> [T2 - Admin] Đã thêm thành công suất chiếu mới 99999 và COMMIT!';

SELECT 
    MaSuatChieu, 
    MaPhim, 
    NgayChieu, 
    GioBatDau 
FROM SUAT_CHIEU
WHERE MaSuatChieu = 99999;
GO

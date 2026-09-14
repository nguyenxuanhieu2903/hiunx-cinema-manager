USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 4. PHANTOM READ (BÓNG MA DỮ LIỆU)
   SESSION 1: KHÁCH HÀNG TRA CỨU SUẤT CHIẾU (FIX - DÙNG SERIALIZABLE)
   
   GIẢI PHÁP:
   - Nâng mức cô lập lên cao nhất: SET TRANSACTION ISOLATION LEVEL SERIALIZABLE;
   - Ở mức SERIALIZABLE, SQL Server sử dụng khóa phạm vi (Key-Range Lock).
   - Nó khóa không chỉ các dòng hiện có mà khóa luôn cả "khoảng trống" giữa các dòng
     thỏa mãn điều kiện WHERE.
   - Bất kỳ Transaction nào khác cố INSERT dòng mới rơi vào phạm vi đó đều BỊ CHẶN (WAIT)
     cho đến khi T1 hoàn tất và COMMIT.
   - Kết quả: Số lượng dòng ở lần đọc 1 và lần đọc 2 HOÀN TOÀN BẰNG NHAU!
   ============================================================ */

-- Đặt mức cô lập cao nhất để ngăn ngừa Phantom Read
SET TRANSACTION ISOLATION LEVEL SERIALIZABLE;
GO

BEGIN TRANSACTION;

PRINT N'>>> [T1_Fix - Khách Hàng] Bắt đầu tra cứu lịch chiếu với mức SERIALIZABLE...';

-- Lần đọc 1: Thiết lập Key-Range Lock trên phạm vi tìm kiếm
PRINT N'>>> [T1_Fix - Khách Hàng] LẦN ĐỌC 1: Đếm số suất chiếu (Khóa phạm vi Range Lock được giữ):';
SELECT 
    MaSuatChieu,
    MaPhim,
    MaPhong,
    NgayChieu,
    GioBatDau,
    N'Lần đọc 1 với SERIALIZABLE' AS GhiChu
FROM SUAT_CHIEU
WHERE MaPhim = 1001
  AND NgayChieu = '2026-09-12';

SELECT 
    COUNT(*) AS SoLuong_Lan1
FROM SUAT_CHIEU
WHERE MaPhim = 1001
  AND NgayChieu = '2026-09-12';

PRINT N'>>> [T1_Fix - Khách Hàng] Đang xem xét lịch chiếu trong 10 giây (khóa phạm vi đang ngăn cản INSERT)...';
WAITFOR DELAY '00:00:10';

-- Lần đọc 2: Kết quả vẫn bảo đảm không bị xuất hiện bóng ma
PRINT N'>>> [T1_Fix - Khách Hàng] LẦN ĐỌC 2: Kiểm tra lại số lượng suất chiếu:';
SELECT 
    MaSuatChieu,
    MaPhim,
    MaPhong,
    NgayChieu,
    GioBatDau,
    N'Lần đọc 2 với SERIALIZABLE' AS GhiChu
FROM SUAT_CHIEU
WHERE MaPhim = 1001
  AND NgayChieu = '2026-09-12';

SELECT 
    COUNT(*) AS SoLuong_Lan2
FROM SUAT_CHIEU
WHERE MaPhim = 1001
  AND NgayChieu = '2026-09-12';

COMMIT TRANSACTION;

PRINT N'>>> [T1_Fix - Khách Hàng] Hoàn tất giao tác. Cả 2 lần đọc ra số lượng hoàn toàn KHỚP NHAU (ĐÃ FIX PHANTOM READ)!';
GO

USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 4. PHANTOM READ (BÓNG MA DỮ LIỆU)
   SESSION 2: ADMIN THÊM SUẤT CHIẾU MỚI (FIX - BỊ CHẶN BỞI SERIALIZABLE)
   
   HƯỚNG DẪN DEMO:
   1. Trước khi chạy, hãy chạy file 01_Setup_PhantomRead.sql để dọn dẹp suất chiếu test.
   2. Mở file T1_Fix_PhantomRead.sql và ấn Execute (F5).
   3. Ngay lập tức mở file này và ấn Execute (F5).
   
   KẾT QUẢ QUAN SÁT:
   - Lệnh INSERT của Admin sẽ BỊ CHẶN (Executing query... / WAIT).
   - Lý do: T1_Fix đang giữ Range-S-S Lock trên khoảng khóa điều kiện.
   - Admin chỉ được INSERT sau khi T1 hoàn tất và COMMIT.
   - Nhờ vậy, Khách Hàng (T1) không bao giờ bị "bóng ma" suất chiếu nhảy vào giữa chừng!
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T2_Fix - Admin] Đang thử thêm suất chiếu mới vào ngày 2026-09-12...';
PRINT N'>>> [T2_Fix - Admin] Sẽ bị CHỜ (WAIT) nếu T1 đang giữ khóa phạm vi SERIALIZABLE...';

-- Chèn suất chiếu mới (sẽ bị block chờ T1 kết thúc)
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

PRINT N'>>> [T2_Fix - Admin] T1 đã kết thúc! Admin đã INSERT thành công suất chiếu 99999!';

SELECT 
    MaSuatChieu, 
    MaPhim, 
    NgayChieu, 
    GioBatDau 
FROM SUAT_CHIEU
WHERE MaSuatChieu = 99999;
GO

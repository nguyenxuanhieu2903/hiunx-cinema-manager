USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 4: CẬP NHẬT SUẤT CHIẾU ↔ ĐẶT VÉ
   GIẢI PHÁP KHẮC PHỤC (FIX): CHUẨN HÓA THỨ TỰ THEO QUAN HỆ CHA - CON
   
   NGUYÊN TẮC:
   - SUAT_CHIEU là bảng cha (1 suất chiếu có nhiều ghế).
   - GHE_SUATCHIEU là bảng con.
   - NGUYÊN TẮC VÀNG TRÁNH DEADLOCK: Mọi thao tác luôn khóa bảng CHA trước,
     rồi mới thao tác đến bảng CON.
   - Trong Stored Procedure SP_T01_DatVe, hệ thống đã chuẩn hóa:
     Bước 2: Kiểm tra SUAT_CHIEU trước.
     Bước 8: Khóa GHE_SUATCHIEU sau.
   - Khi đó khách hàng sẽ không bao giờ khóa ghế trước khi kiểm tra suất chiếu!
   ============================================================ */

-- Kịch bản Đặt vé đã chuẩn hóa theo thứ tự:
BEGIN TRANSACTION;

PRINT N'>>> [FIX] Chuẩn hóa: Khóa bảng cha SUAT_CHIEU trước -> GHE_SUATCHIEU sau:';

-- B1. Khóa và kiểm tra suất chiếu trước
SELECT MaSuatChieu, GioBatDau, TrangThaiSuatChieu
FROM SUAT_CHIEU WITH (UPDLOCK, HOLDLOCK)
WHERE MaSuatChieu = 10001;

WAITFOR DELAY '00:00:03';

-- B2. Sau đó mới khóa ghế
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đang giữ'
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

COMMIT TRANSACTION;
PRINT N'>>> [FIX] Thao tác thành công, không xảy ra Deadlock!';
GO

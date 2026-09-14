USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 1: 2 NHÂN VIÊN CÙNG XỬ LÝ ĐẶT VÉ
   GIẢI PHÁP KHẮC PHỤC (FIX): CHUẨN HÓA THỨ TỰ TRUY XUẤT TÀI NGUYÊN
   
   NGUYÊN TẮC:
   - Nguyên nhân chính của Deadlock là các giao dịch truy xuất cùng tập tài nguyên
     theo các THỨ TỰ NGƯỢC NHAU (T1: Ghế A -> B, T2: Ghế B -> A).
   - Biện pháp khắc phục triệt để phía CSDL:
     Bắt buộc mọi tiến trình đặt nhiều ghế phải SẮP XẾP DANH SÁCH GHẾ THEO THỨ TỰ
     TĂNG DẦN (ORDER BY MaGhe ASC) trước khi thực hiện UPDATE.
   - Khi đó, cả NV1 và NV2 đều cố gắng khóa Ghế 10103 trước.
     Tiến trình nào đến trước sẽ giữ khóa, tiến trình đến sau sẽ phải CHỜ (WAIT)
     ngay tại Ghế 10103, KHÔNG THỂ tạo thành chu trình khóa chéo!
   ============================================================ */

-- Kịch bản an toàn áp dụng cho CẢ 2 NHÂN VIÊN:
BEGIN TRANSACTION;

PRINT N'>>> [FIX] Chuẩn hóa thứ tự khóa ghế: luôn theo thứ tự MaGhe tăng dần...';

-- Khóa Ghế 10103 trước
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đang giữ'
WHERE MaSuatChieu = 10001
  AND MaGhe = 10103;

WAITFOR DELAY '00:00:03';

-- Khóa Ghế 10104 sau
UPDATE GHE_SUATCHIEU
SET TrangThaiDat = N'Đang giữ'
WHERE MaSuatChieu = 10001
  AND MaGhe = 10104;

COMMIT TRANSACTION;

PRINT N'>>> [FIX] Hoàn tất an toàn, không bao giờ xảy ra Deadlock!';
GO

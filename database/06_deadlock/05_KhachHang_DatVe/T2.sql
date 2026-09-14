USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 5: CẬP NHẬT KHÁCH HÀNG ↔ ĐẶT VÉ
   SESSION 2: NHÂN VIÊN XỬ LÝ ĐƠN VÉ (KHÓA DAT_VE TRƯỚC -> KHACH_HANG SAU)
   
   HƯỚNG DẪN DEMO:
   1. Chạy 01_Setup.sql trước.
   2. Mở T1.sql bên Cửa sổ 1 và ấn Execute (F5).
   3. Ngay lập tức mở file này bên Cửa sổ 2 và ấn Execute (F5).
   
   KẾT QUẢ:
   - T1 giữ KHACH_HANG chờ DAT_VE.
   - T2 giữ DAT_VE chờ KHACH_HANG.
   - Gây ra lỗi chu trình kẹt cứng Deadlock Msg 1205!
   ============================================================ */

BEGIN TRANSACTION;

PRINT N'>>> [T2 - Nhân Viên] Bắt đầu xử lý đơn đặt vé tại quầy...';
WAITFOR DELAY '00:00:01';

-- B1. Khóa bảng DAT_VE
UPDATE DAT_VE
SET TrangThai = N'Đang xử lý'
WHERE MaDatVe = 40001;

PRINT N'>>> [T2 - Nhân Viên] Đã khóa đơn vé 40001 trong bảng DAT_VE.';
PRINT N'>>> [T2 - Nhân Viên] Đang tra cứu thông tin điểm tích lũy của khách (chờ 5 giây)...';

-- B2. Giả lập độ trễ
WAITFOR DELAY '00:00:05';

-- B3. Khóa và đọc thông tin bảng KHACH_HANG (bảng này T1 đang giữ!)
PRINT N'>>> [T2 - Nhân Viên] Đang xin khóa dòng khách hàng trong KHACH_HANG -> GÂY RA DEADLOCK!';

SELECT MaKhachHang, HoTen, DiemTichLuy
FROM KHACH_HANG WITH (UPDLOCK)
WHERE MaKhachHang = 10001;

COMMIT TRANSACTION;
PRINT N'>>> [T2 - Nhân Viên] Xử lý đơn vé thành công!';
GO

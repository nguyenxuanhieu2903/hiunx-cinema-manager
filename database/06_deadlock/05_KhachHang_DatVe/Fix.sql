USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   DEADLOCK 5: CẬP NHẬT KHÁCH HÀNG ↔ ĐẶT VÉ
   GIẢI PHÁP KHẮC PHỤC (FIX)
   
   NGUYÊN TẮC:
   - KHACH_HANG là bảng cha (1 khách hàng có nhiều đơn đặt vé).
   - DAT_VE là bảng con.
   - CHUẨN HÓA THỨ TỰ: Mọi giao tác có liên quan đến cả 2 bảng
     đều bắt buộc phải thao tác / xin khóa trên bảng KHACH_HANG trước,
     rồi mới thao tác đến DAT_VE.
   - Khi đó Nhân Viên (T2) sẽ xin khóa KHACH_HANG trước. Nếu T1 đang giữ,
     T2 sẽ bị chặn ngay từ đầu chứ không giữ DAT_VE -> Không tạo thành chu trình!
   ============================================================ */

-- Kịch bản Nhân viên xử lý đơn vé an toàn:
BEGIN TRANSACTION;

PRINT N'>>> [FIX] Chuẩn hóa: Luôn xin khóa KHACH_HANG trước -> DAT_VE sau:';

-- B1. Khóa và kiểm tra thông tin khách hàng trước
SELECT MaKhachHang, HoTen, DiemTichLuy
FROM KHACH_HANG WITH (UPDLOCK, HOLDLOCK)
WHERE MaKhachHang = 10001;

WAITFOR DELAY '00:00:03';

-- B2. Sau đó mới cập nhật trạng thái đơn vé
UPDATE DAT_VE
SET TrangThai = N'Đang xử lý'
WHERE MaDatVe = 40001;

COMMIT TRANSACTION;
PRINT N'>>> [FIX] Xử lý thành công an toàn, triệt tiêu Deadlock!';
GO

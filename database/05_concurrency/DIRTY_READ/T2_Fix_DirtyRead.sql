USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 2. DIRTY READ (ĐỌC DỮ LIỆU RÁC)
   SESSION 2: NHÂN VIÊN TRA CỨU ĐƠN VÉ (FIX - SỬ DỤNG READ COMMITTED)
   
   GIẢI PHÁP:
   - Sử dụng mức cô lập chuẩn: READ COMMITTED (mặc định của SQL Server).
   - Ở mức này, SQL Server KHÔNG CHO PHÉP đọc dữ liệu chưa được COMMIT.
   
   HƯỚNG DẪN DEMO:
   1. Mở file T1_Unsafe_DirtyRead.sql và ấn Execute (F5).
   2. Ngay lập tức mở file này và ấn Execute (F5).
   
   KẾT QUẢ QUAN SÁT:
   - T2 sẽ BỊ CHẶN (WAIT) do T1 đang giữ khóa độc quyền (Exclusive Lock) trên dòng vé.
   - Khi T1 ROLLBACK xong, khóa được giải phóng.
   - T2 mới đọc được dữ liệu thật: TrangThai = 'Chờ thanh toán'.
   => Hoàn toàn KHÔNG bị đọc dữ liệu rác!
   ============================================================ */

SET TRANSACTION ISOLATION LEVEL READ COMMITTED;
GO

PRINT N'>>> [T2_Fix - Nhân viên] Bắt đầu tra cứu đơn vé với mức READ COMMITTED...';
PRINT N'>>> [T2_Fix - Nhân viên] Hệ thống sẽ CHỜ nếu đơn vé đang được cập nhật dở dang...';

-- Truy vấn có kiểm soát khóa (chờ T1 kết thúc mới đọc)
SELECT 
    MaDatVe,
    MaKhachHang,
    TongTien,
    TrangThai,
    N'Dữ liệu an toàn đã được xác thực (READ COMMITTED)' AS GhiChu
FROM DAT_VE
WHERE MaDatVe = 40016;

PRINT N'>>> [T2_Fix - Nhân viên] Đã đọc thành công dữ liệu chuẩn xác sau khi T1 hoàn tất/rollback!';
GO

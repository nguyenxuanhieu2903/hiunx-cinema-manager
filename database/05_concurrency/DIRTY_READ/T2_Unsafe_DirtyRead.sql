USE QL_RAP_CHIEU_PHIM;
GO

/* ============================================================
   BÀI TOÁN TƯƠNG TRANH: 2. DIRTY READ (ĐỌC DỮ LIỆU RÁC)
   SESSION 2: NHÂN VIÊN TRA CỨU ĐƠN VÉ (UNSAFE - READ UNCOMMITTED)
   
   HƯỚNG DẪN DEMO:
   1. Mở file T1_Unsafe_DirtyRead.sql và ấn Execute (F5).
   2. Ngay lập tức (trong vòng 3-5 giây), mở file này và ấn Execute (F5).
   
   KỊCH BẢN:
   - T2 sử dụng mức cô lập READ UNCOMMITTED (hoặc gợi ý WITH (NOLOCK)).
   - T2 đọc được trạng thái đơn vé là 'Đã thanh toán' trong khi T1 chưa commit.
   - Nhân viên tưởng đơn đã thanh toán nên xuất vé cho khách.
   - Ngay sau đó T1 bị lỗi và ROLLBACK lại thành 'Chờ thanh toán'.
   => HẬU QUẢ: T2 đã đọc dữ liệu rác (DIRTY READ), gây thất thoát vé cho rạp!
   ============================================================ */

-- Sử dụng mức cô lập thấp nhất cho phép đọc dữ liệu bẩn
SET TRANSACTION ISOLATION LEVEL READ UNCOMMITTED;
GO

PRINT N'>>> [T2 - Nhân viên] Đang tra cứu đơn vé với mức READ UNCOMMITTED...';

-- Đọc dữ liệu (kể cả khi T1 chưa commit)
SELECT 
    MaDatVe,
    MaKhachHang,
    TongTien,
    TrangThai,
    N'Dữ liệu vừa đọc được (Rác)' AS GhiChu
FROM DAT_VE
WHERE MaDatVe = 40016;

PRINT N'>>> [T2 - Nhân viên] Thấy trạng thái là "Đã thanh toán" -> Cho phép in vé!';
PRINT N'>>> [CẢNH BÁO] Khi T1 Rollback xong, hãy chạy lại câu lệnh SELECT để thấy dữ liệu đã bị biến mất!';
GO

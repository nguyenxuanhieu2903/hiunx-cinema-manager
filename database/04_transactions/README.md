# THƯ MỤC 04_TRANSACTIONS — GIAO TÁC CƠ SỞ DỮ LIỆU (STORED PROCEDURES T01–T05)

Thư mục này chứa toàn bộ 5 Stored Procedure cài đặt **Giao tác (Transactions)** phục vụ các nghiệp vụ cốt lõi của hệ thống rạp chiếu phim, tuân thủ nghiêm ngặt 4 thuộc tính **ACID (Atomicity, Consistency, Isolation, Durability)**.

---

## 📁 DANH MỤC 5 STORED PROCEDURE GIAO TÁC

| Mã Giao Tác | Tên File SQL | Tên Stored Procedure | Nghiệp Vụ Xử Lý | Tích Hợp PHP |
| :---: | :--- | :--- | :--- | :--- |
| **T01** | [`SQL_T01_2.sql`](./SQL_T01_2.sql) | `SP_T01_DatVe` | Đặt vé xem phim (Nhiều ghế, tính tiền, giữ chỗ) | [`Booking::createBooking()`](../../models/Booking.php) |
| **T02** | [`SQL_T02_2.sql`](./SQL_T02_2.sql) | `SP_T02_ThanhToan` | Xử lý thanh toán, chốt đơn & cộng điểm thưởng | [`Payment::processPayment()`](../../models/Payment.php) |
| **T03** | [`SQL_T03_2.sql`](./SQL_T03_2.sql) | `SP_T03_HuyVe` | Hủy đơn đặt vé & tự động giải phóng ghế trống | [`Booking::cancelBooking()`](../../models/Booking.php) |
| **T04** | [`SQL_T04_2.sql`](./SQL_T04_2.sql) | `SP_T04_TaoSuatChieu` | Tạo suất chiếu, kiểm tra trùng lịch & nạp ghế | [`Showtime::createShowtime()`](../../models/Showtime.php) |
| **T05** | [`SQL_T05_2.sql`](./SQL_T05_2.sql) | `SP_T05_DangKyKhachHang` | Đăng ký đồng thời Hồ sơ khách hàng & Tài khoản | [`Customer::register()`](../../models/Customer.php) |

---

## 🛡️ CẤU TRÚC CHUẨN CỦA MỖI STORED PROCEDURE

Mọi Stored Procedure trong thư mục này đều được xây dựng theo chuẩn mẫu giao tác cấp doanh nghiệp:
1. **Khối bắt lỗi `BEGIN TRY ... BEGIN CATCH`:** Đảm bảo mọi lỗi hệ thống hay ngoại lệ nghiệp vụ đều được kiểm soát.
2. **Khởi tạo `BEGIN TRANSACTION`:** Gom nhóm các thao tác ghi dữ liệu thành một khối nguyên tử (Atomicity).
3. **Sử dụng gợi ý khóa `WITH (UPDLOCK, HOLDLOCK)`:** Khóa độc quyền có kiểm soát trên các dòng dữ liệu xung yếu (ghế, đơn vé) để triệt tiêu lỗi mất cập nhật (Lost Update) và tương tranh.
4. **Mã lỗi nghiệp vụ chuẩn hóa qua `THROW`:** Sử dụng dải mã lỗi `50001` đến `50505` với thông báo tiếng Việt có dấu rõ ràng.
5. **Cơ chế hoàn tác tự động:**
   ```sql
   IF @@TRANCOUNT > 0
       ROLLBACK TRANSACTION;
   THROW;
   ```

---

## 🔍 CHI TIẾT FLOW NGHIỆP VỤ TỪNG GIAO TÁC

### 1. T01 — ĐẶT VÉ XEM PHIM (`SP_T01_DatVe`)
- **Tham số:** `@MaDatVe, @MaKhachHang, @MaSuatChieu, @MaLoaiVe, @MaKhuyenMai, @MaNhanVien, @DanhSachMaGhe (VD: '10103,10104')`.
- **Luồng thực thi:**
  - Kiểm tra tính tồn tại của Khách hàng, Suất chiếu ('Đang chiếu'), Loại vé và Khuyến mãi (còn hạn).
  - Tách chuỗi `@DanhSachMaGhe` thành bảng tạm bằng `STRING_SPLIT`.
  - **Khóa ghế & Kiểm tra còn trống:** `SELECT ... FROM GHE_SUATCHIEU WITH (UPDLOCK, HOLDLOCK) WHERE TrangThaiDat <> N'Trống'` $\rightarrow$ Nếu có ghế đã bị đặt, `THROW 50008` ngay lập tức!
  - **Tính tổng tiền:** Tái sử dụng Function `dbo.FN_TinhTienVe(@MaLoaiVe, GE.MaLoaiGhe)` để tính tổng tiền và chiết khấu khuyến mãi.
  - Tạo bản ghi trong `DAT_VE` với trạng thái `N'Chờ thanh toán'`.
  - Tạo danh sách vé trong `CHI_TIET_DAT_VE`.
  - Cập nhật `GHE_SUATCHIEU.TrangThaiDat = N'Ghế đã đặt'`.
  - `COMMIT TRANSACTION` và trả về thông tin đơn vé.

### 2. T02 — THANH TOÁN VÉ (`SP_T02_ThanhToan`)
- **Tham số:** `@MaThanhToan, @MaDatVe, @PhuongThuc, @MaGiaoDich`.
- **Luồng thực thi:**
  - Khóa đơn đặt vé: `SELECT ... FROM DAT_VE WITH (UPDLOCK, HOLDLOCK) WHERE MaDatVe = @MaDatVe`.
  - Kiểm tra trạng thái: Đơn vé phải đang ở trạng thái `N'Chờ thanh toán'` (nếu đã thanh toán hoặc đã hủy $\rightarrow$ Báo lỗi).
  - Thêm bản ghi vào bảng `THANH_TOAN` (`TrangThaiThanhToan = N'Thành công'`).
  - Cập nhật `DAT_VE.TrangThai = N'Đã thanh toán'`.
  - Tự động tích lũy điểm thưởng cho khách hàng (10% giá trị đơn vé) vào bảng `KHACH_HANG`.
  - `COMMIT TRANSACTION`.

### 3. T03 — HỦY VÉ (`SP_T03_HuyVe`)
- **Tham số:** `@MaDatVe`.
- **Luồng thực thi:**
  - Khóa đơn vé: `SELECT ... FROM DAT_VE WITH (UPDLOCK, HOLDLOCK) WHERE MaDatVe = @MaDatVe`.
  - Kiểm tra điều kiện hủy: Đơn vé phải chưa bị hủy và phải trước giờ chiếu phim ít nhất 30 phút.
  - Tự động truy xuất danh sách ghế của đơn vé trong `CHI_TIET_DAT_VE` và cập nhật bảng `GHE_SUATCHIEU` trả về trạng thái `N'Trống'` (giải phóng ghế cho khách khác đặt).
  - Cập nhật `DAT_VE.TrangThai = N'Đã hủy'`.
  - `COMMIT TRANSACTION`.

### 4. T04 — TẠO SUẤT CHIẾU (`SP_T04_TaoSuatChieu`)
- **Tham số:** `@MaSuatChieu, @MaPhim, @MaPhong, @NgayChieu, @GioBatDau, @GioKetThuc`.
- **Luồng thực thi:**
  - Kiểm tra trùng lặp khóa chính `MaSuatChieu`.
  - Kiểm tra thời gian logic: `@GioKetThuc` phải lớn hơn `@GioBatDau`.
  - **Kiểm tra xung đột lịch chiếu:** Quét bảng `SUAT_CHIEU` xem phòng chiếu đó trong ngày đó đã có ca chiếu nào bị giao thoa thời gian (Overlapping) hay không. Nếu trùng $\rightarrow$ `THROW 50404`.
  - Thêm bản ghi mới vào `SUAT_CHIEU`.
  - **Tự động khởi tạo ghế:** Tự động lấy toàn bộ ghế vật lý của phòng trong bảng `GHE` và chèn hàng loạt vào bảng `GHE_SUATCHIEU` với trạng thái ban đầu là `N'Trống'`.
  - `COMMIT TRANSACTION`.

### 5. T05 — ĐĂNG KÝ KHÁCH HÀNG (`SP_T05_DangKyKhachHang`)
- **Tham số:** `@MaKhachHang, @HoTen, @SoDienThoai, @Email, @MaTaiKhoan, @TenDangNhap, @MatKhauHash`.
- **Luồng thực thi:**
  - Kiểm tra tính hợp lệ của dữ liệu bắt buộc (Họ tên, SĐT, Tên đăng nhập không được rỗng).
  - Kiểm tra ràng buộc duy nhất: Không trùng `SoDienThoai`, không trùng `Email`, không trùng `TenDangNhap`.
  - Thêm hồ sơ thành viên vào bảng `KHACH_HANG` (Điểm ban đầu = 0).
  - Thêm tài khoản vào bảng `TAI_KHOAN` liên kết với Role `CUSTOMER`.
  - `COMMIT TRANSACTION` (Bảo đảm nguyên tắc: Có hồ sơ khách hàng thì bắt buộc phải có tài khoản đồng thời, nếu 1 trong 2 thất bại thì Rollback toàn bộ).

---

## 🚀 HƯỚNG DẪN THI CÔNG CHO THÀNH VIÊN MỚI / MÁY KHÁC

> [!IMPORTANT]
> **ĐIỀU KIỆN TIÊN QUYẾT:** Bạn cần hoàn thành lần lượt các bước tại `01_schema`, `02_data` và `03_objects` trước khi chạy các file tại đây.

### Các bước thực hiện:
1. Mở phần mềm **SSMS** trên máy của bạn.
2. Mở và bấm **Execute (F5)** lần lượt 5 file theo thứ tự:
   - [`SQL_T01_2.sql`](./SQL_T01_2.sql) $\rightarrow$ Tạo `SP_T01_DatVe`
   - [`SQL_T02_2.sql`](./SQL_T02_2.sql) $\rightarrow$ Tạo `SP_T02_ThanhToan`
   - [`SQL_T03_2.sql`](./SQL_T03_2.sql) $\rightarrow$ Tạo `SP_T03_HuyVe`
   - [`SQL_T04_2.sql`](./SQL_T04_2.sql) $\rightarrow$ Tạo `SP_T04_TaoSuatChieu`
   - [`SQL_T05_2.sql`](./SQL_T05_2.sql) $\rightarrow$ Tạo `SP_T05_DangKyKhachHang`
3. Ở cuối mỗi file đều có sẵn các câu lệnh kiểm thử mẫu (`EXEC SP_...`). Bạn có thể bôi đen và bấm **F5** để chạy thử nghiệm ngay trong SSMS.
4. **KẾT NỐI VỚI WEB PHP:**
   - Mở file `config/database.php` trong thư mục gốc của dự án.
   - Sửa lại cấu hình server name, user/password (hoặc Windows Authentication) tương ứng với máy của bạn.
   - Chạy lệnh khởi động web server:
     ```bash
     php -S localhost:8000 -t public
     ```
   - Mở trình duyệt truy cập: `http://localhost:8000` để trải nghiệm hệ thống!

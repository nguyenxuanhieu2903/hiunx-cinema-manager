# THƯ MỤC 03_OBJECTS — ĐỐI TƯỢNG CƠ SỞ DỮ LIỆU (DATABASE OBJECTS)

Thư mục này chứa toàn bộ các đối tượng lập trình nâng cao phía máy chủ CSDL SQL Server (**View, User-Defined Function, Trigger**), thể hiện đầy đủ tính bao gói và đóng gói logic nghiệp vụ theo tiêu chuẩn môn **Hệ Quản Trị Cơ Sở Dữ Liệu**.

---

## 📁 DANH MỤC CÁC TỆP TIN ĐỐI TƯỢNG

```text
database/03_objects/
├── SQL_VM_01.sql    # VIEW: VW_LichChieuPhim (Tổng hợp lịch chiếu, rạp, phòng)
├── SQL_VM_02.sql    # VIEW: VW_ThongTinDatVe (Tổng hợp chi tiết đơn đặt vé)
├── SQL_FN_01.sql    # FUNCTION: FN_TinhTienVe (Tính tiền 1 vé = Giá gốc + Phụ thu)
├── SQL_FN_02.sql    # FUNCTION: FN_TinhTongTienDatVe (Tính tổng tiền vé đơn hàng)
├── SQL_TRG_01.sql   # TRIGGER: TRG_CapNhatTrangThaiGhe (Tự động chuyển ghế -> 'Đã đặt')
└── SQL_TRG_02.sql   # TRIGGER: TRG_CapNhatTongTien (Tự động đồng bộ tổng tiền đơn vé)
```

---

## 🔍 CHI TIẾT TỪNG ĐỐI TƯỢNG & TÍCH HỢP ỨNG DỤNG WEB

### 1. VIEW (Khung nhìn dữ liệu)

#### 🔹 `VW_LichChieuPhim` ([`SQL_VM_01.sql`](./SQL_VM_01.sql))
- **Mục đích:** Kết nối 4 bảng `SUAT_CHIEU`, `PHIM`, `PHONG_CHIEU`, `RAP` để cung cấp góc nhìn toàn diện về lịch chiếu (Tên phim, Rạp, Phòng, Ngày chiếu, Giờ bắt đầu, Giờ kết thúc, Trạng thái).
- **Ứng dụng thực tế:** Tích hợp trực tiếp trong code backend PHP [`models/Showtime.php`](../../models/Showtime.php) ở cả 2 hàm:
  - `Showtime::getAll()`: Lấy toàn bộ lịch chiếu hiển thị trên trang chủ và danh sách lịch chiếu.
  - `Showtime::getByMovieId($maPhim)`: Lọc lịch chiếu theo từng bộ phim cụ thể tại trang chi tiết phim.

#### 🔹 `VW_ThongTinDatVe` ([`SQL_VM_02.sql`](./SQL_VM_02.sql))
- **Mục đích:** Khung nhìn tổng hợp dữ liệu đơn đặt vé từ 8 bảng (`DAT_VE`, `KHACH_HANG`, `CHI_TIET_DAT_VE`, `GHE`, `PHONG_CHIEU`, `RAP`, `PHIM`, `LOAI_VE`).
- **Ứng dụng thực tế:** Tích hợp trong [`models/Booking.php`](../../models/Booking.php):
  - `Booking::getAllBookings()`: Hiển thị danh sách vé cho Admin và Nhân viên quản lý.
  - `Booking::getByCustomerId($id)`: Hiển thị trang "Lịch sử đặt vé" riêng cho từng khách hàng.
  - `Booking::countBookings()`: Đếm tổng số đơn đặt vé cho Dashboard.

---

### 2. FUNCTION (Hàm người dùng định nghĩa)

#### 🔹 `FN_TinhTienVe` ([`SQL_FN_01.sql`](./SQL_FN_01.sql))
- **Tham số:** `@MaLoaiVe INT, @MaLoaiGhe INT` $\rightarrow$ Trả về: `DECIMAL(18,2)`.
- **Công thức:** `Tiền vé = Giá vé cơ bản hiện hành + Phụ thu loại ghế`.
  - Tự động tra cứu `GiaVeCoBan` trong bảng `GIA_VE` theo ngày hiện tại (`BETWEEN NgayApDung AND NgayKetThuc`).
  - Tự động tra cứu `PhuThu` trong bảng `LOAI_GHE` (Ghế VIP +20k, Ghế Đôi +40k).
- **Ứng dụng thực tế:** Được gọi trực tiếp trong Stored Procedure [`SP_T01_DatVe`](../04_transactions/SQL_T01_2.sql) ở Bước 10 (tính tổng tiền đơn vé) và Bước 14 (ghi đơn giá từng vé vào `CHI_TIET_DAT_VE`).

#### 🔹 `FN_TinhTongTienDatVe` ([`SQL_FN_02.sql`](./SQL_FN_02.sql))
- **Tham số:** `@MaDatVe INT` $\rightarrow$ Trả về: `DECIMAL(18,2)`.
- **Công thức:** `SUM(GiaTaiThoiDiemDat)` của toàn bộ các vé thuộc đơn `@MaDatVe`.
- **Ứng dụng thực tế:**
  - Tái sử dụng trong Trigger `TRG_CapNhatTongTien` để tính giá trị trước khi áp dụng chiết khấu khuyến mãi.
  - Tích hợp vào hàm `Booking::calculateTicketTotal($maDatVe)` trong [`models/Booking.php`](../../models/Booking.php) để hiển thị chi tiết tiền vé gốc trên hóa đơn thanh toán [`booking-success.php`](../../views/customer/booking-success.php).

---

### 3. TRIGGER (Bộ khởi hoạt tự động)

#### 🔹 `TRG_CapNhatTrangThaiGhe` ([`SQL_TRG_01.sql`](./SQL_TRG_01.sql))
- **Sự kiện:** `AFTER INSERT` trên bảng `CHI_TIET_DAT_VE`.
- **Nhiệm vụ:** Tự động bắt cặp `(MaSuatChieu, MaGhe)` từ bảng ảo `inserted` và cập nhật trường `TrangThaiDat = N'Ghế đã đặt'` trong bảng `GHE_SUATCHIEU`.
- **Ý nghĩa:** Bảo đảm tính toàn vẹn cấp CSDL, tránh tình trạng xuất chi tiết vé mà ghế vẫn báo 'Trống'.

#### 🔹 `TRG_CapNhatTongTien` ([`SQL_TRG_02.sql`](./SQL_TRG_02.sql))
- **Sự kiện:** `AFTER INSERT, UPDATE, DELETE` trên bảng `CHI_TIET_DAT_VE`.
- **Nhiệm vụ:** Tự động tính lại và cập nhật `DAT_VE.TongTien` cho mọi đơn đặt vé bị tác động bằng cách gọi Function `dbo.FN_TinhTongTienDatVe(MaDatVe)` kết hợp với phần trăm giảm giá của chương trình `KHUYEN_MAI`.
- **Ý nghĩa:** Dù có thêm vé, đổi vé hay xóa bớt vé, tổng tiền của đơn hàng luôn luôn được CSDL tự động tính toán lại chuẩn xác 100%.

---

## 🚀 HƯỚNG DẪN THI CÔNG CHO THÀNH VIÊN MỚI / MÁY KHÁC

> [!IMPORTANT]
> **THỨ TỰ CHẠY BẮT BUỘC:** Do Trigger `TRG_CapNhatTongTien` gọi Function `FN_TinhTongTienDatVe`, bạn cần chạy theo đúng thứ tự 3 nhóm dưới đây để không bị lỗi thiếu phụ thuộc:

### Các bước thực hiện:
1. Mở phần mềm **SSMS** trên máy của bạn và mở lần lượt các file:
2. **Bước 3.1 — Tạo View:**
   - Mở [`SQL_VM_01.sql`](./SQL_VM_01.sql) $\rightarrow$ Bấm **Execute (F5)**.
   - Mở [`SQL_VM_02.sql`](./SQL_VM_02.sql) $\rightarrow$ Bấm **Execute (F5)**.
3. **Bước 3.2 — Tạo Function:**
   - Mở [`SQL_FN_01.sql`](./SQL_FN_01.sql) $\rightarrow$ Bấm **Execute (F5)**.
   - Mở [`SQL_FN_02.sql`](./SQL_FN_02.sql) $\rightarrow$ Bấm **Execute (F5)**.
4. **Bước 3.3 — Tạo Trigger:**
   - Mở [`SQL_TRG_01.sql`](./SQL_TRG_01.sql) $\rightarrow$ Bấm **Execute (F5)**.
   - Mở [`SQL_TRG_02.sql`](./SQL_TRG_02.sql) $\rightarrow$ Bấm **Execute (F5)**.
5. Mỗi file khi chạy xong đều phải hiện thông báo:
   ```text
   Commands completed successfully.
   ```
6. **Bước kế tiếp:** Chuyển sang thư mục `database/04_transactions/` để cài đặt 5 Stored Procedure.

# THƯ MỤC 01_SCHEMA — THIẾT KẾ CƠ SỞ DỮ LIỆU (BASELINE v0.2)

Thư mục này chứa file script DDL khởi tạo toàn bộ cấu trúc CSDL quan hệ cho hệ thống **Quản Lý Rạp Chiếu Phim (QL_RAP_CHIEU_PHIM)** trên nền tảng **Microsoft SQL Server**.

---

## 📁 TỆP TIN TRONG THƯ MỤC

| Tên File | Chức năng chính | Trạng thái |
| :--- | :--- | :---: |
| [`SQL_v.0.2.sql`](./SQL_v.0.2.sql) | Tạo CSDL, 17 Bảng dữ liệu, Khóa chính, Khóa ngoại, Ràng buộc và Chỉ mục (Indexes) | ✅ Hoàn chỉnh |

---

## 🏗️ TỔNG QUAN KIẾN TRÚC DỮ LIỆU (17 TABLES — 19 RELATIONSHIPS)

Hệ thống được thiết kế chuẩn hóa theo dạng chuẩn 3 (3NF), chia làm **6 phân hệ nghiệp vụ logic**:

```text
QL_RAP_CHIEU_PHIM
├── 1. CỤM RẠP & PHÒNG CHIẾU
│   ├── RAP                      # Danh sách các cụm rạp HiunxStar
│   ├── PHONG_CHIEU              # Các phòng chiếu thuộc rạp
│   ├── LOAI_GHE                 # Phân loại ghế: Thường, VIP, Đôi (Sweetbox) kèm Phụ thu
│   ├── GHE                      # Danh sách ghế vật lý cố định theo phòng (Hàng, Số ghế)
│   └── GHE_SUATCHIEU            # Thực thể yếu / Khóa chính kép: Trạng thái ghế theo từng suất
│
├── 2. CỤM PHIM & LỊCH CHIẾU
│   ├── PHIM                     # Danh mục phim, đạo diễn, độ tuổi, thời lượng
│   └── SUAT_CHIEU               # Lịch chiếu (Phim nào chiếu ở Phòng nào, Ngày giờ nào)
│
├── 3. CỤM KHÁCH HÀNG & PHÂN QUYỀN
│   ├── KHACH_HANG               # Hồ sơ khách hàng, số điện thoại, điểm tích lũy
│   ├── NHAN_VIEN                # Danh sách nhân viên, chức vụ, rạp làm việc
│   ├── ROLE                     # 3 nhóm quyền: CUSTOMER, STAFF, ADMIN
│   └── TAI_KHOAN                # Đăng nhập, mật khẩu mã hóa Hash (Bcrypt), liên kết Role
│
├── 4. CỤM VÉ & GIÁ VÉ
│   ├── LOAI_VE                  # Phân loại vé: Người lớn, Học sinh/Sinh viên, Trẻ em
│   ├── GIA_VE                   # Giá vé cơ bản theo loại vé và khoảng thời gian áp dụng
│   └── KHUYEN_MAI               # Chương trình giảm giá (% giảm, ngày bắt đầu - kết thúc)
│
└── 5. CỤM ĐẶT VÉ & THANH TOÁN
    ├── DAT_VE                   # Đơn đặt vé tổng (Khách hàng, Khuyến mãi, Nhân viên, Tổng tiền)
    ├── CHI_TIET_DAT_VE          # Chi tiết từng vé: Mã ghế, Suất chiếu, Loại vé, Giá thời điểm đặt
    └── THANH_TOAN               # Nhật ký giao dịch: Tiền mặt, Thẻ, Chuyển khoản, Trạng thái
```

---

## 🔑 ĐẶC ĐIỂM KỸ THUẬT NỔI BẬT

1. **Khóa chính kép & Khóa ngoại kép (Composite Keys):**
   - Bảng `GHE_SUATCHIEU`: Khóa chính là cặp `(MaSuatChieu, MaGhe)`. Đảm bảo mỗi ghế trong một suất chiếu chỉ có đúng 1 trạng thái duy nhất.
   - Bảng `CHI_TIET_DAT_VE`: Tham chiếu đồng thời cặp `(MaSuatChieu, MaGhe)` từ bảng `GHE_SUATCHIEU` để đảm bảo không bao giờ xuất vé cho ghế không thuộc suất chiếu tương ứng.

2. **Chỉ mục tăng tốc độ truy vấn (Non-Clustered Indexes):**
   - Đã đánh Index trên toàn bộ các cột Khóa ngoại (`IX_GHE_MaPhong`, `IX_SUAT_CHIEU_MaPhim`, `IX_DAT_VE_MaKhachHang`,...).
   - Đánh Index trên cột tìm kiếm thường xuyên: `IX_SUAT_CHIEU_NgayChieu`, `IX_GIA_VE_MaLoaiVe`.

3. **Ràng buộc toàn vẹn dữ liệu (Integrity Constraints):**
   - Các trường cờ trạng thái (`TrangThaiDat`, `TrangThaiPhim`, `TrangThaiSuatChieu`) đều được chuẩn hóa giá trị chuỗi tiếng Việt rõ ràng.
   - Kiểm tra ràng buộc duy nhất (`UNIQUE`) trên `TenDangNhap`, `SoDienThoai`.

---

## 🚀 HƯỚNG DẪN THI CÔNG CHO THÀNH VIÊN MỚI / MÁY KHÁC

> [!NOTE]
> Đây là bước **ĐẦU TIÊN (BƯỚC 1)** khi thiết lập dự án trên máy cá nhân của bạn.

### Yêu cầu môi trường máy cá nhân:
- Đã cài đặt **Microsoft SQL Server** (bản 2017, 2019, 2022 hoặc SQL Server Express).
- Đã cài đặt công cụ quản lý: **SQL Server Management Studio (SSMS)** hoặc **Azure Data Studio**.

### Các bước thực hiện:
1. Mở phần mềm **SSMS** trên máy của bạn.
2. Kết nối (Connect) vào SQL Server Instance của máy bạn:
   - Server name thông thường là: `localhost`, `.\SQLEXPRESS`, `.` hoặc tên máy của bạn.
   - Chọn kiểu đăng nhập: *Windows Authentication* hoặc *SQL Server Authentication (sa)*.
3. Kéo thả hoặc vào `File` $\rightarrow$ `Open` $\rightarrow$ `File...` chọn file:
   ```text
   database/01_schema/SQL_v.0.2.sql
   ```
4. Bấm nút **Execute** (hoặc nhấn phím **F5** trên bàn phím).
   - *Lưu ý:* File đã được viết sẵn câu lệnh tự động kiểm tra `IF DB_ID(...) IS NULL CREATE DATABASE` và `USE QL_RAP_CHIEU_PHIM;`, bạn không cần tự tạo database trước.
5. Quan sát thanh trạng thái phía dưới hiển thị:
   ```text
   Commands completed successfully.
   ```
   👉 Database `QL_RAP_CHIEU_PHIM` và toàn bộ 17 bảng đã được tạo thành công!
6. **Bước kế tiếp:** Chuyển sang thư mục `database/02_data/` để nạp dữ liệu mẫu vào các bảng.

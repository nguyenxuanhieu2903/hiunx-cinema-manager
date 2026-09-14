# THƯ MỤC 02_DATA — DỮ LIỆU KHỞI TẠO (SEED DATA v0.2)

Thư mục này chứa file script DML nạp dữ liệu mẫu hoàn chỉnh, nhất quán và thực tế cho toàn bộ hệ thống **Quản Lý Rạp Chiếu Phim**.

---

## 📁 TỆP TIN TRONG THƯ MỤC

| Tên File | Chức năng chính | Trạng thái |
| :--- | :--- | :---: |
| [`INSERT_v0.2_final.sql`](./INSERT_v0.2_final.sql) | Nạp toàn bộ dữ liệu mẫu (17 bảng, 1.500+ dòng lệnh) chuẩn quan hệ | ✅ Hoàn chỉnh |

---

## 📊 THỐNG KÊ QUY MÔ BỘ DỮ LIỆU MẪU

Dữ liệu được tạo công phu với đầy đủ bối cảnh thực tế của hệ thống rạp HiunxStar tại TP.HCM (Năm 2026):

| STT | Bảng dữ liệu | Số lượng bản ghi | Mô tả chi tiết dữ liệu mẫu |
| :---: | :--- | :---: | :--- |
| 1 | `ROLE` | **3** | Phân quyền: `CUSTOMER`, `STAFF`, `ADMIN` |
| 2 | `RAP` | **3** | 3 cụm rạp: HiunxStar Nguyễn Trãi, Quốc Thanh, Hai Bà Trưng |
| 3 | `LOAI_GHE` | **4** | Ghế Thường (0đ), VIP (+20k), Đôi (+40k), Deluxe (+30k) |
| 4 | `PHONG_CHIEU` | **9** | 9 phòng chiếu (mỗi rạp 3 phòng: 2D, 3D, VIP) |
| 5 | `GHE` | **180** | 180 ghế vật lý (20 ghế/phòng: Hàng A, B, C, D) |
| 6 | `PHIM` | **10** | 10 phim chiếu rạp thịnh hành 2026 kèm trailer, mô tả, độ tuổi |
| 7 | `SUAT_CHIEU` | **30** | 30 ca chiếu trải đều các ngày từ 10/09 đến 13/09/2026 |
| 8 | `GHE_SUATCHIEU` | **600** | 600 dòng trạng thái ghế theo từng suất chiếu (Trống / Đã đặt / Đang giữ) |
| 9 | `LOAI_VE` | **4** | Vé Người lớn, Học sinh/Sinh viên, Trẻ em, Thành viên |
| 10 | `GIA_VE` | **4** | Mức giá niêm yết áp dụng trong năm 2026 (từ 45.000đ đến 100.000đ) |
| 11 | `KHUYEN_MAI` | **5** | 5 mức giảm giá: 10%, 15%, 20%, 25%, 30% |
| 12 | `NHAN_VIEN` | **10** | Quản lý rạp, Thu ngân, Soát vé, Kỹ thuật viên |
| 13 | `TAI_KHOAN` | **16** | Tài khoản Admin, Nhân viên và Thành viên (Mật khẩu băm Bcrypt chuẩn PHP) |
| 14 | `KHACH_HANG` | **30** | Hồ sơ khách hàng, số điện thoại, điểm tích lũy thành viên |
| 15 | `DAT_VE` | **20** | 20 đơn đặt vé mẫu với đa dạng trạng thái (Đã thanh toán, Chờ thanh toán, Đã hủy) |
| 16 | `CHI_TIET_DAT_VE`| **40** | 40 vé chi tiết (mỗi đơn 2 ghế) tính đúng đơn giá và phụ thu |
| 17 | `THANH_TOAN` | **16** | 16 giao dịch thanh toán (Tiền mặt, Thẻ ATM/Visa, Ví điện tử Momo/ZaloPay) |

---

## 🛡️ NGUYÊN TẮC THI CÔNG & BẢO ĐẢM TOÀN VẸN (INTEGRITY)

1. **Thứ tự nạp dữ liệu (Topological Sort):**
   - Nạp các bảng độc lập (không chứa khóa ngoại) trước: `ROLE`, `RAP`, `LOAI_GHE`, `PHIM`, `LOAI_VE`, `KHUYEN_MAI`.
   - Nạp các bảng phụ thuộc cấp 1: `PHONG_CHIEU`, `GIA_VE`, `NHAN_VIEN`, `KHACH_HANG`.
   - Nạp các bảng phụ thuộc cấp 2: `GHE`, `SUAT_CHIEU`, `TAI_KHOAN`.
   - Nạp các bảng giao dịch liên kết: `GHE_SUATCHIEU`, `DAT_VE`, `CHI_TIET_DAT_VE`, `THANH_TOAN`.
   => Không bao giờ gặp lỗi xung đột khóa ngoại (`Foreign Key Constraint Violation`).

2. **Tài khoản đăng nhập sẵn có để kiểm thử Web (Chuẩn theo file INSERT):**
   - **Quản trị viên (Admin):** 
   Username: `admin` | Password: `123456#`
   - **Nhân viên (Staff):** 
   Username: `staff01` (hoặc `staff02` $\rightarrow$ `staff05`) | Password: `123456@`
   - **Khách hàng (Customer):** 
   Username: `customer01` (hoặc `customer02` $\rightarrow$ `customer10`) | Password: `123456!`

---

## 🚀 HƯỚNG DẪN THI CÔNG CHO THÀNH VIÊN MỚI / MÁY KHÁC

> [!IMPORTANT]
> **ĐIỀU KIỆN TIÊN QUYẾT:** Bạn bắt buộc phải chạy xong file `01_schema/SQL_v.0.2.sql` trước khi thực hiện bước này.

### Các bước thực hiện:
1. Mở phần mềm **SSMS** đã kết nối vào SQL Server trên máy của bạn.
2. Mở file:
   ```text
   database/02_data/INSERT_v0.2_final.sql
   ```
3. Đảm bảo ô chọn Database ở thanh công cụ góc trên bên trái đang chọn là `QL_RAP_CHIEU_PHIM` (hoặc yên tâm vì đầu file đã có sẵn dòng `USE QL_RAP_CHIEU_PHIM; GO`).
4. Bấm nút **Execute** (hoặc phím tắt **F5**).
5. Quá trình chạy sẽ mất khoảng 1–2 giây. Khi hoàn tất, bảng thông báo kết quả phía dưới sẽ in ra bảng tổng kết đếm số lượng dòng của từng bảng:
   ```text
   ROLE             3
   RAP              3
   PHONG_CHIEU      9
   ...
   THANH_TOAN       16
   ```
   👉 Khi thấy đủ 17 bảng đều có dữ liệu thì quá trình nạp dữ liệu đã thành công 100%!
6. **Bước kế tiếp:** Chuyển sang thư mục `database/03_objects/` để tạo View, Function và Trigger.

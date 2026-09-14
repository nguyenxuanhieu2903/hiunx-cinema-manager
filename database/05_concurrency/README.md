# HƯỚNG DẪN THỰC HÀNH & BÁO CÁO 4 BÀI TOÁN TƯƠNG TRANH (CONCURRENCY)

Thư mục này chứa toàn bộ kịch bản thực nghiệm, kiểm thử và khắc phục 4 bài toán tương tranh kinh điển trong Hệ Quản Trị Cơ Sở Dữ Liệu SQL Server cho đồ án **Quản Lý Rạp Chiếu Phim (QL_RAP_CHIEU_PHIM)**.

---

## 📁 CẤU TRÚC THƯ MỤC

```text
database/05_concurrency/
├── LOST_UPDATE/              # 1. Mất cập nhật (Đặt cùng một ghế)
│   ├── 01_Setup_LostUpdate.sql
│   ├── T1_Unsafe_LostUpdate.sql
│   ├── T2_Unsafe_LostUpdate.sql
│   ├── T1_Fix_LostUpdate.sql
│   └── T2_Fix_LostUpdate.sql
│
├── DIRTY_READ/               # 2. Đọc dữ liệu rác (Thanh toán vé)
│   ├── 01_Setup_DirtyRead.sql
│   ├── T1_Unsafe_DirtyRead.sql
│   ├── T2_Unsafe_DirtyRead.sql
│   └── T2_Fix_DirtyRead.sql
│
├── NON-REPEATABLE_READ/      # 3. Đọc không lặp lại (Thay đổi giá vé)
│   ├── 01_Setup_NonRepeatableRead.sql
│   ├── T1_Unsafe_NonRepeatableRead.sql
│   ├── T2_Unsafe_NonRepeatableRead.sql
│   ├── T1_Fix_NonRepeatableRead.sql
│   └── T2_Fix_NonRepeatableRead.sql
│
└── PHANTOM_READ/             # 4. Bóng ma dữ liệu (Thêm suất chiếu)
    ├── 01_Setup_PhantomRead.sql
    ├── T1_Unsafe_PhantomRead.sql
    ├── T2_Unsafe_PhantomRead.sql
    ├── T1_Fix_PhantomRead.sql
    └── T2_Fix_PhantomRead.sql
```

---

## 🛠️ HƯỚNG DẪN THAO TÁC DEMO TRÊN SSMS (SQL SERVER MANAGEMENT STUDIO)

Mỗi kịch bản tương tranh đều cần mở **2 Cửa sổ Query riêng biệt** trong SSMS để mô phỏng 2 Session người dùng đồng thời:
- **Cửa sổ 1 (Session 1 - T1)**: Khách hàng / Tiến trình 1.
- **Cửa sổ 2 (Session 2 - T2)**: Khách hàng / Quản trị viên 2.

### 1. LOST UPDATE (Bảng: `GHE_SUATCHIEU`)
- **Tình huống:** Khách A và Khách B cùng muốn đặt Ghế `10103` của Suất `10001`.
- **Demo Gặp lỗi (Unsafe):**
  1. Chạy `01_Setup_LostUpdate.sql` để reset ghế về `Trống`.
  2. Mở `T1_Unsafe_LostUpdate.sql` bên Cửa sổ 1 -> Bấm **F5**.
  3. Ngay lập tức mở `T2_Unsafe_LostUpdate.sql` bên Cửa sổ 2 -> Bấm **F5**.
  4. **Kết quả:** T2 commit trước (`Đang giữ`), sau đó T1 commit (`Đã đặt`) ghi đè lên T2 làm mất dữ liệu của Khách B.
- **Demo Khắc phục (Fix):**
  1. Chạy lại `01_Setup_LostUpdate.sql`.
  2. Chạy `T1_Fix_LostUpdate.sql` (Cửa sổ 1) với khóa `WITH (UPDLOCK, HOLDLOCK)`.
  3. Chạy `T2_Fix_LostUpdate.sql` (Cửa sổ 2) -> T2 bị **CHẶN (BLOCKED)** cho đến khi T1 xong. Sau đó T2 đọc lại thấy ghế đã có người đặt và tự hủy.

---

### 2. DIRTY READ (Bảng: `DAT_VE`)
- **Tình huống:** Đơn vé `40016` đang thanh toán nhưng cổng ngân hàng bị lỗi nên bị `ROLLBACK`.
- **Demo Gặp lỗi (Unsafe):**
  1. Chạy `01_Setup_DirtyRead.sql` để đưa đơn vé về `Chờ thanh toán`.
  2. Mở `T1_Unsafe_DirtyRead.sql` (Cửa sổ 1) -> Bấm **F5** (T1 sửa thành `Đã thanh toán` nhưng chưa commit, delay 10s rồi Rollback).
  3. Mở `T2_Unsafe_DirtyRead.sql` (Cửa sổ 2) với `READ UNCOMMITTED` -> Bấm **F5**.
  4. **Kết quả:** T2 đọc được trạng thái `Đã thanh toán` (dữ liệu rác) và xuất vé nhầm cho khách trước khi T1 bị Rollback.
- **Demo Khắc phục (Fix):**
  1. Chạy `T1_Unsafe_DirtyRead.sql` (Cửa sổ 1).
  2. Chạy `T2_Fix_DirtyRead.sql` (Cửa sổ 2) với `READ COMMITTED` -> T2 bị chặn chờ đến khi T1 Rollback xong mới đọc -> Đọc đúng trạng thái thực tế `Chờ thanh toán`.

---

### 3. NON-REPEATABLE READ (Bảng: `GIA_VE`)
- **Tình huống:** Khách đang xem giá vé `45.000 VNĐ` thì Admin cập nhật tăng giá lên `65.000 VNĐ`.
- **Demo Gặp lỗi (Unsafe):**
  1. Chạy `01_Setup_NonRepeatableRead.sql` để đưa giá vé Loại 1 về `45.000 VNĐ`.
  2. Mở `T1_Unsafe_NonRepeatableRead.sql` (Cửa sổ 1) với `READ COMMITTED` -> Bấm **F5**.
  3. Mở `T2_Unsafe_NonRepeatableRead.sql` (Cửa sổ 2) -> Bấm **F5** (Admin sửa lên 65.000 và commit ngay).
  4. **Kết quả:** Trong cùng 1 Transaction của T1, lần đọc 1 ra 45.000, lần đọc 2 ra 65.000 (Đọc không lặp lại).
- **Demo Khắc phục (Fix):**
  1. Chạy lại `01_Setup_NonRepeatableRead.sql`.
  2. Chạy `T1_Fix_NonRepeatableRead.sql` (Cửa sổ 1) với `REPEATABLE READ`.
  3. Chạy `T2_Fix_NonRepeatableRead.sql` (Cửa sổ 2) -> Lệnh UPDATE của Admin bị **CHẶN CHỜ** cho đến khi T1 kết thúc giao dịch. Cả 2 lần đọc của T1 đều ra đúng 45.000 VNĐ.

---

### 4. PHANTOM READ (Bảng: `SUAT_CHIEU`)
- **Tình huống:** Khách tra cứu số lượng suất chiếu ngày 12/09/2026, Admin chèn thêm suất chiếu mới vào ngày đó.
- **Demo Gặp lỗi (Unsafe):**
  1. Chạy `01_Setup_PhantomRead.sql` để dọn dẹp suất test.
  2. Mở `T1_Unsafe_PhantomRead.sql` (Cửa sổ 1) với `REPEATABLE READ` -> Bấm **F5**.
  3. Mở `T2_Unsafe_PhantomRead.sql` (Cửa sổ 2) -> Bấm **F5** (Admin INSERT suất 99999).
  4. **Kết quả:** Lần đọc 1 ra 1 suất, lần đọc 2 ra 2 suất (xuất hiện thêm "dòng bóng ma" do `REPEATABLE READ` không khóa được INSERT).
- **Demo Khắc phục (Fix):**
  1. Chạy lại `01_Setup_PhantomRead.sql`.
  2. Chạy `T1_Fix_PhantomRead.sql` (Cửa sổ 1) với `SERIALIZABLE`.
  3. Chạy `T2_Fix_PhantomRead.sql` (Cửa sổ 2) -> Lệnh INSERT của Admin bị **CHẶN CHỜ** bởi khóa phạm vi (Range Lock). T1 đọc 2 lần đều ra đúng 1 suất -> Triệt tiêu hoàn toàn Phantom Read.

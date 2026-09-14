# HƯỚNG DẪN THỰC HÀNH & BÁO CÁO 5 KỊCH BẢN DEADLOCK (KHÓA CHẾT)

Thư mục này chứa đầy đủ kịch bản mô phỏng, phân tích và giải pháp khắc phục cho **5 tình huống Deadlock** trong hệ thống **Quản Lý Rạp Chiếu Phim (QL_RAP_CHIEU_PHIM)**.

---

## 📁 CẤU TRÚC THƯ MỤC

```text
database/06_deadlock/
├── README.md                      ← 📖 Hướng dẫn chi tiết chạy demo & chụp ảnh báo cáo
│
├── 01_2NV_DatVe/                  ← Tình huống 1: 2 nhân viên cùng xử lý đặt vé
│   ├── 01_Setup.sql               # Reset 2 ghế về 'Trống'
│   ├── T1.sql                     # NV1 khóa Ghế 10103 -> đòi Ghế 10104
│   ├── T2.sql                     # NV2 khóa Ghế 10104 -> đòi Ghế 10103
│   └── Fix.sql                    # Khắc phục: ORDER BY MaGhe ASC
│
├── 02_DatVe_ThanhToan/            ← Tình huống 2: Đặt vé ↔ Thanh toán
│   ├── 01_Setup.sql               # Reset đơn 40016 & ghế 20306
│   ├── T1.sql                     # Đặt vé: khóa DAT_VE -> đòi GHE_SUATCHIEU
│   ├── T2.sql                     # Thanh toán: khóa GHE_SUATCHIEU -> đòi DAT_VE
│   └── Fix.sql                    # Khắc phục: Khóa DAT_VE trước & DEADLOCK_PRIORITY HIGH
│
├── 03_HuyVe_DatLai/               ← Tình huống 3: Hủy vé ↔ Đặt vé lại
│   ├── 01_Setup.sql               # Chuẩn bị đơn 40016 có ghế 20306
│   ├── T1.sql                     # Hủy vé: khóa DAT_VE -> đòi GHE_SUATCHIEU
│   ├── T2.sql                     # Đặt lại: khóa GHE_SUATCHIEU -> đòi DAT_VE
│   └── Fix.sql                    # Khắc phục: Đồng bộ thứ tự & Retry logic
│
├── 04_SuatChieu_DatVe/            ← Tình huống 4: Cập nhật suất chiếu ↔ Đặt vé
│   ├── 01_Setup.sql               # Reset giờ chiếu suất 10001 & ghế 10103
│   ├── T1.sql                     # Admin: khóa SUAT_CHIEU -> đòi GHE_SUATCHIEU
│   ├── T2.sql                     # Khách: khóa GHE_SUATCHIEU -> đòi SUAT_CHIEU
│   └── Fix.sql                    # Khắc phục: Bảng cha trước (SUAT_CHIEU -> GHE_SUATCHIEU)
│
└── 05_KhachHang_DatVe/            ← Tình huống 5: Cập nhật khách hàng ↔ Đặt vé
    ├── 01_Setup.sql               # Reset điểm khách 10001 & đơn 40001
    ├── T1.sql                     # Khách: khóa KHACH_HANG -> đòi DAT_VE
    ├── T2.sql                     # NV: khóa DAT_VE -> đòi KHACH_HANG
    └── Fix.sql                    # Khắc phục: Bảng cha trước (KHACH_HANG -> DAT_VE)
```

---

## 🛠️ QUY TRÌNH CHẠY DEMO TỪNG TÌNH HUỐNG TRÊN SSMS

Để tạo ra lỗi Deadlock thực tế, bro mở **2 Cửa sổ Query (Session 1 và Session 2)** trong SSMS và đặt chúng nằm cạnh nhau:

1. **Bước 1 (Chuẩn bị):** Mở file `01_Setup.sql` của tình huống cần demo và ấn **F5**.
2. **Bước 2 (Khởi chạy T1):** Mở file `T1.sql` ở **Cửa sổ 1** và ấn **F5**.
3. **Bước 3 (Khởi chạy T2):** Ngay lập tức mở file `T2.sql` ở **Cửa sổ 2** và ấn **F5** (trong vòng 1–2 giây sau T1).
4. **Bước 4 (Quan sát Deadlock):**
   - Cả 2 cửa sổ đều hiện trạng thái `Executing query...`.
   - Sau khoảng 4-5 giây, thuật toán dò tìm chu trình (**Deadlock Monitor**) của SQL Server sẽ phát hiện vòng lặp phụ thuộc (**Wait-For Graph**).
   - Một trong hai cửa sổ sẽ bị dừng và xuất hiện dòng thông báo lỗi màu đỏ đặc trưng:
     ```text
     Msg 1205, Level 13, State 45, Line ...
     Transaction (Process ID ...) was deadlocked on lock resources with another process 
     and has been chosen as the deadlock victim. Rerun the transaction.
     ```
   - Cửa sổ còn lại sẽ thực thi thành công và báo: `Hoàn tất và COMMIT!`.

---

## 📸 HƯỚNG DẪN BẮT ĐỒ THỊ DEADLOCK GRAPH ĐỂ ĐƯA VÀO BÁO CÁO

Để báo cáo đạt điểm tối đa (A+), thầy cô thường yêu cầu có **hình ảnh sơ đồ Deadlock Graph**:

### Cách 1: Sử dụng Trace Flag 1222 (Đơn giản nhất, in log ra màn hình)
1. Mở một cửa sổ Query mới trong SSMS và chạy:
   ```sql
   DBCC TRACEON (1222, -1); -- Bật ghi nhận chi tiết Deadlock vào SQL Error Log
   ```
2. Chạy kịch bản Deadlock ở trên.
3. Sau khi bị lỗi, xem chi tiết đồ thị bằng lệnh:
   ```sql
   EXEC sp_readerrorlog 0, 1, 'deadlock-list';
   ```

### Cách 2: Sử dụng SQL Server Profiler
1. Mở **SSMS** -> Vào menu **Tools** -> Chọn **SQL Server Profiler**.
2. Kết nối vào Server -> Chọn Template là `TSQL_Locks`.
3. Tại tab **Events Selection**, tick chọn sự kiện:
   - `Locks` -> **Deadlock graph**
   - `Locks` -> **Lock:Deadlock Chain**
4. Bấm **Run**.
5. Sang SSMS chạy kịch bản T1 và T2.
6. Quay lại SQL Server Profiler, một sơ đồ hình tròn/elip biểu diễn 2 tiến trình và 2 ổ khóa chéo nhau sẽ hiển thị trực quan. Bro chụp ảnh sơ đồ này chèn vào file Word báo cáo!

---

## 🛡️ TỔNG HỢP 3 CHIẾN LƯỢC KHẮC PHỤC DEADLOCK TOÀN DIỆN

1. **Chuẩn hóa thứ tự truy xuất tài nguyên (Resource Ordering):**
   - Luôn cập nhật nhiều bản ghi cùng một bảng theo thứ tự khóa chính tăng dần (`ORDER BY MaGhe ASC`).
   - Luôn cập nhật theo quan hệ phân cấp: **Bảng CHA trước -> Bảng CON sau** (`SUAT_CHIEU` -> `GHE_SUATCHIEU`, `KHACH_HANG` -> `DAT_VE`).
2. **Thiết lập mức ưu tiên giao tác (`DEADLOCK_PRIORITY`):**
   - Đặt `SET DEADLOCK_PRIORITY HIGH;` cho các giao tác trọng yếu (như Thanh toán tiền).
   - Đặt `SET DEADLOCK_PRIORITY LOW;` cho các tác vụ nền, phụ.
3. **Cơ chế Retry ở tầng ứng dụng (PHP Backend):**
   - Trong PHP PDO, bọc các lệnh thực thi trong vòng lặp thử lại:
     ```php
     $retries = 3;
     while ($retries > 0) {
         try {
             // Thực thi Stored Procedure
             break;
         } catch (PDOException $e) {
             if ($e->errorInfo[1] == 1205) { // Mã lỗi Deadlock SQL Server
                 $retries--;
                 usleep(500000); // Ngủ 0.5s rồi thử lại
                 continue;
             }
             throw $e;
         }
     }
     ```

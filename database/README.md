# 🎬 HỆ THỐNG CƠ SỞ DỮ LIỆU — HIUNXSTAR (QL_RAP_CHIEU_PHIM)

> **Dự án môn học:** Hệ Quản Trị Cơ Sở Dữ Liệu (SQL Server)  
> **Cơ sở dữ liệu:** `QL_RAP_CHIEU_PHIM`  
> **Quy mô:** 17 Bảng dữ liệu • 19 Ràng buộc khóa ngoại • 02 Views • 02 UDFs • 02 Triggers • 05 Stored Procedures Giao Tác • 04 Kịch bản Tương Tranh • 05 Kịch bản Deadlock

---

## 📑 MỤC LỤC
1. [Tổng Quan Cấu Trúc Thư Mục](#-tổng-quan-cấu-trúc-thư-mục)
2. [Hướng Dẫn Triển Khai CSDL Từ A Đến Z](#-hướng-dẫn-triển-khai-csdl-từ-a-đến-z)
3. [Bảng Tra Cứu Các Đối Tượng CSDL Chính](#-bảng-tra-cứu-các-đối-tượng-csdl-chính)
4. [Kết Nối & Vận Hành Ứng Dụng Web PHP](#-kết-nối--vận-hành-ứng-dụng-web-php)
5. [Tài Liệu Thực Nghiệm Chuyên Sâu](#-tài-liệu-thực-nghiệm-chuyên-sâu)
6. [Xử Lý Sự Cố Thường Gặp (Troubleshooting)](#-xử-lý-sự-cố-thường-gặp-troubleshooting)

---

## 🗂️ TỔNG QUAN CẤU TRÚC THƯ MỤC

Toàn bộ tài nguyên CSDL được phân cấp khoa học theo quy trình công nghệ chuẩn:

```text
database/
│
├── 01_schema/                 👉 BƯỚC 1: Cấu trúc CSDL (DDL)
│   └── SQL_v.0.2.sql          # Tạo Database, 17 Bảng dữ liệu, Khóa chính, Khóa ngoại, Chỉ mục
│
├── 02_data/                   👉 BƯỚC 2: Dữ liệu mẫu chuẩn hóa (DML)
│   └── INSERT_v0.2_final.sql  # Nạp dữ liệu rạp, phòng chiếu, phim, suất chiếu, ghế, người dùng...
│
├── 03_objects/                👉 BƯỚC 3: Đối tượng logic nâng cao
│   ├── README.md              # Thuyết minh chi tiết View, Function, Trigger
│   ├── SQL_VM_01.sql          # VIEW: VW_LichChieuPhim (Tổng hợp lịch chiếu, rạp, phòng)
│   ├── SQL_VM_02.sql          # VIEW: VW_ThongTinDatVe (Chi tiết thông tin đơn đặt vé)
│   ├── SQL_FN_01.sql          # FUNCTION: FN_TinhTienVe (Tính đơn giá vé = Giá gốc + Phụ thu)
│   ├── SQL_FN_02.sql          # FUNCTION: FN_TinhTongTienDatVe (Tính tổng tiền vé đơn hàng)
│   ├── SQL_TRG_01.sql         # TRIGGER: TRG_CapNhatTrangThaiGhe (Tự động chuyển trạng thái ghế đã đặt)
│   └── SQL_TRG_02.sql         # TRIGGER: TRG_CapNhatTongTien (Tự động đồng bộ tổng tiền đơn vé)
│
├── 04_transactions/           👉 BƯỚC 4: Nghiệp vụ giao tác (ACID & Concurrency Control)
│   ├── README.md              # Phân tích thiết kế 5 thủ tục giao tác
│   ├── SQL_T01_2.sql          # PROCEDURE: SP_T01_DatVe (Đặt vé nhiều ghế, giữ chỗ, tính tiền)
│   ├── SQL_T02_2.sql          # PROCEDURE: SP_T02_ThanhToan (Xử lý thanh toán, chốt vé & tích điểm)
│   ├── SQL_T03_2.sql          # PROCEDURE: SP_T03_HuyVe (Hủy đơn & tự động giải phóng ghế trống)
│   ├── SQL_T04_2.sql          # PROCEDURE: SP_T04_TaoSuatChieu (Tạo ca chiếu, chống trùng lịch & nạp ghế)
│   └── SQL_T05_2.sql          # PROCEDURE: SP_T05_DangKyKhachHang (Đăng ký đồng thời Hồ sơ & Tài khoản)
│
├── 05_concurrency/            🔍 KIỂM THỬ: 4 bài toán tương tranh kinh điển
│   ├── README.md              # Hướng dẫn chi tiết chạy thực nghiệm 2 Session
│   ├── LOST_UPDATE/           # Kịch bản 1: Mất cập nhật (Tranh chấp ghế)
│   ├── DIRTY_READ/            # Kịch bản 2: Đọc dữ liệu rác (Hủy giao dịch)
│   ├── NON-REPEATABLE_READ/   # Kịch bản 3: Đọc không lặp lại (Thay đổi giá vé)
│   └── PHANTOM_READ/          # Kịch bản 4: Bóng ma dữ liệu (Chèn thêm suất chiếu)
│
└── 06_deadlock/               🔍 KIỂM THỬ: 5 kịch bản khóa chết & giải pháp
    ├── README.md              # Hướng dẫn tạo Deadlock Graph & phân tích XML Report
    ├── 01_2NV_DatVe/          # Khóa chết giữa 2 nhân viên chọn chéo ghế
    ├── 02_DatVe_ThanhToan/    # Khóa chết giữa luồng Đặt vé và Thanh toán
    ├── 03_HuyVe_DatLai/       # Khóa chết giữa luồng Hủy vé và Đặt vé lại
    ├── 04_SuatChieu_DatVe/    # Khóa chết giữa Cập nhật suất chiếu và Đặt vé
    └── 05_KhachHang_DatVe/    # Khóa chết giữa Cập nhật khách hàng và Đặt vé
```

---

## 🛠️ HƯỚNG DẪN TRIỂN KHAI CSDL TỪ A ĐẾN Z

Dành cho thành viên mới, máy tính khác hoặc thuyết trình trước Giảng viên trên **SQL Server Management Studio (SSMS)**:

### Bước 0: Làm sạch môi trường (Nghi thức Reset an toàn)
Nếu máy bạn đã từng cài database cũ hoặc PHP server đang chạy làm khóa database, mở một tab New Query và chạy:

```sql
USE master;
GO

-- Ngắt mọi kết nối ngoài và xóa CSDL cũ nếu tồn tại
IF DB_ID(N'QL_RAP_CHIEU_PHIM') IS NOT NULL
BEGIN
    ALTER DATABASE QL_RAP_CHIEU_PHIM SET SINGLE_USER WITH ROLLBACK IMMEDIATE;
    DROP DATABASE QL_RAP_CHIEU_PHIM;
END
GO
```

---

### Bước 1: Khởi tạo CSDL & 17 Bảng (`01_schema`)
- Mở file: [`database/01_schema/SQL_v.0.2.sql`](./01_schema/SQL_v.0.2.sql)
- Nhấn **Execute (F5)**.
- **Kết quả:** CSDL `QL_RAP_CHIEU_PHIM` được tạo mới cùng 17 bảng dữ liệu và 19 liên kết khóa ngoại.

---

### Bước 2: Nạp dữ liệu mẫu hoàn chỉnh (`02_data`)
- Mở file: [`database/02_data/INSERT_v0.2_final.sql`](./02_data/INSERT_v0.2_final.sql)
- Nhấn **Execute (F5)**.
- **Kết quả:** Nạp toàn bộ dữ liệu mẫu gồm 3 cụm rạp, 9 phòng chiếu, 180 ghế, 10 bộ phim, 30 suất chiếu, 600 ghế suất chiếu, các gói giá vé, khuyến mãi và tài khoản người dùng.

---

### Bước 3: Nạp Views, Functions & Triggers (`03_objects`)
> [!IMPORTANT]
> **Lưu ý thứ tự:** Cần chạy các file Function trước các file Trigger vì `TRG_CapNhatTongTien` có gọi hàm `FN_TinhTongTienDatVe`.

Mở và bấm **Execute (F5)** lần lượt từng file theo đúng thứ tự sau:
1. [`SQL_VM_01.sql`](./03_objects/SQL_VM_01.sql) $\rightarrow$ Khung nhìn lịch chiếu (`VW_LichChieuPhim`)
2. [`SQL_VM_02.sql`](./03_objects/SQL_VM_02.sql) $\rightarrow$ Khung nhìn chi tiết vé (`VW_ThongTinDatVe`)
3. [`SQL_FN_01.sql`](./03_objects/SQL_FN_01.sql) $\rightarrow$ Hàm tính tiền vé cơ bản + phụ thu (`FN_TinhTienVe`)
4. [`SQL_FN_02.sql`](./03_objects/SQL_FN_02.sql) $\rightarrow$ Hàm tính tổng tiền đơn vé (`FN_TinhTongTienDatVe`)
5. [`SQL_TRG_01.sql`](./03_objects/SQL_TRG_01.sql) $\rightarrow$ Trigger khóa ghế tự động (`TRG_CapNhatTrangThaiGhe`)
6. [`SQL_TRG_02.sql`](./03_objects/SQL_TRG_02.sql) $\rightarrow$ Trigger tự động tính lại tổng tiền đơn (`TRG_CapNhatTongTien`)

---

### Bước 4: Nạp 5 Stored Procedures Giao Tác (`04_transactions`)
Mở và bấm **Execute (F5)** lần lượt 5 file:
1. [`SQL_T01_2.sql`](./04_transactions/SQL_T01_2.sql) $\rightarrow$ Thủ tục đặt vé xem phim (`SP_T01_DatVe`)
2. [`SQL_T02_2.sql`](./04_transactions/SQL_T02_2.sql) $\rightarrow$ Thủ tục thanh toán giao dịch (`SP_T02_ThanhToan`)
3. [`SQL_T03_2.sql`](./04_transactions/SQL_T03_2.sql) $\rightarrow$ Thủ tục hủy vé và nhả ghế (`SP_T03_HuyVe`)
4. [`SQL_T04_2.sql`](./04_transactions/SQL_T04_2.sql) $\rightarrow$ Thủ tục tạo suất chiếu và sinh ghế (`SP_T04_TaoSuatChieu`)
5. [`SQL_T05_2.sql`](./04_transactions/SQL_T05_2.sql) $\rightarrow$ Thủ tục đăng ký tài khoản khách hàng (`SP_T05_DangKyKhachHang`)

---

## 📌 BẢNG TRA CỨU CÁC ĐỐI TƯỢNG CSDL CHÍNH

### 1. Khung nhìn dữ liệu (Views)
| Tên View | Tệp tin | Mục đích nghiệp vụ | Ứng dụng Backend PHP |
| :--- | :--- | :--- | :--- |
| `VW_LichChieuPhim` | [`SQL_VM_01.sql`](./03_objects/SQL_VM_01.sql) | Kết nối 4 bảng hiển thị tổng quan lịch chiếu, rạp, phòng | [`Showtime::getAll()`](../models/Showtime.php), [`Showtime::getByMovieId()`](../models/Showtime.php) |
| `VW_ThongTinDatVe` | [`SQL_VM_02.sql`](./03_objects/SQL_VM_02.sql) | Kết nối 8 bảng hiển thị toàn diện hóa đơn đặt vé | [`Booking::getAllBookings()`](../models/Booking.php), [`Booking::getByCustomerId()`](../models/Booking.php) |

### 2. Hàm người dùng định nghĩa (User-Defined Functions)
| Tên Function | Tệp tin | Tham số | Giá trị trả về |
| :--- | :--- | :--- | :--- |
| `FN_TinhTienVe` | [`SQL_FN_01.sql`](./03_objects/SQL_FN_01.sql) | `@MaLoaiVe INT, @MaLoaiGhe INT` | `DECIMAL(18,2)`: Giá vé cơ bản hiện hành + Phụ thu loại ghế |
| `FN_TinhTongTienDatVe` | [`SQL_FN_02.sql`](./03_objects/SQL_FN_02.sql) | `@MaDatVe INT` | `DECIMAL(18,2)`: Tổng tiền tất cả các vé trong một đơn đặt |

### 3. Bộ khởi hoạt tự động (Triggers)
| Tên Trigger | Tệp tin | Bảng tác động | Hành động |
| :--- | :--- | :--- | :--- |
| `TRG_CapNhatTrangThaiGhe` | [`SQL_TRG_01.sql`](./03_objects/SQL_TRG_01.sql) | `CHI_TIET_DAT_VE` | `AFTER INSERT`: Tự động cập nhật `TrangThaiDat = N'Ghế đã đặt'` trong `GHE_SUATCHIEU`. |
| `TRG_CapNhatTongTien` | [`SQL_TRG_02.sql`](./03_objects/SQL_TRG_02.sql) | `CHI_TIET_DAT_VE` | `AFTER INSERT, UPDATE, DELETE`: Tự động tính toán lại `DAT_VE.TongTien` đã trừ chiết khấu `%` khuyến mãi. |

### 4. Giao tác nghiệp vụ (Stored Procedures)
| Mã | Tên Procedure | Tệp tin | Mô tả & Cơ chế an toàn |
| :---: | :--- | :--- | :--- |
| **T01** | `SP_T01_DatVe` | [`SQL_T01_2.sql`](./04_transactions/SQL_T01_2.sql) | Đặt vé nhiều ghế: Sử dụng `UPDLOCK, HOLDLOCK` chống tranh chấp ghế, tính tổng tiền qua UDF, Rollback toàn bộ nếu có ghế bị trùng. |
| **T02** | `SP_T02_ThanhToan` | [`SQL_T02_2.sql`](./04_transactions/SQL_T02_2.sql) | Chốt thanh toán: Khóa độc quyền đơn vé, cập nhật trạng thái `Đã thanh toán`, ghi lịch sử giao dịch và tích lũy điểm thưởng thành viên. |
| **T03** | `SP_T03_HuyVe` | [`SQL_T03_2.sql`](./04_transactions/SQL_T03_2.sql) | Hủy đơn đặt: Chuyển trạng thái đơn sang `Đã hủy`, đồng thời giải phóng các ghế trong suất chiếu về trạng thái `Trống`. |
| **T04** | `SP_T04_TaoSuatChieu` | [`SQL_T04_2.sql`](./04_transactions/SQL_T04_2.sql) | Quản trị suất chiếu: Kiểm tra chống trùng lịch chiếu trong cùng phòng, tự động nạp toàn bộ ghế vật lý của phòng vào suất chiếu mới. |
| **T05** | `SP_T05_DangKyKhachHang` | [`SQL_T05_2.sql`](./04_transactions/SQL_T05_2.sql) | Đăng ký thành viên: Tạo đồng thời bản ghi trong `KHACH_HANG` và `TAI_KHOAN`, bảo đảm tính toàn vẹn nguyên tử. |

---

## 🌐 KẾT NỐI & VẬN HÀNH ỨNG DỤNG WEB PHP

Sau khi hoàn thành 4 bước khởi tạo CSDL, bạn có thể kết nối ngay với ứng dụng Web:

### 1. Cấu hình kết nối CSDL
Mở tệp [`config/database.php`](../config/database.php) trong thư mục gốc của dự án:
```php
<?php

return [
    'server'   => 'localhost,1433', // Hoặc 'DESKTOP-XXX\SQLEXPRESS'
    'database' => 'QL_RAP_CHIEU_PHIM',
    'username' => 'sa',
    'password' => 'MatKhauCuaBan@',
];
```

### 2. Khởi động Web Server cục bộ
Mở Terminal tại thư mục gốc dự án và chạy:
```bash
php -S localhost:8000 -t public
```

### 3. Trải nghiệm hệ thống
Mở trình duyệt truy cập: **`http://localhost:8000`**

### 4. Danh sách tài khoản kiểm thử sẵn có:
| Phân quyền (Role) | Tên đăng nhập | Mật khẩu | Phạm vi thao tác |
| :--- | :--- | :--- | :--- |
| **Quản trị viên (Admin)** | `admin` | `123456#` | Toàn quyền quản trị phim, rạp, phòng, tạo suất chiếu (`SP_T04`), xem báo cáo |
| **Nhân viên (Staff)** | `staff01` | `123456@` | Bán vé tại quầy, quản lý đơn đặt vé, hỗ trợ thanh toán & hủy vé |
| **Khách hàng (Customer)** | `customer01` | `123456!` | Đặt vé online (`SP_T01`), thanh toán (`SP_T02`), xem lịch sử đặt vé |

---

## 🔬 TÀI LIỆU THỰC NGHIỆM CHUYÊN SÂU

Dành riêng cho phần báo cáo và thực hành nâng cao môn Hệ Quản Trị CSDL:

- 📖 [**Hướng Dẫn Chi Tiết 4 Bài Toán Tương Tranh**](./05_concurrency/README.md):
  - Kịch bản minh họa Lost Update, Dirty Read, Non-Repeatable Read, Phantom Read.
  - Hướng dẫn chia đôi màn hình (Session 1 & Session 2) để chụp ảnh báo cáo minh chứng Unsafe vs Fix.
- 📖 [**Hướng Dẫn Chi Tiết 5 Kịch Bản Khóa Chết (Deadlock)**](./06_deadlock/README.md):
  - Cách kích hoạt cơ chế Deadlock Monitor để SQL Server tự động chọn `Deadlock Victim`.
  - Hướng dẫn truy xuất biểu đồ đồ thị khóa chết (**Deadlock Graph XML**) bằng SQL Profiler hoặc Extended Events.

---

## ❓ XỬ LÝ SỰ CỐ THƯỜNG GẶP (TROUBLESHOOTING)

### 1. Bị gạch đỏ IntelliSense hoặc Error List báo lỗi `THROW` trong SSMS:
- **Nguyên nhân:** Bộ nhớ đệm (Cache) của trình soạn thảo SSMS chưa quét lại cơ sở dữ liệu sau khi tạo mới đối tượng.
- **Khắc phục:** Bấm tổ hợp phím **`Ctrl + Shift + R`** (hoặc vào menu `Edit` $\rightarrow$ `IntelliSense` $\rightarrow$ `Refresh Local Cache`). Toàn bộ gạch đỏ sẽ biến mất ngay lập tức.

### 2. Lỗi `Cannot drop database because it is currently in use`:
- **Nguyên nhân:** Server PHP (`php -S`) hoặc một cửa sổ Query khác đang giữ kết nối (Connection Pool) tới CSDL.
- **Khắc phục:** Chạy lệnh ở [Bước 0](#bước-0-làm-sạch-môi-trường-nghi-thức-reset-an-toàn) kèm `SET SINGLE_USER WITH ROLLBACK IMMEDIATE` để cưỡng chế đóng kết nối trước khi Drop.

### 3. Lỗi `could not find driver` khi chạy PHP:
- **Nguyên nhân:** PHP trên máy tính của bạn chưa kích hoạt 2 extension `php_pdo_sqlsrv` và `php_sqlsrv`.
- **Khắc phục:** Tải bản driver tương ứng với phiên bản PHP từ Microsoft, sao chép vào thư mục `ext/` và kích hoạt trong file `php.ini`.

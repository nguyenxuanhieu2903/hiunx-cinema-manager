# 🎬 HIUNXSTAR — HỆ THỐNG QUẢN LÝ & ĐẶT VÉ XEM PHIM TRỰC TUYẾN
> **Đồ Án Chuyên Sâu:** Hệ Quản Trị Cơ Sở Dữ Liệu (Microsoft SQL Server) & Lập Trình Ứng Dụng Web (PHP Pure MVC)  
> **Cơ sở dữ liệu:** `QL_RAP_CHIEU_PHIM` | **Phiên bản:** Baseline v0.2 Final  
> **Đặc tả học thuật:** Chuẩn hóa 3NF • Giao tác ACID • Two-Phase Locking (2PL) • Concurrency & Deadlock Lab • Pure MVC 3-Tier

<br>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2%20Pure%20MVC-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2 Pure MVC" />
  <img src="https://img.shields.io/badge/SQL%20Server-2019%20%2F%202022-CC292B?style=for-the-badge&logo=microsoftsqlserver&logoColor=white" alt="MS SQL Server" />
  <img src="https://img.shields.io/badge/Database-QL__RAP__CHIEU__PHIM-0078D4?style=for-the-badge&logo=databricks&logoColor=white" alt="Database" />
  <img src="https://img.shields.io/badge/Integrity-3NF%20%7C%20ACID%20Compliant-00C9A7?style=for-the-badge&logo=auth0&logoColor=white" alt="Integrity" />
  <img src="https://img.shields.io/badge/Locking-UPDLOCK%20%7C%20HOLDLOCK-FFB703?style=for-the-badge&logo=semaphoreci&logoColor=black" alt="Locking" />
  <img src="https://img.shields.io/badge/Security-PDO%20Prepared%20%7C%20RBAC-06D6A0?style=for-the-badge&logo=fastapi&logoColor=white" alt="Security" />
</p>

<br>

```ini
[ĐẶC TẢ THÔNG SỐ KỸ THUẬT & HẠ TẦNG HỆ THỐNG (SYSTEM TELEMETRY)]
├─ Tên Cơ Sở Dữ Liệu    : QL_RAP_CHIEU_PHIM (17 Bảng quan hệ • 21 Khóa ngoại • B-Tree Indexes)
├─ Kiến Trúc Ứng Dụng   : 3-Tier Layered Architecture (Browser Client ➔ PHP 8.2 Pure MVC ➔ MS SQL Server)
├─ T-SQL Logic Units    : 05 Stored Procedures (Giao tác ACID) • 02 Views • 02 UDFs • 02 Triggers
├─ Cơ Chế Khóa Giao Tác : Two-Phase Locking (2PL) • Pessimistic Locking WITH (UPDLOCK, HOLDLOCK)
├─ Phòng Thực Nghiệm    : 04 Kịch bản Tương tranh (Concurrency) • 05 Kịch bản Khóa chết (Deadlock Wait-For Graph)
├─ Phòng Thủ Tầng Web   : PDO Prepared Statements (Chống 100% SQL Injection) • Deadlock Jitter Retry
├─ Hệ Thống Phân Quyền  : Role-Based Access Control (RBAC 3 Roles: ADMIN, STAFF, CUSTOMER)
└─ Cổng Dịch Vụ Mạng    : Web Server Port 8000 (PHP Built-in) • Database Port 1433 (SQLSRV)
```

---

## 📑 MỤC LỤC TỔNG QUAN

1. [Tổng Quan Bài Toán & Mục Tiêu Nghiên Cứu](#1-tổng-quan-bài-toán--mục-tiêu-nghiên-cứu)
2. [Kiến Trúc Hệ Thống (3-Tier Layered Architecture)](#2-kiến-trúc-hệ-thống-3-tier-layered-architecture)
3. [Thiết Kế & Chuẩn Hóa Cơ Sở Dữ Liệu (3NF & ERD)](#3-thiết-kế--chuẩn-hóa-cơ-sở-dữ-liệu-3nf--erd)
4. [Lập Trình Đối Tượng Cơ Sở Dữ Liệu T-SQL](#4-lập-trình-đối-tượng-cơ-sở-dữ-liệu-t-sql)
5. [Quản Lý Giao Tác ACID & 05 Thủ Tục Nghiệp Vụ](#5-quản-lý-giao-tác-acid--05-thủ-tục-nghiệp-vụ)
6. [Phòng Thực Nghiệm Kiểm Soát Tương Tranh (Concurrency Lab)](#6-phòng-thực-nghiệm-kiểm-soát-tương-tranh-concurrency-lab)
7. [Phòng Thực Nghiệm Phân Tích & Hóa Giải Khóa Chết (Deadlock Lab)](#7-phòng-thực-nghiệm-phân-tích--hóa-giải-khóa-chết-deadlock-lab)
8. [Kiến Trúc Tầng Ứng Dụng Web (PHP Pure MVC & An Ninh)](#8-kiến-trúc-tầng-ứng-dụng-web-php-pure-mvc--an-ninh)
9. [Bảng Ánh Xạ Định Tuyến Toàn Hệ Thống (Routing Matrix)](#9-bảng-ánh-xạ-định-tuyến-toàn-hệ-thống-routing-matrix)
10. [Hướng Dẫn Cài Đặt & Triển Khai Thực Nghiệm](#10-hướng-dẫn-cài-đặt--triển-khai-thực-nghiệm)
11. [Cấu Trúc Thư Mục Mã Nguồn (Directory Tree)](#11-cấu-trúc-thư-mục-mã-nguồn-directory-tree)
12. [Tổng Kết & Đánh Giá Đề Tài](#12-tổng-kết--đánh-giá-đề-tài)

---

## 1. TỔNG QUAN BÀI TOÁN & MỤC TIÊU NGHIÊN CỨU

### 1.1. Bối cảnh thực tiễn và Thách thức kỹ thuật
Hệ thống bán vé xem phim trực tuyến là mô hình thông tin có tính chất giao dịch cao (OLTP - Online Transaction Processing). Điểm nghẽn kỹ thuật lớn nhất xảy ra trong các khung giờ vàng (Flash Sale hoặc mở bán sớm phim bom tấn):
- Hàng trăm người dùng đồng thời truy cập vào cùng một suất chiếu để giữ chỗ trên cùng một ma trận ghế giới hạn.
- Nguy cơ cao xảy ra hiện tượng bán vượt số lượng (**Overbooking**) do tranh chấp tài nguyên (Race Condition).
- Dữ liệu trung gian giữa quá trình chọn ghế, khóa tạm thời, áp dụng mã khuyến mãi và xác nhận thanh toán dễ dẫn đến sai lệch trạng thái tài chính.

### 1.2. Mục tiêu học thuật của đồ án
Đề tài nghiên cứu và xây dựng giải pháp công nghệ toàn diện giải quyết triệt để các bài toán trên thông qua sự kết hợp giữa **Hệ Quản Trị Cơ Sở Dữ Liệu SQL Server** và **Mô hình kiến trúc ứng dụng Web Pure MVC**:
1. **Chuẩn hóa dữ liệu bậc cao:** Thiết kế lược đồ quan hệ đạt **Dạng chuẩn 3 (3NF)**, loại bỏ triệt để dư thừa dữ liệu và triệt tiêu các dị thường (Anomalies) khi thêm, sửa, xóa.
2. **Đảm bảo tính toàn vẹn giao tác (ACID):** Hiện thực hóa toàn bộ logic nghiệp vụ nhạy cảm (đặt vé, thanh toán, hủy vé, lập suất chiếu) bằng **Stored Procedures** được bao bọc trong transaction nguyên tử.
3. **Kiểm soát tương tranh chuyên sâu (Concurrency Control):** Thực nghiệm mô phỏng và đưa ra giải pháp kỹ thuật triệt tiêu 4 hiện tượng tương tranh kinh điển: *Lost Update*, *Dirty Read*, *Non-Repeatable Read*, *Phantom Read*.
4. **Phân tích và hóa giải khóa chết (Deadlock Mitigation):** Tái lập 5 kịch bản Deadlock điển hình, phân tích biểu đồ chu trình chờ (**Wait-For Graph**) và xây dựng cơ chế phòng thủ 2 lớp (Lock Ordering ở SQL Server và Exponential Backoff Jitter Retry ở tầng PHP).
5. **Kỹ thuật phần mềm chuẩn mực:** Xây dựng khung ứng dụng **Pure MVC (Model - View - Controller)** hướng đối tượng trong PHP 8.2 không dùng framework ngoại lai, kết nối cơ sở dữ liệu qua giao thức hướng đối tượng `PDO_SQLSRV` với Prepared Statements và hệ thống phân quyền 3 cấp (RBAC).

---

## 2. KIẾN TRÚC HỆ THỐNG (3-TIER LAYERED ARCHITECTURE)

Hệ thống được tổ chức theo mô hình phân tầng chuẩn mực 3 lớp doanh nghiệp (**3-Tier Enterprise Architecture**):

```mermaid
%%{init: {'theme': 'dark', 'themeVariables': { 'darkMode': true, 'background': '#0f172a', 'primaryColor': '#1e293b', 'edgeLabelBackground':'#1e293b'}}}%%
graph TB
    subgraph Tier1 ["🌐 TẦNG TRÌNH DIỄN (PRESENTATION TIER)"]
        UI_Customer["Khách Hàng (Customer Portal)<br><i>Duyệt phim, Chọn ghế ma trận, Đặt vé trực tuyến</i>"]
        UI_Staff["Nhân Viên Quầy (Staff POS)<br><i>Bán vé tại quầy, Tiếp nhận thanh toán, Hủy vé</i>"]
        UI_Admin["Quản Trị Viên (Admin Console)<br><i>Quản lý Phim, Cụm Rạp, Phòng, Sinh suất chiếu</i>"]
    end

    subgraph Tier2 ["🧠 TẦNG NGHIỆP VỤ ỨNG DỤNG (APPLICATION TIER - PHP 8.2 PURE MVC)"]
        FrontController["Front Controller Gateway<br><code>public/index.php</code>"]
        Router["Bộ Định Tuyến URL RESTful-like<br><code>routes/web.php</code>"]
        AuthGuard["Xác Thực Phiên & Phân Quyền RBAC<br><code>core/Auth.php</code>"]
        
        subgraph Controllers ["🎮 12 Bộ Điều Khiển Nghiệp Vụ (controllers/)"]
            C_Booking["BookingController<br><i>Tích hợp Deadlock Retry & Gọi SP_T01, SP_T03</i>"]
            C_Payment["PaymentController<br><i>Gọi SP_T02_ThanhToan</i>"]
            C_Showtime["ShowtimeController<br><i>Gọi SP_T04_TaoSuatChieu</i>"]
            C_Customer["CustomerController<br><i>Gọi SP_T05_DangKyKhachHang</i>"]
            C_Admin["AdminController<br><i>Điều hành tài nguyên Rạp, Phòng, Ghế</i>"]
            C_Auth["AuthController<br><i>Đăng nhập, Đăng xuất, Lưu session</i>"]
        end

        subgraph Models ["🗃️ 11 Lớp Trừu Tượng Thực Thể Dữ Liệu (models/)"]
            M_Base["Core Model & PDO Singleton<br><code>core/Model.php</code> • <code>core/Database.php</code>"]
            M_Entities["Domain Models: <code>Booking</code>, <code>Showtime</code>, <code>Movie</code>, <code>Customer</code>, <code>Payment</code>, <code>Seat</code>..."]
        end
    end

    subgraph Tier3 ["🗄️ TẦNG CƠ SỞ DỮ LIỆU (DATABASE ENGINE - MS SQL SERVER)"]
        subgraph DB_Objects ["⚡ Logic Nghiệp Vụ Nâng Cao (database/03_objects/ & 04_transactions/)"]
            SPs["05 Stored Procedures Giao Tác ACID<br><i>SP_T01, SP_T02, SP_T03, SP_T04, SP_T05</i>"]
            UDFs["02 Scalar UDFs<br><i>FN_TinhTienVe, FN_TinhTongTienDatVe</i>"]
            TRGs["02 Triggers Tự Động Hóa<br><i>TRG_CapNhatTrangThaiGhe, TRG_CapNhatTongTien</i>"]
            VW["02 Views Trừu Tượng Hóa Dữ Liệu<br><i>VW_LichChieuPhim, VW_ThongTinDatVe</i>"]
        end

        subgraph StorageCore ["📊 Lưu Trữ & Toàn Vẹn Dữ Liệu 3NF (database/01_schema/)"]
            RelationalTables["17 Bảng Quan Hệ Chuẩn Hóa 3NF<br><i>19 Khóa Ngoại • Khóa Chính Kép • Ràng Buộc CHECK / UNIQUE</i>"]
            BTreeIndex["Hệ Thống Chỉ Mục B-Tree (Clustered & Non-Clustered Indexes)"]
            ConcurrencyMgr["Bộ Quản Lý Khóa & Tương Tranh (Lock Manager & Deadlock Monitor)"]
        end
    end

    UI_Customer <-->|"HTTP / HTTPS Request"| FrontController
    UI_Staff <-->|"HTTP / HTTPS Request"| FrontController
    UI_Admin <-->|"HTTP / HTTPS Request"| FrontController

    FrontController --> Router
    Router --> AuthGuard
    AuthGuard --> Controllers
    Controllers --> Models
    Models <-->|"Giao thức TCP/IP Port 1433 (PDO_SQLSRV)"| Tier3

    SPs <--> StorageCore
    UDFs <--> StorageCore
    TRGs <--> StorageCore
    VW <--> StorageCore
```

---

## 3. THIẾT KẾ & CHUẨN HÓA CƠ SỞ DỮ LIỆU (3NF & ERD)

### 3.1. Cơ sở lý thuyết chuẩn hóa quan hệ
Lược đồ CSDL `QL_RAP_CHIEU_PHIM` được chuẩn hóa đạt **Dạng chuẩn 3 (3NF)** nhằm đảm bảo tính toàn vẹn:
- **Dạng chuẩn 1 (1NF):** Tất cả các thuộc tính đều chứa các giá trị nguyên tử (Atomic values), không tồn tại nhóm lặp hay thuộc tính đa trị.
- **Dạng chuẩn 2 (2NF):** Đạt 1NF và mọi thuộc tính không khóa đều phụ thuộc hàm đầy đủ vào khóa chính (Triệt tiêu phụ thuộc hàm từng phần trên khóa ghép của bảng `GHE_SUATCHIEU`).
- **Dạng chuẩn 3 (3NF):** Đạt 2NF và không có thuộc tính không khóa nào phụ thuộc bắc cầu vào khóa chính (Tách riêng `LOAI_VE`, `GIA_VE`, `LOAI_GHE`, `PHONG_CHIEU`, `RAP` thành các bảng độc lập).

### 3.2. Danh mục 17 Bảng dữ liệu chuẩn xác (`database/01_schema/SQL_v.0.2.sql`)

| STT | Tên Bảng Quan Hệ | Khóa Chính (PK) | Khóa Ngoại (FK) & Quan Hệ Tham Chiếu | Ý Nghĩa Lưu Trữ Nghiệp Vụ |
| :---: | :--- | :--- | :--- | :--- |
| **1** | `RAP` | `MaRap` (INT) | *Không có* | Quản lý thông tin cụm rạp: Tên rạp, địa chỉ và số hotline. |
| **2** | `PHONG_CHIEU` | `MaPhong` (INT) | `MaRap` $\rightarrow$ `RAP(MaRap)` | Danh mục phòng chiếu trực thuộc từng cụm rạp và tổng số ghế. |
| **3** | `LOAI_GHE` | `MaLoaiGhe` (INT) | *Không có* | Phân cấp ghế: Ghế thường (+0đ), Ghế VIP (+15.000đ), Ghế đôi (+30.000đ). |
| **4** | `GHE` | `MaGhe` (INT) | `MaPhong` $\rightarrow$ `PHONG_CHIEU`, `MaLoaiGhe` $\rightarrow$ `LOAI_GHE` | Vị trí vật lý của ghế trong phòng (`HangGhe`, `SoGhe`, `TrangThaiVatLy`). |
| **5** | `PHIM` | `MaPhim` (INT) | *Không có* | Danh mục phim: Tên phim, thời lượng, đạo diễn, thể loại, ngày phát hành, poster. |
| **6** | `SUAT_CHIEU` | `MaSuatChieu` (INT) | `MaPhim` $\rightarrow$ `PHIM`, `MaPhong` $\rightarrow$ `PHONG_CHIEU` | Lịch chiếu phim: Ngày chiếu, giờ bắt đầu, giờ kết thúc, định dạng (2D/3D). |
| **7** | `GHE_SUATCHIEU` | `(MaSuatChieu, MaGhe)` *(Khóa kép)* | `MaSuatChieu` $\rightarrow$ `SUAT_CHIEU`, `MaGhe` $\rightarrow$ `GHE` | Bảng cầu quản lý trạng thái động: `'Trống'`, `'Đang giữ'`, `'Ghế đã đặt'`. |
| **8** | `KHACH_HANG` | `MaKhachHang` (INT) | *Không có* | Hồ sơ khách hàng thành viên: Họ tên, điện thoại, email, điểm tích lũy. |
| **9** | `LOAI_VE` | `MaLoaiVe` (INT) | *Không có* | Danh mục đối tượng mua vé: 'Vé người lớn', 'Vé sinh viên', 'Vé trẻ em'. |
| **10** | `GIA_VE` | `MaGiaVe` (INT) | `MaLoaiVe` $\rightarrow$ `LOAI_VE(MaLoaiVe)` | Biểu giá vé theo mốc thời gian áp dụng (`GiaVeCoBan`, `NgayApDung`, `NgayKetThuc`). |
| **11** | `KHUYEN_MAI` | `MaKhuyenMai` (INT) | *Không có* | Chương trình ưu đãi: Tên ưu đãi, phần trăm giảm giá (`PhanTramGiam`), hạn dùng. |
| **12** | `NHAN_VIEN` | `MaNhanVien` (INT) | `MaRap` $\rightarrow$ `RAP(MaRap)` | Hồ sơ nhân sự quản lý & thu ngân tại từng chi nhánh cụm rạp. |
| **13** | `DAT_VE` | `MaDatVe` (INT) | `MaKhachHang`, `MaSuatChieu`, `MaKhuyenMai`, `MaNhanVien` | Đơn đặt vé tổng thể: Thời gian đặt, tổng tiền, trạng thái (`'Chờ thanh toán'`, `'Đã thanh toán'`, `'Đã hủy'`). |
| **14** | `CHI_TIET_DAT_VE` | `MaChiTiet` (INT) | `MaDatVe` $\rightarrow$ `DAT_VE`, `(MaSuatChieu, MaGhe)` $\rightarrow$ `GHE_SUATCHIEU`, `MaLoaiVe` $\rightarrow$ `LOAI_VE` | Chi tiết từng ghế trong đơn: Lưu `GiaTaiThoiDiemDat` chốt tại thời điểm mua. |
| **15** | `THANH_TOAN` | `MaThanhToan` (INT) | `MaDatVe` $\rightarrow$ `DAT_VE` *(Khóa duy nhất 1-1)*, `MaNhanVien` $\rightarrow$ `NHAN_VIEN` | Chứng từ thanh toán hóa đơn: Thời gian, số tiền, phương thức, mã giao dịch. |
| **16** | `ROLE` | `MaRole` (INT) | *Không có* | Bảng vai trò người dùng hệ thống: `'ADMIN'`, `'STAFF'`, `'CUSTOMER'`. |
| **17** | `TAI_KHOAN` | `MaTaiKhoan` (INT) | `MaRole` $\rightarrow$ `ROLE`, `MaKhachHang` $\rightarrow$ `KHACH_HANG`, `MaNhanVien` $\rightarrow$ `NHAN_VIEN` | Tài khoản xác thực: Tên đăng nhập (Unique), mật khẩu băm, trạng thái kích hoạt. |

---

### 3.3. Sơ đồ thực thể liên kết (Entity Relationship Diagram - Mermaid ERD)

```mermaid
%%{init: {'theme': 'dark', 'themeVariables': { 'darkMode': true, 'background': '#0f172a'}}}%%
erDiagram
    RAP ||--o{ PHONG_CHIEU : "quản lý"
    RAP ||--o{ NHAN_VIEN : "làm việc tại"
    PHONG_CHIEU ||--o{ GHE : "chứa"
    PHONG_CHIEU ||--o{ SUAT_CHIEU : "diễn ra tại"
    LOAI_GHE ||--o{ GHE : "thuộc phân hạng"
    PHIM ||--o{ SUAT_CHIEU : "được chiếu theo"
    SUAT_CHIEU ||--|{ GHE_SUATCHIEU : "khởi tạo trạng thái"
    GHE ||--|{ GHE_SUATCHIEU : "tham chiếu vị trí"

    KHACH_HANG ||--o{ DAT_VE : "thực hiện đặt"
    SUAT_CHIEU ||--o{ DAT_VE : "áp dụng cho"
    KHUYEN_MAI ||--o{ DAT_VE : "áp dụng mã"
    NHAN_VIEN ||--o{ DAT_VE : "hỗ trợ đặt vé"

    DAT_VE ||--|{ CHI_TIET_DAT_VE : "bao gồm các vé"
    GHE_SUATCHIEU ||--o{ CHI_TIET_DAT_VE : "chi tiết ghế"
    LOAI_VE ||--o{ CHI_TIET_DAT_VE : "loại vé"
    LOAI_VE ||--o{ GIA_VE : "định mức giá"

    DAT_VE ||--|| THANH_TOAN : "hóa đơn thanh toán (1-1)"
    NHAN_VIEN ||--o{ THANH_TOAN : "thu ngân thu tiền"

    ROLE ||--o{ TAI_KHOAN : "phân quyền"
    KHACH_HANG ||--o| TAI_KHOAN : "sở hữu tài khoản"
    NHAN_VIEN ||--o| TAI_KHOAN : "sở hữu tài khoản"

    RAP {
        int MaRap PK
        nvarchar TenRap
        nvarchar DiaChi
        varchar Hotline
    }
    PHONG_CHIEU {
        int MaPhong PK
        int MaRap FK
        nvarchar TenPhong
        int TongSoGhe
    }
    LOAI_GHE {
        int MaLoaiGhe PK
        nvarchar TenLoaiGhe
        decimal PhuThu
    }
    GHE {
        int MaGhe PK
        int MaPhong FK
        int MaLoaiGhe FK
        nvarchar HangGhe
        int SoGhe
        nvarchar TrangThaiVatLy
    }
    PHIM {
        int MaPhim PK
        nvarchar TenPhim
        int ThoiLuong
        nvarchar TheLoai
        date NgayKhoiChieu
        varchar Poster
    }
    SUAT_CHIEU {
        int MaSuatChieu PK
        int MaPhim FK
        int MaPhong FK
        date NgayChieu
        time GioBatDau
        time GioKetThuc
        nvarchar DinhDang
        nvarchar TrangThaiSuatChieu
    }
    GHE_SUATCHIEU {
        int MaSuatChieu PK
        int MaGhe PK
        nvarchar TrangThaiDat
    }
    DAT_VE {
        int MaDatVe PK
        int MaKhachHang FK
        int MaSuatChieu FK
        int MaKhuyenMai FK
        int MaNhanVien FK
        datetime ThoiGianDat
        decimal TongTien
        nvarchar TrangThai
    }
    CHI_TIET_DAT_VE {
        int MaChiTiet PK
        int MaDatVe FK
        int MaSuatChieu FK
        int MaGhe FK
        int MaLoaiVe FK
        decimal GiaTaiThoiDiemDat
    }
    THANH_TOAN {
        int MaThanhToan PK
        int MaDatVe FK
        int MaNhanVien FK
        datetime ThoiGianThanhToan
        decimal SoTien
        nvarchar PhuongThuc
        nvarchar TrangThaiThanhToan
    }
    KHACH_HANG {
        int MaKhachHang PK
        nvarchar HoTen
        varchar SoDienThoai
        varchar Email
        int DiemTichLuy
    }
    NHAN_VIEN {
        int MaNhanVien PK
        int MaRap FK
        nvarchar HoTen
        varchar SoDienThoai
        varchar Email
        nvarchar ChucVu
    }
    LOAI_VE {
        int MaLoaiVe PK
        nvarchar TenLoaiVe
        nvarchar MoTaLoaiVe
    }
    GIA_VE {
        int MaGiaVe PK
        int MaLoaiVe FK
        decimal GiaVeCoBan
        date NgayApDung
        date NgayKetThuc
    }
    KHUYEN_MAI {
        int MaKhuyenMai PK
        nvarchar TenKhuyenMai
        decimal PhanTramGiam
        date NgayBatDau
        date NgayKetThuc
    }
    ROLE {
        int MaRole PK
        nvarchar TenRole
        nvarchar MoTaRole
    }
    TAI_KHOAN {
        int MaTaiKhoan PK
        varchar TenDangNhap UK
        varchar MatKhau
        int MaRole FK
        int MaKhachHang FK
        int MaNhanVien FK
    }
```

---

## 4. LẬP TRÌNH ĐỐI TƯỢNG CƠ SỞ DỮ LIỆU T-SQL

Hệ thống đóng gói các nghiệp vụ tính toán và tổng hợp phức tạp vào các đối tượng CSDL chuyên biệt tại thư mục `database/03_objects/`:

### 4.1. Khung nhìn dữ liệu (Views)
- **`VW_LichChieuPhim`** ([`SQL_VM_01.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/03_objects/SQL_VM_01.sql)):  
  Kết nối 4 bảng (`SUAT_CHIEU`, `PHIM`, `PHONG_CHIEU`, `RAP`) để trích xuất đầy đủ thông tin lịch chiếu, tên phim, phòng, rạp, định dạng và trạng thái. Phục vụ hiển thị trang chủ và danh sách lịch chiếu tại [`Showtime::getAll()`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/models/Showtime.php).
- **`VW_ThongTinDatVe`** ([`SQL_VM_02.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/03_objects/SQL_VM_02.sql)):  
  Kết nối 8 bảng quan hệ trọng yếu để hiển thị thông tin hóa đơn toàn diện: mã vé, thông tin khách hàng, số ghế, hàng ghế, phân loại vé, đơn giá chốt, tên phim, phòng và cụm rạp. Phục vụ tra cứu lịch sử tại [`Booking::getAllBookings()`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/models/Booking.php).

### 4.2. Hàm người dùng định nghĩa (User-Defined Functions - UDFs)
- **`FN_TinhTienVe(@MaLoaiVe INT, @MaLoaiGhe INT)`** ([`SQL_FN_01.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/03_objects/SQL_FN_01.sql)):  
  Scalar Function truy vấn bảng `GIA_VE` theo thời điểm hiện tại và cộng thêm `PhuThu` từ bảng `LOAI_GHE`:
  $$\text{Đơn Giá Vé} = \text{GiaVeCoBan (Hiện hành)} + \text{PhuThu (Loại ghế)}$$
- **`FN_TinhTongTienDatVe(@MaDatVe INT)`** ([`SQL_FN_02.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/03_objects/SQL_FN_02.sql)):  
  Scalar Function tính toán tổng giá trị các vé trong đơn hàng bằng cách tính tổng trường `GiaTaiThoiDiemDat` trong bảng `CHI_TIET_DAT_VE` trước khi trừ chiết khấu khuyến mãi.

### 4.3. Bộ kích hoạt tự động (Triggers)
- **`TRG_CapNhatTrangThaiGhe`** ([`SQL_TRG_01.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/03_objects/SQL_TRG_01.sql)):  
  Trigger loại `AFTER INSERT` kích hoạt trên bảng `CHI_TIET_DAT_VE`. Khi một vé được ghi nhận, trigger tự động cập nhật trạng thái ghế trong `GHE_SUATCHIEU`:
  ```sql
  UPDATE GS
  SET GS.TrangThaiDat = N'Ghế đã đặt'
  FROM GHE_SUATCHIEU GS
  INNER JOIN inserted i ON GS.MaSuatChieu = i.MaSuatChieu AND GS.MaGhe = i.MaGhe;
  ```
- **`TRG_CapNhatTongTien`** ([`SQL_TRG_02.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/03_objects/SQL_TRG_02.sql)):  
  Trigger loại `AFTER INSERT, UPDATE, DELETE` trên `CHI_TIET_DAT_VE`. Đảm bảo tính nhất quán dữ liệu bằng cách tự động gọi hàm `FN_TinhTongTienDatVe`, áp dụng phần trăm giảm giá của `KHUYEN_MAI` và cập nhật trường `DAT_VE.TongTien`.

---

## 5. QUẢN LÝ GIAO TÁC ACID & 05 THỦ TỤC NGHIỆP VỤ

### 5.1. Bốn đặc tính ACID trong hệ thống
- **Atomicity (Nguyên tố):** Quá trình đặt vé gồm nhiều bước (kiểm tra trạng thái ghế, nạp đơn hàng, ghi chi tiết vé, cập nhật trạng thái ghế). Nếu bất kỳ ghế nào phát sinh tranh chấp hoặc lỗi hệ thống, toàn bộ transaction được `ROLLBACK` về trạng thái ban đầu (`XACT_STATE() <> 0`).
- **Consistency (Nhất quán):** Dữ liệu không bao giờ vi phạm ràng buộc toàn vẹn thực thể, miền giá trị và khóa ngoại giữa bảng cha `DAT_VE` và bảng con `CHI_TIET_DAT_VE`.
- **Isolation (Cô lập):** Hai giao tác đồng thời không đọc hoặc ghi đè lên dữ liệu tạm thời chưa hoàn tất của nhau thông qua cơ chế khóa hai pha (2PL).
- **Durability (Bền vững):** Một khi giao dịch nhận thông báo `COMMIT`, dữ liệu đơn vé và thanh toán được lưu trữ vĩnh viễn trong Write-Ahead Log (WAL) của SQL Server.

---

### 5.2. Danh mục 05 Stored Procedures giao tác cốt lõi (`database/04_transactions/`)

| Mã SP | Tên Thủ Tục | File Mã Nguồn | Tham Số Đầu Vào | Mã Lỗi Định Danh (THROW) & Cơ Chế Khóa |
| :---: | :--- | :--- | :--- | :--- |
| **T01** | `SP_T01_DatVe` | [`SQL_T01_2.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/04_transactions/SQL_T01_2.sql) | `@MaDatVe`, `@MaKhachHang`, `@MaSuatChieu`, `@MaLoaiVe`, `@MaKhuyenMai`, `@MaNhanVien`, `@DanhSachMaGhe` | `50001` $\rightarrow$ `50009`. Đặt khóa độc quyền `UPDLOCK, HOLDLOCK` trên `GHE_SUATCHIEU`, nạp bảng tạm `@Ghe`, ghi bản ghi cha/con và kích hoạt 2 Trigger. |
| **T02** | `SP_T02_ThanhToan` | [`SQL_T02_2.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/04_transactions/SQL_T02_2.sql) | `@MaThanhToan`, `@MaDatVe`, `@PhuongThuc`, `@MaGiaoDich` | `50101` $\rightarrow$ `50106`. Khóa `DAT_VE` với `UPDLOCK, HOLDLOCK`, tạo chứng từ `THANH_TOAN`, chốt trạng thái `'Đã thanh toán'`, tự động cộng điểm tích lũy: `+ FLOOR(TongTien / 10000)`. |
| **T03** | `SP_T03_HuyVe` | [`SQL_T03_2.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/04_transactions/SQL_T03_2.sql) | `@MaDatVe` | `50201` $\rightarrow$ `50204`. Khóa đơn vé, kiểm tra thời gian hủy trước giờ chiếu, cập nhật `DAT_VE.TrangThai = N'Đã hủy'`, tự động giải phóng toàn bộ ghế về `N'Trống'`. |
| **T04** | `SP_T04_TaoSuatChieu` | [`SQL_T04_2.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/04_transactions/SQL_T04_2.sql) | `@MaSuatChieu`, `@MaPhim`, `@MaPhong`, `@NgayChieu`, `@GioBatDau`, `@GioKetThuc` | `50401` $\rightarrow$ `50409`. Khóa `SUAT_CHIEU` kiểm tra chống trùng ca chiếu trong cùng phòng; tự động quét bảng `GHE` để sinh toàn bộ ma trận ghế vào `GHE_SUATCHIEU`. |
| **T05** | `SP_T05_DangKyKhachHang` | [`SQL_T05_2.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/04_transactions/SQL_T05_2.sql) | `@MaKhachHang`, `@HoTen`, `@SoDienThoai`, `@Email`, `@MaTaiKhoan`, `@TenDangNhap`, `@MatKhauHash` | `50501` $\rightarrow$ `50506`. Giao tác 2 pha nguyên tử: Thêm hồ sơ vào `KHACH_HANG` và khởi tạo tài khoản đăng nhập trong `TAI_KHOAN` (Role Customer). |

---

### 5.3. Sơ đồ Pipeline quy trình đặt vé `SP_T01_DatVe`

```mermaid
sequenceDiagram
    autonumber
    actor User as Khách Hàng / POS
    participant Controller as BookingController
    participant Model as Booking Model
    participant DB as PDO Connection
    participant SP as SP_T01_DatVe
    participant LockMgr as SQL Server Lock Manager
    participant Triggers as Database Triggers

    User->>Controller: Gửi yêu cầu đặt vé (Suất chiếu, Ghế, Loại vé, Khuyến mãi)
    Controller->>Controller: Xác thực dữ liệu và chuẩn hóa chuỗi mã ghế
    Controller->>Model: createBooking(maDatVe, maKH, maSuat, maLoaiVe, maKM, maNV, seatIds)
    Model->>DB: Prepared Statement EXEC SP_T01_DatVe
    DB->>SP: Thực thi thủ tục kèm tham số định kiểu

    activate SP
    SP->>SP: BEGIN TRANSACTION
    SP->>SP: 1. Kiểm tra Khách hàng, Suất chiếu, Loại vé, Khuyến mãi
    SP->>SP: 2. Tách chuỗi STRING_SPLIT nạp vào bảng tạm @Ghe
    SP->>SP: 3. Kiểm tra ghế thuộc phòng chiếu và đã sinh trong GHE_SUATCHIEU
    
    SP->>LockMgr: 4. Yêu cầu khóa UPDLOCK và HOLDLOCK trên GHE_SUATCHIEU
    activate LockMgr
    alt Ghế không còn ở trạng thái Trống
        LockMgr-->>SP: Phát hiện ghế đã có người đặt hoặc đang bị khóa
        SP->>SP: Ném lỗi THROW 50008 - Có ghế đã được đặt
        SP->>SP: ROLLBACK TRANSACTION
        deactivate LockMgr
        SP-->>DB: Báo lỗi ngoại lệ SQLSTATE 42000 (Msg 50008)
        DB-->>Model: Bắt ngoại lệ PDOException
        Model-->>Controller: Trả về thông báo lỗi
        Controller-->>User: Hiển thị cảnh báo lỗi (HTTP 400)
    else Toàn bộ ghế đều ở trạng thái Trống
        LockMgr-->>SP: Cấp phát thành công khóa Update Lock
        SP->>SP: 5. Lấy đơn giá vé cơ bản hiện hành từ GIA_VE
        SP->>SP: 6. INSERT vào DAT_VE (Trạng thái: Chờ thanh toán)
        SP->>SP: 7. Lặp danh sách ghế và INSERT vào CHI_TIET_DAT_VE
        
        activate Triggers
        SP->>Triggers: Kích hoạt Trigger AFTER INSERT trên CHI_TIET_DAT_VE
        Triggers->>SP: TRG_CapNhatTrangThaiGhe đổi trạng thái sang Ghế đã đặt
        Triggers->>SP: TRG_CapNhatTongTien tính lại tổng tiền đơn vé
        deactivate Triggers
        
        SP->>SP: 8. COMMIT TRANSACTION
        deactivate SP
        SP-->>DB: Trả về kết quả thông tin đơn vé vừa tạo
        DB-->>Model: Trả về mảng dữ liệu booking
        Model-->>Controller: Hoàn tất quá trình tạo đơn
        Controller-->>User: Điều hướng tới trang booking-success
    end
```

---

## 6. PHÒNG THỰC NGHIỆM KIỂM SOÁT TƯƠNG TRANH (CONCURRENCY LAB)

Toàn bộ kịch bản thực nghiệm được xây dựng chạy đối chiếu song song trên **2 Session SSMS** độc lập tại thư mục [`database/05_concurrency/`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/05_concurrency/):

### 6.1. Bốn hiện tượng tương tranh kinh điển và dữ liệu thực nghiệm

| Hiện Tượng Tương Tranh | Dữ Liệu Kiểm Thử | Tình Huống Gặp Phải (Unsafe) | Giải Pháp Khắc Phục Chuẩn Xác (Fix) | File Kịch Bản |
| :--- | :--- | :--- | :--- | :--- |
| **1. Lost Update** *(Mất dữ liệu cập nhật)* | Ghế `10103`, Suất `10001` | Khách A và Khách B cùng đọc ghế đang `Trống`. Khách A đặt trước, nhưng Khách B ghi đè sau làm mất cập nhật của Khách A. | Sử dụng gợi ý khóa cập nhật cưỡng bức:<br>`SELECT 1 FROM GHE_SUATCHIEU WITH (UPDLOCK, HOLDLOCK)`. | [`05_concurrency/LOST_UPDATE/`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/05_concurrency/LOST_UPDATE/) |
| **2. Dirty Read** *(Đọc dữ liệu rác)* | Đơn đặt vé `40016` | Thu ngân đang sửa tổng tiền đơn vé nhưng giao dịch bị lỗi ném ra `ROLLBACK`. Khách hàng dùng `NOLOCK` đọc phải dữ liệu tạm không có thực. | Nâng cấp mức độ cô lập lên chuẩn mặc định:<br>`SET TRANSACTION ISOLATION LEVEL READ COMMITTED`. | [`05_concurrency/DIRTY_READ/`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/05_concurrency/DIRTY_READ/) |
| **3. Non-Repeatable Read** *(Đọc không lặp lại)* | Biểu giá vé `GIA_VE` (`MaGiaVe = 1`) | Khách hàng đọc giá vé 80.000đ. Quản trị viên cập nhật thành 100.000đ và `COMMIT`. Khách truy vấn lại trong cùng giao dịch thấy giá bị đổi. | Nâng cấp mức cô lập lên giữ khóa Shared Lock:<br>`SET TRANSACTION ISOLATION LEVEL REPEATABLE READ`. | [`05_concurrency/NON-REPEATABLE_READ/`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/05_concurrency/NON-REPEATABLE_READ/) |
| **4. Phantom Read** *(Bóng ma dữ liệu)* | Suất chiếu ngày `2026-03-20` | Quản lý đếm có 5 ca chiếu. Phiên khác chèn thêm suất mới `10031` và commit. Quản lý đếm lại xuất hiện thêm dòng bóng ma (6 ca). | Nâng cấp mức cô lập lên sử dụng khóa phạm vi Range Lock:<br>`SET TRANSACTION ISOLATION LEVEL SERIALIZABLE`. | [`05_concurrency/PHANTOM_READ/`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/05_concurrency/PHANTOM_READ/) |

---

### 6.2. Ma trận đối chiếu các mức độ cô lập (Transaction Isolation Levels)

| Mức Độ Cô Lập | Lost Update | Dirty Read | Non-Repeatable Read | Phantom Read | Chi Phí Khóa (Overhead) | Ứng Dụng Trong Dự Án |
| :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| **Read Uncommitted** | ❌ Bị lỗi | ❌ Bị lỗi | ❌ Bị lỗi | ❌ Bị lỗi | Thấp nhất | Nghiêm cấm trong tài chính và đặt vé |
| **Read Committed** *(Default)* | ⚠️ Cần gợi ý khóa | ✅ Ngăn chặn | ❌ Bị lỗi | ❌ Bị lỗi | Vừa phải | Các truy vấn hiển thị danh sách phim, rạp |
| **Repeatable Read** | ✅ Ngăn chặn | ✅ Ngăn chặn | ✅ Ngăn chặn | ❌ Bị lỗi | Trung bình | Nghiệp vụ chốt biểu giá vé khi thanh toán |
| **Serializable** | ✅ Ngăn chặn | ✅ Ngăn chặn | ✅ Ngăn chặn | ✅ Ngăn chặn | Cao nhất | Nghiệp vụ kiểm tra chống trùng ca chiếu phòng |

---

## 7. PHÒNG THỰC NGHIỆM PHÂN TÍCH & HÓA GIẢI KHÓA CHẾT (DEADLOCK LAB)

### 7.1. Bốn điều kiện Coffman dẫn đến Khóa Chết
Deadlock chỉ xảy ra khi đồng thời thỏa mãn 4 điều kiện:
1. **Mutual Exclusion (Độc quyền tài nguyên):** Dữ liệu được giữ dưới dạng Exclusive Lock ($X$).
2. **Hold and Wait (Giữ và chờ):** Giao tác đang nắm giữ tài nguyên này nhưng vẫn yêu cầu cấp thêm tài nguyên khác đang bị khóa.
3. **No Preemption (Không thể thu hồi cưỡng chế):** Tài nguyên chỉ được giải phóng khi giao tác chủ động Commit hoặc Rollback.
4. **Circular Wait (Chờ vòng tròn):** Tồn tại chu trình khép kín giữa các giao dịch chờ tài nguyên lẫn nhau.

---

### 7.2. Biểu đồ chu trình chờ (Wait-For Graph) và Cơ chế Lock Monitor

```mermaid
%%{init: {'theme': 'dark', 'themeVariables': { 'darkMode': true, 'background': '#0f172a'}}}%%
graph LR
    subgraph Cycle ["💥 CHU TRÌNH CHỜ KHÓA CHẾT (WAIT-FOR GRAPH)"]
        T1["TIẾN TRÌNH 1 (T1)<br><i>Session 1: Đặt Vé / Nhân Viên 1</i>"]
        T2["TIẾN TRÌNH 2 (T2)<br><i>Session 2: Thanh Toán / Nhân Viên 2</i>"]
        
        ResA[("Tài Nguyên A<br><code>DAT_VE</code> (Đơn 40016)<br><i>Exclusive Lock (X)</i>")]
        ResB[("Tài Nguyên B<br><code>GHE_SUATCHIEU</code> (Ghế 20306)<br><i>Exclusive Lock (X)</i>")]

        T1 -->|"1. Đang nắm giữ khóa X"| ResA
        ResA -.->|"2. T2 yêu cầu khóa -> BỊ TREO (BLOCKED)"| T2
        T2 -->|"3. Đang nắm giữ khóa X"| ResB
        ResB -.->|"4. T1 yêu cầu khóa -> CHU TRÌNH ĐÓNG (DEADLOCK)"| T1
    end

    style T1 fill:#991b1b,stroke:#f87171,stroke-width:2px,color:#fff
    style T2 fill:#991b1b,stroke:#f87171,stroke-width:2px,color:#fff
    style ResA fill:#1e40af,stroke:#60a5fa,stroke-width:2px,color:#fff
    style ResB fill:#1e40af,stroke:#60a5fa,stroke-width:2px,color:#fff
```

> [!NOTE]
> **Cơ chế xử lý của SQL Server:**  
> Hệ thống chạy luồng ngầm **Deadlock Monitor** với chu kỳ quét **5 giây** một lần. Khi phát hiện chu trình Wait-For Graph, SQL Server tự động chọn tiến trình có chi phí rollback thấp nhất làm **Deadlock Victim**, cưỡng chế ngắt transaction, ném ra mã lỗi **`Msg 1205: Transaction was deadlocked on lock resources with another process and has been chosen as the deadlock victim`**.

---

### 7.3. Chi tiết 05 Kịch bản Deadlock thực nghiệm (`database/06_deadlock/`)

1. **`01_2NV_DatVe` (Hai nhân viên đặt chéo cặp ghế):**  
   - *Kịch bản:* NV 1 khóa Ghế `10103` rồi đòi Ghế `10104`; đồng thời NV 2 khóa Ghế `10104` rồi đòi Ghế `10103`.  
   - *Giải pháp:* **Chuẩn hóa thứ tự khóa (Lock Ordering):** Luôn sắp xếp danh sách mã ghế theo thứ tự tăng dần (`ORDER BY MaGhe ASC`) trước khi áp dụng câu lệnh khóa.
2. **`02_DatVe_ThanhToan` (Tranh chấp giữa luồng Đặt vé và Thanh toán):**  
   - *Kịch bản:* Luồng Đặt vé khóa `DAT_VE` đòi `GHE_SUATCHIEU`; Luồng Thanh toán khóa `GHE_SUATCHIEU` đòi `DAT_VE`.  
   - *Giải pháp:* **Quy tắc phân cấp khóa:** Luôn khóa bảng cha `DAT_VE` trước, sau đó mới đến bảng con `GHE_SUATCHIEU`, đồng thời thiết lập độ ưu tiên `SET DEADLOCK_PRIORITY HIGH` cho luồng thanh toán.
3. **`03_HuyVe_DatLai` (Tranh chấp giữa Hủy vé và Đặt vé lại):**  
   - *Kịch bản:* Hủy vé cập nhật `DAT_VE` đòi `GHE_SUATCHIEU`; Đặt lại đọc `GHE_SUATCHIEU` đòi khóa `DAT_VE`.  
   - *Giải pháp:* Thống nhất thứ tự truy xuất bảng kết hợp cơ chế thử lại (Retry Pattern) ở tầng ứng dụng.
4. **`04_SuatChieu_DatVe` (Cập nhật suất chiếu tranh chấp Đặt vé):**  
   - *Kịch bản:* Admin cập nhật `SUAT_CHIEU` (10001) đòi `GHE_SUATCHIEU` (10103); Khách khóa `GHE_SUATCHIEU` đòi đọc `SUAT_CHIEU`.  
   - *Giải pháp:* Luôn thực hiện cập nhật trên bảng `SUAT_CHIEU` trước khi đọc/ghi `GHE_SUATCHIEU`.
5. **`05_KhachHang_DatVe` (Cập nhật hồ sơ thành viên tranh chấp Đặt vé):**  
   - *Kịch bản:* Khách cập nhật hồ sơ `KHACH_HANG` (10001) đòi `DAT_VE` (40001); Nhân viên cập nhật `DAT_VE` đòi `KHACH_HANG`.  
   - *Giải pháp:* Thống nhất khóa bảng gốc `KHACH_HANG` trước khi thao tác trên đơn hàng `DAT_VE`.

---

### 7.4. Cơ chế phòng thủ tầng ứng dụng: Thuật toán Deadlock Jitter Retry
Tại [`controllers/BookingController.php`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/controllers/BookingController.php), hệ thống cài đặt thuật toán tự động thử lại với thời gian chờ ngẫu nhiên (**Exponential Backoff with Random Jitter**) khi bắt được mã lỗi SQL Server `1205`:

```php
// Trích xuất mô hình xử lý Deadlock Retry tại tầng ứng dụng
$maxRetries = 3;
$attempt = 0;

while ($attempt < $maxRetries) {
    try {
        $bookingModel = new Booking();
        $result = $bookingModel->createBooking(
            $maDatVe, $maKhachHang, $maSuatChieu, $maLoaiVe, $maKhuyenMai, $maNhanVien, $seatIds
        );
        break; // Giao tác thành công -> Thoát vòng lặp
    } catch (PDOException $e) {
        // Kiểm tra mã lỗi SQL Server Deadlock: Msg 1205
        if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1205) {
            $attempt++;
            if ($attempt >= $maxRetries) {
                throw new Exception("Hệ thống đang phục vụ lượng truy cập rất lớn. Xin quý khách vui lòng thử lại sau giây lát.");
            }
            // Giải tỏa chu trình bằng cách nghỉ ngẫu nhiên (Jitter) từ 50ms đến 250ms
            usleep(rand(50000, 250000));
        } else {
            throw $e; // Ném ra ngoại lệ nếu là lỗi logic nghiệp vụ khác
        }
    }
}
```

---

## 8. KIẾN TRÚC TẦNG ỨNG DỤNG WEB (PHP PURE MVC & AN NINH)

### 8.1. Thiết kế khung ứng dụng Pure MVC
Khung ứng dụng được phát triển từ đầu (**Pure MVC**) không dựa vào các framework cồng kềnh như Laravel hay Symfony, giúp người đánh giá dễ dàng thấy rõ bản chất tương tác giữa mã nguồn ứng dụng và hệ quản trị CSDL:
- **Front Controller Pattern (`public/index.php`):** Tiếp nhận mọi HTTP Request, khởi tạo phiên làm việc (Session) và điều phối qua Router.
- **Base Controller (`core/Controller.php`):** Cung cấp cơ chế truyền tải tham số và nạp giao diện hiển thị (`$this->view($viewPath, $data)`).
- **Base Model (`core/Model.php`):** Đóng gói đối tượng kết nối `PDO_SQLSRV` thông qua Singleton Pattern tại `core/Database.php`.
- **Role-Based Access Control (`core/Auth.php`):** Quản lý phiên đăng nhập và bảo vệ các tuyến đường yêu cầu phân quyền (`Auth::requireRole(['ADMIN', 'STAFF'])`).

### 8.2. Phòng chống 100% SQL Injection với Prepared Statements
Tất cả các câu lệnh truy vấn dữ liệu và gọi Stored Procedure tại các lớp Models đều sử dụng cơ chế liên kết tham số chặt chẽ (**Typed Parameter Binding**), loại bỏ hoàn toàn khả năng bị tấn công SQL Injection:

```php
// Trích xuất từ models/Booking.php
$stmt = $this->db->prepare("
    EXEC SP_T01_DatVe
        @MaDatVe = :maDatVe,
        @MaKhachHang = :maKhachHang,
        @MaSuatChieu = :maSuatChieu,
        @MaLoaiVe = :maLoaiVe,
        @MaKhuyenMai = :maKhuyenMai,
        @MaNhanVien = :maNhanVien,
        @DanhSachMaGhe = :danhSachMaGhe
");

$stmt->bindValue(':maDatVe', $maDatVe, PDO::PARAM_INT);
$stmt->bindValue(':maKhachHang', $maKhachHang, PDO::PARAM_INT);
$stmt->bindValue(':maSuatChieu', $maSuatChieu, PDO::PARAM_INT);
$stmt->bindValue(':maLoaiVe', $maLoaiVe, PDO::PARAM_INT);
$stmt->bindValue(':maKhuyenMai', $maKhuyenMai, $maKhuyenMai !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
$stmt->bindValue(':maNhanVien', $maNhanVien, $maNhanVien !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
$stmt->bindValue(':danhSachMaGhe', $danhSachMaGhe, PDO::PARAM_STR);

$stmt->execute();
```

---

## 9. BẢNG ÁNH XẠ ĐỊNH TUYẾN TOÀN HỆ THỐNG (ROUTING MATRIX)

Đặc tả toàn bộ các tuyến đường trong hệ thống được cấu hình tập trung tại [`routes/web.php`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/routes/web.php):

| Nhóm Nghiệp Vụ | Đường Dẫn (URI) | Phương Thức | Bộ Điều Khiển & Phương Thức Xử Lý | Phân Quyền Truy Cập |
| :--- | :--- | :---: | :--- | :---: |
| **Cổng Thông Tin** | `/` | `GET` | `MovieController@index` | Công khai (Guest) |
| | `/movies` | `GET` | `MovieController@movies` | Công khai (Guest) |
| | `/movie-detail` | `GET` | `MovieController@detail` | Công khai (Guest) |
| | `/showtimes` | `GET` | `ShowtimeController@index` | Công khai (Guest) |
| | `/cinemas` | `GET` | `CinemaController@index` | Công khai (Guest) |
| | `/promotions` | `GET` | `PromotionController@index` | Công khai (Guest) |
| **Đặt Vé & Ghế** | `/seats` | `GET` | `SeatController@index` | Khách & Thành viên |
| | `/booking` | `GET` | `BookingController@index` | Khách & Thành viên |
| | `/booking` | `POST` | `BookingController@store` *(Gọi SP_T01_DatVe)* | Khách & Thành viên |
| | `/history` | `GET` | `BookingController@history` | Yêu cầu đăng nhập |
| **Xác Thực** | `/login` | `GET / POST` | `AuthController@login / authenticate` | Công khai (Guest) |
| | `/register` | `GET / POST` | `CustomerController@register / store` *(Gọi SP_T05)* | Công khai (Guest) |
| | `/logout` | `GET` | `AuthController@logout` | Đã đăng nhập |
| **Nhân Viên (Staff)**| `/staff` | `GET` | `EmployeeController@index` | `STAFF` hoặc `ADMIN` |
| | `/staff/bookings` | `GET` | `EmployeeController@bookings` | `STAFF` hoặc `ADMIN` |
| | `/staff/customers`| `GET` | `EmployeeController@customers` | `STAFF` hoặc `ADMIN` |
| | `/staff/payment` | `GET / POST` | `PaymentController@index / store` *(Gọi SP_T02)* | `STAFF` hoặc `ADMIN` |
| | `/staff/cancel-booking`| `POST`| `BookingController@cancel` *(Gọi SP_T03_HuyVe)* | `STAFF` hoặc `ADMIN` |
| **Quản Trị (Admin)** | `/admin` | `GET` | `AdminController@index` | Quyền `ADMIN` |
| | `/admin/movies` | `GET / POST` | `AdminController@movies / createMovie` | Quyền `ADMIN` |
| | `/admin/showtimes`| `GET / POST` | `ShowtimeController@admin / create` *(Gọi SP_T04)* | Quyền `ADMIN` |
| | `/admin/cinemas` | `GET / POST` | `AdminController@cinemas / createCinema` | Quyền `ADMIN` |
| | `/admin/rooms` | `GET / POST` | `AdminController@rooms / createRoom` | Quyền `ADMIN` |
| | `/admin/seats` | `GET` | `AdminController@seats` | Quyền `ADMIN` |
| | `/admin/promotions`| `GET / POST`| `AdminController@promotions / createPromotion` | Quyền `ADMIN` |
| | `/admin/employees` | `GET / POST`| `AdminController@employees / createEmployee` | Quyền `ADMIN` |

---

## 10. HƯỚNG DẪN CÀI ĐẶT & TRIỂN KHAI THỰC NGHIỆM

### 10.1. Yêu cầu môi trường vận hành
- **Hệ điều hành:** Windows 10 / 11 hoặc Windows Server.
- **Hệ quản trị CSDL:** Microsoft SQL Server 2019 / 2022 (Standard hoặc Developer Edition).
- **Công cụ quản trị CSDL:** SQL Server Management Studio (SSMS) v18 hoặc v19+.
- **Môi trường Web:** PHP 8.1 hoặc 8.2 (Bắt buộc bật 2 extension: `php_pdo_sqlsrv` và `php_sqlsrv`).
- **Trình duyệt Web:** Google Chrome, Microsoft Edge hoặc Firefox.

---

### 10.2. Quy trình 4 bước nạp Cơ Sở Dữ Liệu trên SSMS

> [!IMPORTANT]
> **Quy tắc phụ thuộc khóa ngoại & gọi hàm:** Phải nạp các tệp tin theo đúng thứ tự logic để tránh lỗi vi phạm Foreign Key hoặc thiếu Function khi nạp Trigger.

1. **Bước 1: Tạo CSDL & 17 Bảng quan hệ (`database/01_schema/`):**  
   Mở tệp [`database/01_schema/SQL_v.0.2.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/01_schema/SQL_v.0.2.sql) $\rightarrow$ Nhấn **Execute (F5)**.  
   *(Kết quả: Tạo mới CSDL `QL_RAP_CHIEU_PHIM`, 17 bảng dữ liệu và 19 ràng buộc khóa ngoại).*

2. **Bước 2: Nạp dữ liệu mẫu chuẩn hóa (`database/02_data/`):**  
   Mở tệp [`database/02_data/INSERT_v0.2_final.sql`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/database/02_data/INSERT_v0.2_final.sql) $\rightarrow$ Nhấn **Execute (F5)**.  
   *(Kết quả: Nạp 3 cụm rạp, 9 phòng chiếu, 180 ghế vật lý, 10 phim, 30 suất chiếu, 600 trạng thái ghế và danh mục người dùng).*

3. **Bước 3: Nạp Views, Functions & Triggers (`database/03_objects/`):**  
   Thực thi lần lượt từng file theo thứ tự:
   - `SQL_VM_01.sql` $\rightarrow$ Khung nhìn lịch chiếu (`VW_LichChieuPhim`)
   - `SQL_VM_02.sql` $\rightarrow$ Khung nhìn thông tin vé (`VW_ThongTinDatVe`)
   - `SQL_FN_01.sql` $\rightarrow$ Hàm tính tiền vé (`FN_TinhTienVe`)
   - `SQL_FN_02.sql` $\rightarrow$ Hàm tính tổng tiền đơn vé (`FN_TinhTongTienDatVe`)
   - `SQL_TRG_01.sql` $\rightarrow$ Trigger cập nhật trạng thái ghế (`TRG_CapNhatTrangThaiGhe`)
   - `SQL_TRG_02.sql` $\rightarrow$ Trigger cập nhật tổng tiền (`TRG_CapNhatTongTien`)

4. **Bước 4: Nạp 05 Stored Procedures Giao Tác (`database/04_transactions/`):**  
   Thực thi 5 tệp tin:
   - `SQL_T01_2.sql` $\rightarrow$ Đặt vé xem phim (`SP_T01_DatVe`)
   - `SQL_T02_2.sql` $\rightarrow$ Thanh toán hóa đơn (`SP_T02_ThanhToan`)
   - `SQL_T03_2.sql` $\rightarrow$ Hủy vé nhả ghế (`SP_T03_HuyVe`)
   - `SQL_T04_2.sql` $\rightarrow$ Tạo suất chiếu & sinh ghế (`SP_T04_TaoSuatChieu`)
   - `SQL_T05_2.sql` $\rightarrow$ Đăng ký khách hàng (`SP_T05_DangKyKhachHang`)

---

### 10.3. Cấu hình kết nối và Khởi chạy ứng dụng Web

1. **Cấu hình thông số kết nối CSDL tại [`config/database.php`](file:///g:/Drive%20c%E1%BB%A7a%20t%C3%B4i/Project_PHP/config/database.php):**
   ```php
   return [
       'server'   => 'localhost,1433', // Hoặc 'DESKTOP-XXX\SQLEXPRESS'
       'database' => 'QL_RAP_CHIEU_PHIM',
       'username' => 'sa',
       'password' => 'MatKhauCuaBan@',
   ];
   ```

2. **Kiểm tra thông tuyến kết nối:**
   ```bash
   php test_connection.php
   # Output kỳ vọng: "KET NOI SQL SERVER THANH CONG!"
   ```

3. **Khởi động máy chủ Web PHP:**
   ```bash
   php -S localhost:8000 -t public
   ```
   Mở trình duyệt truy cập: **`http://localhost:8000`**

---

### 10.4. Danh mục tài khoản kiểm thử mặc định

| Phân Quyền (Role) | Tên Đăng Nhập | Mật Khẩu | Phạm Vi Kiểm Thử & Chức Năng Được Cấp |
| :--- | :--- | :--- | :--- |
| 👑 **Quản Trị Viên (Admin)** | `admin` | `123456#` | Bảng điều khiển quản trị, thêm sửa Phim, Rạp, Phòng, lập suất chiếu (`SP_T04`), quản lý nhân sự. |
| 👨‍💼 **Nhân Viên Quầy (Staff)** | `staff01` *(hoặc `staff`)* | `123456@` | Giao diện POS bán vé tại quầy, quản lý đơn hàng, xác nhận thanh toán (`SP_T02`), hủy vé (`SP_T03`). |
| 👤 **Khách Hàng (Customer)** | `customer01` *(hoặc `customer`)* | `123456!` | Duyệt phim, chọn ghế trực quan trên ma trận, đặt vé online (`SP_T01`), xem vé điện tử & lịch sử. |

---

## 11. CẤU TRÚC THƯ MỤC MÃ NGUỒN (DIRECTORY TREE)

```text
Project_PHP/
│
├── ⚙️ config/                             # CẤU HÌNH HỆ THỐNG
│   ├── config.php                         # Thiết lập URL gốc, hằng số ứng dụng và cấu hình phiên
│   └── database.php                       # Thông số kết nối PDO_SQLSRV tới Microsoft SQL Server
│
├── 🧠 core/                               # HẠ TẦNG PURE MVC TỰ XÂY DỰNG
│   ├── Controller.php                     # Lớp điều khiển cơ sở (hỗ trợ nạp view và truyền dữ liệu)
│   ├── Model.php                          # Lớp dữ liệu cơ sở (đóng gói con trỏ $this->db)
│   ├── Database.php                       # Singleton Connection Pool khởi tạo kết nối PDO an toàn
│   └── Auth.php                           # Lớp xác thực phiên và phân quyền người dùng (RBAC Guard)
│
├── 🎮 controllers/                        # 12 BỘ ĐIỀU KHIỂN NGHIỆP VỤ (BUSINESS CONTROLLERS)
│   ├── AdminController.php                # Quản trị Phim, Cụm Rạp, Phòng chiếu, Ghế, Ưu đãi, Nhân viên
│   ├── AuthController.php                 # Tiếp nhận đăng nhập, kiểm tra mật khẩu băm, đăng xuất
│   ├── BookingController.php              # Xử lý chọn ghế, gọi SP_T01_DatVe, SP_T03_HuyVe & bẫy lỗi Retry
│   ├── CinemaController.php               # Trình bày danh sách cụm rạp và hệ thống phòng chiếu
│   ├── CustomerController.php             # Đăng ký tài khoản (gọi SP_T05_DangKyKhachHang) & Quản lý hội viên
│   ├── EmployeeController.php             # Điều phối giao diện POS nghiệp vụ quầy của nhân viên
│   ├── MovieController.php                # Phân loại phim đang chiếu, phim sắp chiếu và thông tin chi tiết
│   ├── PaymentController.php              # Tiếp nhận chứng từ thanh toán hóa đơn (gọi SP_T02_ThanhToan)
│   ├── PromotionController.php            # Hiển thị các sự kiện khuyến mãi và voucher giảm giá hiện hành
│   ├── SeatController.php                 # Tải sơ đồ ma trận ghế thời gian thực theo suất chiếu
│   ├── ShowtimeController.php             # Hiển thị lịch chiếu và lập ca chiếu mới (gọi SP_T04_TaoSuatChieu)
│   └── StaffController.php                # Điều hướng nhanh các tác vụ bán vé tại quầy
│
├── 🗃️ models/                             # 11 LỚP TƯƠNG TÁC DỮ LIỆU THỰC THỂ
│   ├── Booking.php                        # Tương tác DAT_VE, CHI_TIET_DAT_VE, View VW_ThongTinDatVe
│   ├── Cinema.php                         # Tương tác bảng RAP
│   ├── Customer.php                       # Tương tác bảng KHACH_HANG
│   ├── Employee.php                       # Tương tác bảng NHAN_VIEN
│   ├── Movie.php                          # Tương tác bảng PHIM
│   ├── Payment.php                        # Tương tác bảng THANH_TOAN
│   ├── Promotion.php                      # Tương tác bảng KHUYEN_MAI
│   ├── Room.php                           # Tương tác bảng PHONG_CHIEU
│   ├── Seat.php                           # Tương tác bảng GHE, LOAI_GHE
│   ├── Showtime.php                       # Tương tác bảng SUAT_CHIEU, View VW_LichChieuPhim
│   └── User.php                           # Tương tác bảng TAI_KHOAN, ROLE
│
├── 🖥️ views/                              # GIAO DIỆN NGƯỜI DÙNG THEO TỪNG PHÂN HỆ
│   ├── layouts/                           # Khung giao diện chung: Header, Dark Navigation Bar, Footer
│   ├── auth/                              # Giao diện Đăng nhập và Đăng ký tài khoản
│   ├── customer/                          # Giao diện Khách hàng (trang chủ, danh sách phim, chọn ghế, hóa đơn)
│   ├── employee/                          # Giao diện Nhân viên POS (quản lý đặt vé, khách hàng, thanh toán)
│   └── admin/                             # Giao diện Bảng điều khiển Quản trị toàn diện
│
├── 🌐 public/                             # THƯ MỤC GỐC WEB (DOCUMENT ROOT)
│   ├── index.php                          # Front Controller - Điểm nhập duy nhất tiếp nhận HTTP Requests
│   ├── assets/                            # Tài nguyên tĩnh: CSS tùy biến, JavaScript tương tác, Fonts
│   └── uploads/                           # Thư mục lưu trữ hình ảnh Poster phim
│
├── 🛣️ routes/
│   └── web.php                            # Bảng ánh xạ định tuyến toàn bộ URL hệ thống
│
├── 🗄️ database/                           # TÀI NGUYÊN HỆ QUẢN TRỊ CƠ SỞ DỮ LIỆU SQL SERVER
│   ├── 01_schema/                         # DDL Script: Khởi tạo CSDL, 17 Bảng dữ liệu, Khóa chính, Khóa ngoại
│   ├── 02_data/                           # DML Script: Dữ liệu mẫu chuẩn hóa hoàn chỉnh
│   ├── 03_objects/                        # 02 Views, 02 Functions (UDFs), 02 Triggers
│   ├── 04_transactions/                   # 05 Stored Procedures giao tác ACID
│   ├── 05_concurrency/                    # Kịch bản thực nghiệm 4 bài toán tương tranh (2 Sessions)
│   ├── 06_deadlock/                       # Kịch bản thực nghiệm 5 trường hợp khóa chết (Wait-For Graph)
│   └── README.md                          # Tài liệu thuyết minh chuyên sâu về Cơ sở dữ liệu
│
├── 📄 test_connection.php                 # File kiểm tra thông tuyến kết nối PHP tới SQL Server
├── 📄 test_database.php                   # File kiểm tra lớp kết nối Singleton qua Database Model
├── 📋 MUC_LUC_BAO_CAO_VA_PHAN_CONG_6_CHUONG.md # Đề cương học thuật báo cáo chuẩn 6 chương (40-50 trang)
└── 📖 README.md                           # Tài liệu tổng quan toàn bộ dự án (File này)
```

---

## 12. TỔNG KẾT & ĐÁNH GIÁ ĐỀ TÀI

### 12.1. Các kết quả đã đạt được
1. **Hoàn thiện thiết kế CSDL chuẩn mực:** Xây dựng thành công cơ sở dữ liệu `QL_RAP_CHIEU_PHIM` gồm **17 bảng quan hệ** đạt dạng chuẩn **3NF**, thiết lập đầy đủ 21 ràng buộc khóa ngoại bảo toàn tính toàn vẹn tham chiếu.
2. **Hiện thực hóa logic giao tác ACID:** Đóng gói toàn bộ các luồng nghiệp vụ phức tạp vào **05 Stored Procedures** sử dụng cơ chế khóa hai pha `UPDLOCK, HOLDLOCK`, tính toán tự động qua **02 Scalar UDFs** và đồng bộ tức thời qua **02 Triggers**.
3. **Giải quyết triệt để các bài toán tương tranh:** Thực nghiệm thành công trên 2 Session SSMS với 4 bài toán kinh điển (*Lost Update, Dirty Read, Non-Repeatable Read, Phantom Read*) và đề xuất các mức cô lập tối ưu.
4. **Phân tích và hóa giải khóa chết đa tầng:** Làm sáng tỏ chu trình chờ **Wait-For Graph** trên 5 kịch bản thực tế, kết hợp triệt tiêu Deadlock bằng quy tắc phân cấp khóa ở SQL Server và cơ chế tự động thử lại (**Deadlock Jitter Retry**) ở tầng PHP Web.
5. **Ứng dụng Web Pure MVC hoàn chỉnh:** Xây dựng thành công hệ thống Web 3 phân hệ (Khách hàng, Nhân viên, Quản trị viên) với giao diện Dark-theme hiện đại, sơ đồ ghế thời gian thực, phòng thủ vững chắc trước các cuộc tấn công SQL Injection và kiểm soát truy cập phân quyền RBAC.

### 12.2. Hướng phát triển mở rộng trong tương lai
- Tích hợp cổng thanh toán trực tuyến chính thức qua Sandbox **VNPAY**, **MoMo** hoặc **ZaloPay** thông qua Webhook IPN xử lý bất đồng bộ.
- Xây dựng tầng nhớ đệm (**Caching Layer**) với **Redis** để quản lý hàng đợi giữ ghế tạm thời (Seat Lock Expiration) trong 5-10 phút trước khi người dùng thực hiện thanh toán.
- Triển khai kiến trúc **Microservices** tách biệt giữa dịch vụ quản lý thông tin rạp/phim và dịch vụ giao tác đặt vé/thanh toán để nâng cao khả năng mở rộng quy mô (Horizontal Scalability).

/* ============================================================
   INSERT_v0.2.sql
   DATABASE: QL_RAP_CHIEU_PHIM
   BASELINE: v0.2

   ============================================================
   MỤC ĐÍCH:
   - Tạo dữ liệu mẫu hoàn chỉnh cho hệ thống đặt vé xem phim.
   - Phục vụ:
       + Demo Web đặt vé
       + Demo Stored Procedure T01-T05
       + Demo View / Function / Trigger
       + Demo Transaction
       + Demo Concurrency
       + Demo Deadlock

   QUY MÔ DỮ LIỆU:
   - 3 rạp
   - 9 phòng chiếu
   - 180 ghế
   - 10 phim
   - 30 suất chiếu
   - 600 ghế-suất chiếu
   - 30 khách hàng
   - 4 loại vé
   - 4 mức giá vé
   - 5 chương trình khuyến mãi
   - 10 nhân viên
   - 16 tài khoản
   - 20 đơn đặt vé
   - 40 chi tiết đặt vé
   - 16 giao dịch thanh toán

   BASELINE:
   17 TABLE - 19 RELATIONSHIPS

   LƯU Ý:
   - Script này chạy sau SQL_v0.2.sql (CREATE TABLE).
   - Không ALTER TABLE trong file INSERT.
   ============================================================ */


USE QL_RAP_CHIEU_PHIM;
GO


/* ============================================================
   1. ROLE
   ============================================================
   Tạo 3 nhóm quyền:
   - CUSTOMER : Khách hàng
   - STAFF    : Nhân viên
   - ADMIN    : Quản trị viên
   ============================================================ */

INSERT INTO ROLE
(
    MaRole,
    TenRole,
    MoTaRole
)
VALUES
(1, 'CUSTOMER', N'Khách hàng'),
(2, 'STAFF',    N'Nhân viên'),
(3, 'ADMIN',    N'Quản trị viên');
GO


/* ============================================================
   2. RAP
   ============================================================
   Tạo 3 rạp chiếu phim.

   Mỗi rạp sẽ có 3 phòng chiếu ở bước tiếp theo.
   ============================================================ */

INSERT INTO RAP
(
    MaRap,
    TenRap,
    DiaChi,
    Hotline
)
VALUES
(1, N'HiunxStar Nguyễn Trãi',
    N'135 Nguyễn Trãi, Quận 1, TP.HCM',
    N'1900 1722'),

(2, N'HiunxStar Quốc Thanh',
    N'271 Nguyễn Trãi, Quận 1, TP.HCM',
    N'1900 1722'),

(3, N'HiunxStar Hai Bà Trưng',
    N'135 Hai Bà Trưng, Quận 1, TP.HCM',
    N'1900 1722');
GO


/* ============================================================
   3. LOAI_GHE
   ============================================================
   4 loại ghế vật lý:

   1. Thường   : +0
   2. VIP      : +20.000
   3. Couple   : +50.000
   4. Premium  : +30.000

   Phụ thu này sẽ được cộng vào giá vé cơ bản.
   ============================================================ */

INSERT INTO LOAI_GHE
(
    MaLoaiGhe,
    TenLoaiGhe,
    MoTaLoaiGhe,
    PhuThu
)
VALUES
(1, N'Thường',  N'Ghế tiêu chuẩn', 0),
(2, N'VIP',     N'Ghế VIP',         20000),
(3, N'Couple',  N'Ghế đôi',         50000),
(4, N'Premium', N'Ghế cao cấp',     30000);
GO


/* ============================================================
   4. PHONG_CHIEU
   ============================================================
   3 rạp × 3 phòng = 9 phòng.

   Mỗi phòng có 20 ghế.
   ============================================================ */

INSERT INTO PHONG_CHIEU
(
    MaPhong,
    MaRap,
    TenPhong,
    TongSoGhe
)
VALUES
(101, 1, N'Phòng 01', 20),
(102, 1, N'Phòng 02', 20),
(103, 1, N'Phòng 03', 20),

(201, 2, N'Phòng 01', 20),
(202, 2, N'Phòng 02', 20),
(203, 2, N'Phòng 03', 20),

(301, 3, N'Phòng 01', 20),
(302, 3, N'Phòng 02', 20),
(303, 3, N'Phòng 03', 20);
GO


/* ============================================================
   5. GHE
   ============================================================
   Tự động tạo 20 ghế cho mỗi phòng.

   Tổng:
       9 phòng × 20 ghế = 180 ghế.

   Quy ước:

       Ghế 01-05  → Thường
       Ghế 06-10  → VIP
       Ghế 11-15  → Couple
       Ghế 16-20  → Premium

   Quy ước hàng:

       A → 01-05
       B → 06-10
       C → 11-15
       D → 16-20

   Ví dụ:
       Phòng 101:
       10101 → A01
       10106 → B06
       10111 → C11
       10116 → D16
   ============================================================ */

INSERT INTO GHE
(
    MaGhe,
    MaPhong,
    MaLoaiGhe,
    SoGhe,
    HangGhe,
    TrangThaiVatLy
)
SELECT
    P.MaPhong * 100 + N.SoGhe,

    P.MaPhong,

    CASE
        WHEN N.SoGhe BETWEEN 1 AND 5   THEN 1
        WHEN N.SoGhe BETWEEN 6 AND 10  THEN 2
        WHEN N.SoGhe BETWEEN 11 AND 15 THEN 3
        ELSE 4
    END,

    N.SoGhe,

    CASE
        WHEN N.SoGhe BETWEEN 1 AND 5   THEN N'A'
        WHEN N.SoGhe BETWEEN 6 AND 10  THEN N'B'
        WHEN N.SoGhe BETWEEN 11 AND 15 THEN N'C'
        ELSE N'D'
    END,

    N'Hoạt động'

FROM PHONG_CHIEU P

CROSS JOIN
(
    SELECT TOP (20)
        ROW_NUMBER() OVER (ORDER BY (SELECT NULL)) AS SoGhe
    FROM sys.all_objects
) N;
GO


/* ============================================================
   6. PHIM
   ============================================================
   10 PHIM GẦN ĐÂY ĐÃ RA RẠP TẠI VIỆT NAM - 2026

   Các phim được chọn từ lịch chiếu tháng 08/2026.
   Toàn bộ đều đã có ngày phát hành trước các suất chiếu
   10-13/09/2026 trong dataset.

   ============================================================
   1001 - THƯ TÌNH GỬI NGOẠI
   1002 - MA XƯỞNG HÒM
   1003 - CÔ NÀNG NGỔ NGÁO
   1004 - NGÀY TÀN CỦA PHỐ OAK
   1005 - SỢI CHỈ ĐỎ
   1006 - PAW PATROL: PHIM KHỦNG LONG
   1007 - AGITO: CUỘC CHIẾN SIÊU NĂNG LỰC
   1008 - QUỶ QUYỆT: RANH GIỚI VÔ ĐỊNH
   1009 - SHIN CẬU BÉ BÚT CHÌ
   1010 - NGHỈ HÈ SỢ NGHỈ HƯU
   ============================================================ */

INSERT INTO PHIM
(
    MaPhim,
    TenPhim,
    TheLoai,
    ThoiLuong,
    TrangThaiPhim,
    NgayKhoiChieu,
    NgayKetThuc,
    MoTaPhim,
    DaoDien,
    DoTuoi
)
VALUES

/* ------------------------------------------------------------
   1001 - THƯ TÌNH GỬI NGOẠI
   Gia đình / Tâm lý
   ------------------------------------------------------------ */
(
    1001,
    N'Thư Tình Gửi Ngoại',
    N'Gia đình, Tâm lý',
    117,
    N'Đang chiếu',
    '2026-08-07',
    '2026-12-31',
    N'Câu chuyện về tình cảm gia đình và những lựa chọn của con người qua nhiều thế hệ.',
    N'Lam Hồng Xuân',
    13
),

/* ------------------------------------------------------------
   1002 - MA XƯỞNG HÒM
   Kinh dị
   ------------------------------------------------------------ */
(
    1002,
    N'Ma Xưởng Hòm',
    N'Kinh dị',
    97,
    N'Đang chiếu',
    '2026-08-07',
    '2026-12-31',
    N'Những hiện tượng tâm linh kỳ bí kéo một cô gái trở lại với những người bạn ma và một bí mật kinh hoàng.',
    N'Awi Suryadi',
    16
),

/* ------------------------------------------------------------
   1003 - CÔ NÀNG NGỔ NGÁO
   Tình cảm / Hài
   ------------------------------------------------------------ */
(
    1003,
    N'Cô Nàng Ngổ Ngáo',
    N'Tình cảm, Hài',
    124,
    N'Đang chiếu',
    '2026-08-07',
    '2026-12-31',
    N'Câu chuyện tình yêu hài hước giữa một chàng sinh viên và cô gái có tính cách mạnh mẽ, ngổ ngáo.',
    N'Kwak Jae Young',
    13
),

/* ------------------------------------------------------------
   1004 - NGÀY TÀN CỦA PHỐ OAK
   Hành động / Hồi hộp / Phiêu lưu
   ------------------------------------------------------------ */
(
    1004,
    N'Ngày Tàn Của Phố Oak',
    N'Hành động, Hồi hộp, Phiêu lưu',
    100,
    N'Đang chiếu',
    '2026-08-14',
    '2026-12-31',
    N'Một gia đình bị cuốn vào những sự kiện bí ẩn và nguy hiểm tại khu phố Oak.',
    N'David Robert Mitchell',
    13
),

/* ------------------------------------------------------------
   1005 - SỢI CHỈ ĐỎ
   Kinh dị
   ------------------------------------------------------------ */
(
    1005,
    N'Sợi Chỉ Đỏ',
    N'Kinh dị',
    100,
    N'Đang chiếu',
    '2026-08-14',
    '2026-12-31',
    N'Những vụ án mạng và hiện tượng siêu nhiên liên kết với một bí mật kinh hoàng.',
    N'Hàm Trần',
    18
),

/* ------------------------------------------------------------
   1006 - PAW PATROL: PHIM KHỦNG LONG
   Hoạt hình / Phiêu lưu / Hành động
   ------------------------------------------------------------ */
(
    1006,
    N'PAW Patrol: Phim Khủng Long',
    N'Hoạt hình, Phiêu lưu, Hành động',
    89,
    N'Đang chiếu',
    '2026-08-14',
    '2026-12-31',
    N'Đội cún cứu hộ bị cuốn đến một hòn đảo nơi những loài khủng long cổ đại đang sinh sống.',
    N'Cal Brunker',
    0
),

/* ------------------------------------------------------------
   1007 - AGITO: CUỘC CHIẾN SIÊU NĂNG LỰC
   Hành động / Khoa học viễn tưởng
   ------------------------------------------------------------ */
(
    1007,
    N'Agito: Cuộc Chiến Siêu Năng Lực',
    N'Hành động, Khoa học viễn tưởng',
    97,
    N'Đang chiếu',
    '2026-08-14',
    '2026-12-31',
    N'Con người bắt đầu thức tỉnh siêu năng lực và thế giới đứng trước nguy cơ hỗn loạn.',
    N'Tasaki Ryuta',
    16
),

/* ------------------------------------------------------------
   1008 - QUỶ QUYỆT: RANH GIỚI VÔ ĐỊNH
   Kinh dị
   ------------------------------------------------------------ */
(
    1008,
    N'Quỷ Quyệt: Ranh Giới Vô Định',
    N'Kinh dị',
    106,
    N'Đang chiếu',
    '2026-08-21',
    '2026-12-31',
    N'Ranh giới giữa thế giới thực và cõi vô định bị phá vỡ, mở ra một chương kinh hoàng mới.',
    N'Jacob Chase',
    16
),

/* ------------------------------------------------------------
   1009 - SHIN CẬU BÉ BÚT CHÌ
   Hoạt hình / Phiêu lưu
   ------------------------------------------------------------ */
(
    1009,
    N'Shin Cậu Bé Bút Chì: Kỳ Kỳ Quái Quái! Kỳ Nghỉ Yêu Quái Của Tớ',
    N'Hoạt hình, Phiêu lưu',
    101,
    N'Đang chiếu',
    '2026-08-21',
    '2026-12-31',
    N'Cuộc phiêu lưu kỳ quái của Shin và gia đình trong một kỳ nghỉ đầy những điều bất ngờ.',
    N'Masaki Watanabe',
    0
),

/* ------------------------------------------------------------
   1010 - NGHỈ HÈ SỢ NGHỈ HƯU
   Hài / Gia đình
   ------------------------------------------------------------ */
(
    1010,
    N'Nghỉ Hè Sợ Nghỉ Hưu',
    N'Hài, Gia đình',
    117,
    N'Đang chiếu',
    '2026-08-21',
    '2026-12-31',
    N'Câu chuyện về mối quan hệ giữa một người cháu Gen Z và người ông là cựu chiến binh.',
    N'Huỳnh Lập',
    13
);
GO


/* ============================================================
   7. SUAT_CHIEU
   ============================================================
   Tạo 30 suất chiếu.

   Lịch được phân bố:
       - 3 ngày
       - 9 phòng
       - 30 suất
       - Không trùng giờ trong cùng phòng.

   ============================================================ */

INSERT INTO SUAT_CHIEU
(
    MaSuatChieu,
    MaPhim,
    MaPhong,
    NgayChieu,
    GioBatDau,
    GioKetThuc,
    TrangThaiSuatChieu
)
VALUES

/* ==================== NGÀY 10/09 ==================== */

(10001, 1001, 101, '2026-09-10',
 '09:00', '10:57', N'Đang chiếu'),

(10002, 1002, 101, '2026-09-10',
 '13:00', '14:37', N'Đang chiếu'),

(10003, 1003, 101, '2026-09-10',
 '18:00', '20:04', N'Đang chiếu'),


(10004, 1004, 102, '2026-09-10',
 '09:30', '11:10', N'Đang chiếu'),

(10005, 1005, 102, '2026-09-10',
 '13:30', '15:10', N'Đang chiếu'),

(10006, 1006, 102, '2026-09-10',
 '19:00', '20:29', N'Đang chiếu'),


(10007, 1007, 103, '2026-09-10',
 '10:00', '11:37', N'Đang chiếu'),

(10008, 1008, 103, '2026-09-10',
 '14:00', '15:46', N'Đang chiếu'),

(10009, 1009, 103, '2026-09-10',
 '19:30', '21:11', N'Đang chiếu'),


/* ==================== NGÀY 11/09 ==================== */

(10010, 1001, 201, '2026-09-11',
 '09:00', '10:57', N'Đang chiếu'),

(10011, 1002, 201, '2026-09-11',
 '13:00', '14:37', N'Đang chiếu'),

(10012, 1003, 201, '2026-09-11',
 '18:00', '20:04', N'Đang chiếu'),


(10013, 1004, 202, '2026-09-11',
 '09:30', '11:10', N'Đang chiếu'),

(10014, 1005, 202, '2026-09-11',
 '13:30', '15:10', N'Đang chiếu'),

(10015, 1006, 202, '2026-09-11',
 '19:00', '20:29', N'Đang chiếu'),


(10016, 1007, 203, '2026-09-11',
 '10:00', '11:37', N'Đang chiếu'),

(10017, 1008, 203, '2026-09-11',
 '14:00', '15:46', N'Đang chiếu'),

(10018, 1009, 203, '2026-09-11',
 '19:30', '21:11', N'Đang chiếu'),


/* ==================== NGÀY 12/09 ==================== */

(10019, 1001, 301, '2026-09-12',
 '09:00', '10:57', N'Đang chiếu'),

(10020, 1002, 301, '2026-09-12',
 '13:00', '14:37', N'Đang chiếu'),

(10021, 1003, 301, '2026-09-12',
 '18:00', '20:04', N'Đang chiếu'),


(10022, 1004, 302, '2026-09-12',
 '09:30', '11:10', N'Đang chiếu'),

(10023, 1005, 302, '2026-09-12',
 '13:30', '15:10', N'Đang chiếu'),

(10024, 1006, 302, '2026-09-12',
 '19:00', '20:29', N'Đang chiếu'),


(10025, 1007, 303, '2026-09-12',
 '10:00', '11:37', N'Đang chiếu'),

(10026, 1008, 303, '2026-09-12',
 '14:00', '15:46', N'Đang chiếu'),

(10027, 1009, 303, '2026-09-12',
 '19:30', '21:11', N'Đang chiếu'),


/* ==================== NGÀY 13/09 ==================== */

(10028, 1010, 101, '2026-09-13',
 '09:00', '10:57', N'Đang chiếu'),

(10029, 1010, 201, '2026-09-13',
 '13:00', '14:57', N'Đang chiếu'),

(10030, 1010, 301, '2026-09-13',
 '18:00', '19:57', N'Đang chiếu');
GO


/* ============================================================
   8. GHE_SUATCHIEU
   ============================================================
   Mỗi suất chiếu lấy toàn bộ ghế của phòng tương ứng.

   30 suất × 20 ghế = 600 dòng.

   Trạng thái ban đầu:
       Trống

   Chưa có ghế được giữ:
       ThoiGianGiu = NULL

   ============================================================ */

INSERT INTO GHE_SUATCHIEU
(
    MaSuatChieu,
    MaGhe,
    TrangThaiDat,
    ThoiGianGiu
)
SELECT
    SC.MaSuatChieu,
    G.MaGhe,
    N'Trống',
    NULL
FROM SUAT_CHIEU SC
INNER JOIN GHE G
    ON G.MaPhong = SC.MaPhong;
GO


/* ============================================================
   9. KHACH_HANG
   ============================================================
   Tạo 30 khách hàng mẫu.

   Dữ liệu dùng để:
       - Demo đăng nhập
       - Demo đặt vé
       - Demo lịch sử đặt vé
       - Demo T01
   ============================================================ */

INSERT INTO KHACH_HANG
(
    MaKhachHang,
    HoTen,
    SoDienThoai,
    Email,
    DiemTichLuy
)
VALUES
(10001,N'Nguyễn Văn An','0901000001','an01@gmail.com',120),
(10002,N'Trần Minh Anh','0901000002','anh02@gmail.com',80),
(10003,N'Lê Hoàng Nam','0901000003','nam03@gmail.com',250),
(10004,N'Phạm Gia Huy','0901000004','huy04@gmail.com',60),
(10005,N'Võ Minh Khang','0901000005','khang05@gmail.com',310),
(10006,N'Đặng Quốc Bảo','0901000006','bao06@gmail.com',90),
(10007,N'Nguyễn Thảo Vy','0901000007','vy07@gmail.com',150),
(10008,N'Lê Ngọc Hân','0901000008','han08@gmail.com',200),
(10009,N'Trần Khánh Linh','0901000009','linh09@gmail.com',45),
(10010,N'Phạm Minh Quân','0901000010','quan10@gmail.com',180),
(10011,N'Nguyễn Đức Anh','0901000011','anh11@gmail.com',75),
(10012,N'Hoàng Mai Chi','0901000012','chi12@gmail.com',130),
(10013,N'Bùi Thanh Tùng','0901000013','tung13@gmail.com',220),
(10014,N'Đỗ Minh Trang','0901000014','trang14@gmail.com',55),
(10015,N'Nguyễn Quốc Việt','0901000015','viet15@gmail.com',95),
(10016,N'Trần Gia Bảo','0901000016','bao16@gmail.com',160),
(10017,N'Lê Minh Khôi','0901000017','khoi17@gmail.com',70),
(10018,N'Phan Ngọc Mai','0901000018','mai18@gmail.com',190),
(10019,N'Vũ Hoàng Long','0901000019','long19@gmail.com',110),
(10020,N'Nguyễn Hà My','0901000020','my20@gmail.com',140),
(10021,N'Phạm Tuấn Kiệt','0901000021','kiet21@gmail.com',40),
(10022,N'Đặng Ngọc Anh','0901000022','ngocanh22@gmail.com',230),
(10023,N'Võ Thanh Hà','0901000023','ha23@gmail.com',100),
(10024,N'Nguyễn Minh Đức','0901000024','duc24@gmail.com',85),
(10025,N'Lê Gia Linh','0901000025','linh25@gmail.com',175),
(10026,N'Trần Nhật Minh','0901000026','minh26@gmail.com',65),
(10027,N'Hoàng Anh Thư','0901000027','thu27@gmail.com',125),
(10028,N'Bùi Khánh Toàn','0901000028','toan28@gmail.com',205),
(10029,N'Nguyễn Phương Thảo','0901000029','thao29@gmail.com',115),
(10030,N'Phạm Hoài Nam','0901000030','nam30@gmail.com',155);
GO


/* ============================================================
   10. LOAI_VE
   ============================================================
   4 loại vé:
       1. Người lớn
       2. Trẻ em
       3. Sinh viên
       4. VIP
   ============================================================ */

INSERT INTO LOAI_VE
(
    MaLoaiVe,
    TenLoaiVe,
    MoTaLoaiVe
)
VALUES
(1,N'Người lớn',N'Vé người lớn'),
(2,N'Trẻ em',N'Vé trẻ em'),
(3,N'Sinh viên',N'Vé sinh viên'),
(4,N'VIP',N'Vé VIP');
GO


/* ============================================================
   11. GIA_VE
   ============================================================
   Giá cơ bản của từng loại vé.

   Hiệu lực:
       01/01/2026 → 31/12/2026
   ============================================================ */

INSERT INTO GIA_VE
(
    MaGiaVe,
    MaLoaiVe,
    GiaVeCoBan,
    NgayApDung,
    NgayKetThuc
)
VALUES
(1,1,45000,'2026-01-01','2026-12-31'),
(2,2,45000,'2026-01-01','2026-12-31'),
(3,3,45000,'2026-01-01','2026-12-31'),
(4,4,100000,'2026-01-01','2026-12-31');
GO


/* ============================================================
   12. KHUYEN_MAI
   ============================================================
   5 chương trình khuyến mãi.

   Mức giảm:
       10%
       15%
       20%
       25%
       30%

   Dùng để kiểm thử tính tiền trong T01.
   ============================================================ */

INSERT INTO KHUYEN_MAI
(
    MaKhuyenMai,
    TenKhuyenMai,
    PhanTramGiam,
    NgayBatDau,
    NgayKetThuc
)
VALUES
(1,N'Ưu đãi thành viên',10,'2026-09-01','2026-09-30'),
(2,N'Khuyến mãi cuối tuần',15,'2026-09-01','2026-09-30'),
(3,N'Ưu đãi sinh viên',20,'2026-09-01','2026-12-31'),
(4,N'Đặc biệt tháng 9',25,'2026-09-01','2026-09-30'),
(5,N'Ưu đãi VIP',30,'2026-09-01','2026-12-31');
GO


/* ============================================================
   13. NHAN_VIEN
   ============================================================
   10 nhân viên.

   Phân bố:
       - Rạp 1: 3 nhân viên
       - Rạp 2: 3 nhân viên
       - Rạp 3: 4 nhân viên

   Bao gồm:
       - Nhân viên bán vé
       - Quản lý rạp
   ============================================================ */

INSERT INTO NHAN_VIEN
(
    MaNhanVien,
    MaRap,
    HoTen,
    NgaySinh,
    GioiTinh,
    SoDienThoai,
    Email,
    ChucVu,
    NgayVaoLam,
    TrangThaiNhanVien
)
VALUES
(20001,1,N'Nguyễn Văn Hùng','1998-03-15',N'Nam',
 '0912000001','hung01@hiunxstar.local',
 N'Nhân viên bán vé','2024-01-10',N'Hoạt động'),

(20002,1,N'Trần Thị Lan','1999-07-20',N'Nữ',
 '0912000002','lan02@hiunxstar.local',
 N'Nhân viên bán vé','2024-03-12',N'Hoạt động'),

(20003,1,N'Lê Quốc Duy','1997-11-08',N'Nam',
 '0912000003','duy03@hiunxstar.local',
 N'Quản lý rạp','2023-08-01',N'Hoạt động'),

(20004,2,N'Phạm Minh Tâm','2000-02-18',N'Nam',
 '0912000004','tam04@hiunxstar.local',
 N'Nhân viên bán vé','2024-02-15',N'Hoạt động'),

(20005,2,N'Võ Thùy Linh','1999-09-11',N'Nữ',
 '0912000005','linh05@hiunxstar.local',
 N'Nhân viên bán vé','2024-05-20',N'Hoạt động'),

(20006,2,N'Nguyễn Hoàng Phúc','1996-12-05',N'Nam',
 '0912000006','phuc06@hiunxstar.local',
 N'Quản lý rạp','2023-06-10',N'Hoạt động'),

(20007,3,N'Đặng Minh Khoa','2000-04-25',N'Nam',
 '0912000007','khoa07@hiunxstar.local',
 N'Nhân viên bán vé','2024-04-01',N'Hoạt động'),

(20008,3,N'Trần Khôi Nguyên','1998-06-30',N'Nam',
 '0912000008','nguyen08@hiunxstar.local',
 N'Nhân viên bán vé','2024-06-15',N'Hoạt động'),

(20009,3,N'Nguyễn Thảo Ngân','1997-10-22',N'Nữ',
 '0912000009','ngan09@hiunxstar.local',
 N'Nhân viên bán vé','2024-07-01',N'Hoạt động'),

(20010,3,N'Phạm Đức Long','1995-01-12',N'Nam',
 '0912000010','long10@hiunxstar.local',
 N'Quản lý rạp','2023-04-20',N'Hoạt động');
GO


/* ============================================================
   14. TAI_KHOAN
   ============================================================
   16 tài khoản mẫu:

       10 CUSTOMER
       5 STAFF
       1 ADMIN

   MatKhauHash:
       bcrypt hash mẫu.

   Mục đích:
       - Demo đăng nhập
       - Demo JWT
       - Demo RBAC

   Khi người dùng đăng ký thật trên Web:
       Password plaintext
              ↓
       Backend bcrypt.hash()
              ↓
       MatKhauHash
              ↓
       INSERT TAI_KHOAN

   Database KHÔNG lưu plaintext password.
   ============================================================ */

INSERT INTO TAI_KHOAN
(
    MaTaiKhoan,
    MaRole,
    MaKhachHang,
    MaNhanVien,
    TenDangNhap,
    MatKhauHash,
    TrangThaiTaiKhoan,
    NgayTao
)
VALUES


/* ============================================================
   CUSTOMER
   Password: 123456!
   ============================================================ */

(30001,1,10001,NULL,'customer01',
 '$2b$10$UGdl7tQHKI9GfZ0eyxv3hu8NNsmpwgCb9cBkqV73jS1Ztebrb0eom',
 N'Hoạt động','2026-09-01 08:00:00'),

(30002,1,10002,NULL,'customer02',
 '$2b$10$UGdl7tQHKI9GfZ0eyxv3hu8NNsmpwgCb9cBkqV73jS1Ztebrb0eom',
 N'Hoạt động','2026-09-01 08:05:00'),

(30003,1,10003,NULL,'customer03',
 '$2b$10$UGdl7tQHKI9GfZ0eyxv3hu8NNsmpwgCb9cBkqV73jS1Ztebrb0eom',
 N'Hoạt động','2026-09-01 08:10:00'),

(30004,1,10004,NULL,'customer04',
 '$2b$10$UGdl7tQHKI9GfZ0eyxv3hu8NNsmpwgCb9cBkqV73jS1Ztebrb0eom',
 N'Hoạt động','2026-09-01 08:15:00'),

(30005,1,10005,NULL,'customer05',
 '$2b$10$UGdl7tQHKI9GfZ0eyxv3hu8NNsmpwgCb9cBkqV73jS1Ztebrb0eom',
 N'Hoạt động','2026-09-01 08:20:00'),

(30006,1,10006,NULL,'customer06',
 '$2b$10$UGdl7tQHKI9GfZ0eyxv3hu8NNsmpwgCb9cBkqV73jS1Ztebrb0eom',
 N'Hoạt động','2026-09-01 08:25:00'),

(30007,1,10007,NULL,'customer07',
 '$2b$10$UGdl7tQHKI9GfZ0eyxv3hu8NNsmpwgCb9cBkqV73jS1Ztebrb0eom',
 N'Hoạt động','2026-09-01 08:30:00'),

(30008,1,10008,NULL,'customer08',
 '$2b$10$UGdl7tQHKI9GfZ0eyxv3hu8NNsmpwgCb9cBkqV73jS1Ztebrb0eom',
 N'Hoạt động','2026-09-01 08:35:00'),

(30009,1,10009,NULL,'customer09',
 '$2b$10$UGdl7tQHKI9GfZ0eyxv3hu8NNsmpwgCb9cBkqV73jS1Ztebrb0eom',
 N'Hoạt động','2026-09-01 08:40:00'),

(30010,1,10010,NULL,'customer10',
 '$2b$10$UGdl7tQHKI9GfZ0eyxv3hu8NNsmpwgCb9cBkqV73jS1Ztebrb0eom',
 N'Hoạt động','2026-09-01 08:45:00'),


/* ============================================================
   STAFF
   Password: 123456@
   ============================================================ */

(30011,2,NULL,20001,'staff01',
 '$2b$10$UXkPPwTT/.5iDjI2mdhUTuLsU1HGX.lbKpD2sAgX0.CW0Niu3RgVC',
 N'Hoạt động','2026-09-01 09:00:00'),

(30012,2,NULL,20004,'staff02',
 '$2b$10$UXkPPwTT/.5iDjI2mdhUTuLsU1HGX.lbKpD2sAgX0.CW0Niu3RgVC',
 N'Hoạt động','2026-09-01 09:05:00'),

(30013,2,NULL,20007,'staff03',
 '$2b$10$UXkPPwTT/.5iDjI2mdhUTuLsU1HGX.lbKpD2sAgX0.CW0Niu3RgVC',
 N'Hoạt động','2026-09-01 09:10:00'),

(30014,2,NULL,20010,'staff04',
 '$2b$10$UXkPPwTT/.5iDjI2mdhUTuLsU1HGX.lbKpD2sAgX0.CW0Niu3RgVC',
 N'Hoạt động','2026-09-01 09:15:00'),

(30015,2,NULL,20003,'staff05',
 '$2b$10$UXkPPwTT/.5iDjI2mdhUTuLsU1HGX.lbKpD2sAgX0.CW0Niu3RgVC',
 N'Hoạt động','2026-09-01 09:20:00'),


/* ============================================================
   ADMIN
   Password: 123456#
   ============================================================ */

(30016,3,NULL,NULL,'admin',
 '$2b$10$LyWFcRtK2CvT3Aq6R7ssWOotkQzB37JcTMFfJHJGmQea1eHf5Y9m2',
 N'Hoạt động','2026-09-01 09:30:00');
GO


/* ============================================================
   15. DAT_VE
   ============================================================
   20 booking mẫu.

   Phân bố:
       16 → Đã thanh toán
       3  → Chờ thanh toán
       1  → Đã hủy

   Có cả:
       - Đặt trực tiếp bởi khách hàng
       - Đặt bởi nhân viên

   Có booking sử dụng khuyến mãi và không sử dụng.
   ============================================================ */

INSERT INTO DAT_VE
(
    MaDatVe,
    MaKhachHang,
    MaKhuyenMai,
    MaNhanVien,
    ThoiGianDat,
    TongTien,
    TrangThai
)
VALUES

(40001,10001,1,NULL,
 '2026-09-09 09:10:00',81000,N'Đã thanh toán'),

(40002,10002,2,NULL,
 '2026-09-09 09:20:00',110500,N'Đã thanh toán'),

(40003,10003,3,NULL,
 '2026-09-09 09:30:00',120000,N'Đã thanh toán'),

(40004,10004,NULL,20001,
 '2026-09-09 09:40:00',90000,N'Đã thanh toán'),

(40005,10005,4,NULL,
 '2026-09-09 10:00:00',97500,N'Đã thanh toán'),

(40006,10006,NULL,NULL,
 '2026-09-09 10:15:00',90000,N'Chờ thanh toán'),

(40007,10007,1,NULL,
 '2026-09-09 10:30:00',81000,N'Đã thanh toán'),

(40008,10008,2,NULL,
 '2026-09-09 10:45:00',110500,N'Đã thanh toán'),

(40009,10009,NULL,20004,
 '2026-09-09 11:00:00',150000,N'Đã thanh toán'),

(40010,10010,3,NULL,
 '2026-09-09 11:15:00',72000,N'Đã thanh toán'),

(40011,10011,NULL,NULL,
 '2026-09-09 11:30:00',130000,N'Chờ thanh toán'),

(40012,10012,4,NULL,
 '2026-09-09 11:45:00',112500,N'Đã thanh toán'),

(40013,10013,1,NULL,
 '2026-09-09 12:00:00',81000,N'Đã hủy'),

(40014,10014,NULL,20007,
 '2026-09-09 12:15:00',130000,N'Đã thanh toán'),

(40015,10015,2,NULL,
 '2026-09-09 12:30:00',76500,N'Đã thanh toán'),

(40016,10016,NULL,NULL,
 '2026-09-09 12:45:00',130000,N'Chờ thanh toán'),

(40017,10017,3,NULL,
 '2026-09-09 13:00:00',72000,N'Đã thanh toán'),

(40018,10018,1,NULL,
 '2026-09-09 13:15:00',135000,N'Đã thanh toán'),

(40019,10019,NULL,20010,
 '2026-09-09 13:30:00',90000,N'Đã thanh toán'),

(40020,10020,5,NULL,
 '2026-09-09 13:45:00',91000,N'Đã thanh toán');
GO


/* ============================================================
   16. CHI_TIET_DAT_VE
   ============================================================
   20 booking × 2 ghế = 40 chi tiết.

   GiaTaiThoiDiemDat:
       = Giá vé cơ bản + phụ thu ghế

   Đây là giá trước khi áp dụng khuyến mãi.

   Ví dụ:
       Ghế VIP:
       45.000 + 20.000
       = 65.000

       2 ghế VIP:
       65.000 × 2
       = 130.000

       Khuyến mãi 15%:
       130.000 × 85%
       = 110.500
   ============================================================ */

INSERT INTO CHI_TIET_DAT_VE
(
    MaChiTiet,
    MaDatVe,
    MaSuatChieu,
    MaGhe,
    MaLoaiVe,
    GiaTaiThoiDiemDat
)
VALUES

(50001,40001,10001,10101,1,45000),
(50002,40001,10001,10102,1,45000),

(50003,40002,10002,10106,1,65000),
(50004,40002,10002,10107,1,65000),

(50005,40003,10003,10116,1,75000),
(50006,40003,10003,10117,1,75000),

(50007,40004,10004,10201,1,45000),
(50008,40004,10004,10202,1,45000),

(50009,40005,10005,10206,1,65000),
(50010,40005,10005,10207,1,65000),

(50011,40006,10006,10211,1,45000),
(50012,40006,10006,10212,1,45000),

(50013,40007,10007,10301,1,45000),
(50014,40007,10007,10302,1,45000),

(50015,40008,10008,10306,1,65000),
(50016,40008,10008,10307,1,65000),

(50017,40009,10009,10316,1,75000),
(50018,40009,10009,10317,1,75000),

(50019,40010,10010,20101,1,45000),
(50020,40010,10010,20102,1,45000),

(50021,40011,10011,20106,1,65000),
(50022,40011,10011,20107,1,65000),

(50023,40012,10012,20116,1,75000),
(50024,40012,10012,20117,1,75000),

(50025,40013,10013,20201,1,45000),
(50026,40013,10013,20202,1,45000),

(50027,40014,10014,20206,1,65000),
(50028,40014,10014,20207,1,65000),

(50029,40015,10015,20211,1,45000),
(50030,40015,10015,20212,1,45000),

(50031,40016,10016,20306,1,65000),
(50032,40016,10016,20307,1,65000),

(50033,40017,10017,20301,1,45000),
(50034,40017,10017,20302,1,45000),

(50035,40018,10018,20316,1,75000),
(50036,40018,10018,20317,1,75000),

(50037,40019,10019,30111,1,45000),
(50038,40019,10019,30112,1,45000),

(50039,40020,10020,30106,1,65000),
(50040,40020,10020,30107,1,65000);
GO


/* ============================================================
   17. CẬP NHẬT TRẠNG THÁI GHẾ THEO BOOKING
   ============================================================
   Quy tắc:

       Chờ thanh toán
              ↓
       Ghế đã đặt

       Đã thanh toán
              ↓
       Ghế đã đặt

       Đã hủy
              ↓
       Ghế vẫn Trống

   Không tạo trạng thái "Đang giữ" trong seed.

   ThoiGianGiu = NULL.

   ============================================================ */

UPDATE GS
SET
    GS.TrangThaiDat = N'Ghế đã đặt',
    GS.ThoiGianGiu = NULL
FROM GHE_SUATCHIEU GS
INNER JOIN CHI_TIET_DAT_VE CT
    ON CT.MaSuatChieu = GS.MaSuatChieu
   AND CT.MaGhe = GS.MaGhe
INNER JOIN DAT_VE DV
    ON DV.MaDatVe = CT.MaDatVe
WHERE DV.TrangThai IN
(
    N'Chờ thanh toán',
    N'Đã thanh toán'
);
GO


/* ============================================================
   18. THANH_TOAN
   ============================================================
   Có 16 booking "Đã thanh toán"
   → tạo 16 giao dịch thanh toán.

   Các phương thức mô phỏng:
       MOMO
       VNPAY
       TIEN_MAT

   Đây chỉ là dữ liệu demo.
   Không phải giao dịch thật với cổng thanh toán.
   ============================================================ */

INSERT INTO THANH_TOAN
(
    MaThanhToan,
    MaDatVe,
    ThoiGianThanhToan,
    SoTien,
    PhuongThuc,
    TrangThaiThanhToan,
    MaGiaoDich
)
VALUES

(60001,40001,'2026-09-09 09:12:00',
 81000,'MOMO',N'Thành công','MOMO-40001'),

(60002,40002,'2026-09-09 09:22:00',
 110500,'VNPAY',N'Thành công','VNPAY-40002'),

(60003,40003,'2026-09-09 09:32:00',
 120000,'MOMO',N'Thành công','MOMO-40003'),

(60004,40004,'2026-09-09 09:42:00',
 90000,'TIEN_MAT',N'Thành công','CASH-40004'),

(60005,40005,'2026-09-09 10:02:00',
 97500,'VNPAY',N'Thành công','VNPAY-40005'),

(60006,40007,'2026-09-09 10:32:00',
 81000,'MOMO',N'Thành công','MOMO-40007'),

(60007,40008,'2026-09-09 10:47:00',
 110500,'VNPAY',N'Thành công','VNPAY-40008'),

(60008,40009,'2026-09-09 11:02:00',
 150000,'TIEN_MAT',N'Thành công','CASH-40009'),

(60009,40010,'2026-09-09 11:17:00',
 72000,'MOMO',N'Thành công','MOMO-40010'),

(60010,40012,'2026-09-09 11:47:00',
 112500,'VNPAY',N'Thành công','VNPAY-40012'),

(60011,40014,'2026-09-09 12:17:00',
 130000,'MOMO',N'Thành công','MOMO-40014'),

(60012,40015,'2026-09-09 12:32:00',
 76500,'VNPAY',N'Thành công','VNPAY-40015'),

(60013,40017,'2026-09-09 13:02:00',
 72000,'MOMO',N'Thành công','MOMO-40017'),

(60014,40018,'2026-09-09 13:17:00',
 135000,'VNPAY',N'Thành công','VNPAY-40018'),

(60015,40019,'2026-09-09 13:32:00',
 90000,'TIEN_MAT',N'Thành công','CASH-40019'),

(60016,40020,'2026-09-09 13:47:00',
 91000,'VNPAY',N'Thành công','VNPAY-40020');
GO


/* ============================================================
   19. KIỂM TRA SỐ LƯỢNG DỮ LIỆU
   ============================================================
   Dùng để kiểm tra nhanh sau khi INSERT.

   Kỳ vọng:
       RAP              = 3
       PHONG_CHIEU     = 9
       LOAI_GHE        = 4
       GHE              = 180
       GHE_SUATCHIEU    = 600
       PHIM             = 10
       SUAT_CHIEU       = 30
       KHACH_HANG       = 30
       DAT_VE           = 20
       CHI_TIET_DAT_VE  = 40
       LOAI_VE          = 4
       GIA_VE           = 4
       KHUYEN_MAI       = 5
       THANH_TOAN       = 16
       NHAN_VIEN        = 10
       ROLE             = 3
       TAI_KHOAN        = 16
   ============================================================ */

SELECT
    N'RAP' AS TenBang,
    COUNT(*) AS SoDong
FROM RAP

UNION ALL
SELECT N'PHONG_CHIEU', COUNT(*) FROM PHONG_CHIEU
UNION ALL
SELECT N'LOAI_GHE', COUNT(*) FROM LOAI_GHE
UNION ALL
SELECT N'GHE', COUNT(*) FROM GHE
UNION ALL
SELECT N'GHE_SUATCHIEU', COUNT(*) FROM GHE_SUATCHIEU
UNION ALL
SELECT N'PHIM', COUNT(*) FROM PHIM
UNION ALL
SELECT N'SUAT_CHIEU', COUNT(*) FROM SUAT_CHIEU
UNION ALL
SELECT N'KHACH_HANG', COUNT(*) FROM KHACH_HANG
UNION ALL
SELECT N'DAT_VE', COUNT(*) FROM DAT_VE
UNION ALL
SELECT N'CHI_TIET_DAT_VE', COUNT(*) FROM CHI_TIET_DAT_VE
UNION ALL
SELECT N'LOAI_VE', COUNT(*) FROM LOAI_VE
UNION ALL
SELECT N'GIA_VE', COUNT(*) FROM GIA_VE
UNION ALL
SELECT N'KHUYEN_MAI', COUNT(*) FROM KHUYEN_MAI
UNION ALL
SELECT N'THANH_TOAN', COUNT(*) FROM THANH_TOAN
UNION ALL
SELECT N'NHAN_VIEN', COUNT(*) FROM NHAN_VIEN
UNION ALL
SELECT N'ROLE', COUNT(*) FROM ROLE
UNION ALL
SELECT N'TAI_KHOAN', COUNT(*) FROM TAI_KHOAN

ORDER BY TenBang;
GO


/* ============================================================
   20. KIỂM TRA GHE_SUATCHIEU
   ============================================================
   Kiểm tra:
       - Tổng số ghế theo suất
       - Ghế trống
       - Ghế đã đặt
       - Ghế đang giữ

   Kỳ vọng sau seed:
       Tổng ghế-suất = 600
       Ghế đang giữ  = 0
   ============================================================ */

SELECT
    COUNT(*) AS TongSoGheSuat,

    SUM(
        CASE
            WHEN TrangThaiDat = N'Trống'
            THEN 1
            ELSE 0
        END
    ) AS GheTrong,

    SUM(
        CASE
            WHEN TrangThaiDat = N'Ghế đã đặt'
            THEN 1
            ELSE 0
        END
    ) AS GheDaDat,

    SUM(
        CASE
            WHEN ThoiGianGiu IS NOT NULL
            THEN 1
            ELSE 0
        END
    ) AS GheDangGiu

FROM GHE_SUATCHIEU;
GO


/* ============================================================
   21. KIỂM TRA BOOKING + CHI TIẾT
   ============================================================
   Kiểm tra:
       - Booking
       - Khách hàng
       - Khuyến mãi
       - Nhân viên
       - Tổng tiền
       - Trạng thái
       - Số ghế

   Mỗi booking seed hiện có 2 ghế.
   ============================================================ */

SELECT
    DV.MaDatVe,
    DV.MaKhachHang,
    DV.MaKhuyenMai,
    DV.MaNhanVien,
    DV.TongTien,
    DV.TrangThai,

    COUNT(CT.MaChiTiet) AS SoGhe

FROM DAT_VE DV

LEFT JOIN CHI_TIET_DAT_VE CT
    ON CT.MaDatVe = DV.MaDatVe

GROUP BY
    DV.MaDatVe,
    DV.MaKhachHang,
    DV.MaKhuyenMai,
    DV.MaNhanVien,
    DV.TongTien,
    DV.TrangThai

ORDER BY DV.MaDatVe;
GO


/* ============================================================
   22. KIỂM TRA TÍNH ĐỒNG BỘ THANH TOÁN
   ============================================================
   Tất cả booking "Đã thanh toán"
   phải có giao dịch thanh toán tương ứng.

   Kỳ vọng:
       16 booking
       16 payment
       TrangThaiThanhToan = Thành công
   ============================================================ */

SELECT
    DV.MaDatVe,

    DV.TrangThai AS TrangThaiDatVe,

    TT.MaThanhToan,

    TT.SoTien,

    TT.TrangThaiThanhToan

FROM DAT_VE DV

LEFT JOIN THANH_TOAN TT
    ON TT.MaDatVe = DV.MaDatVe

WHERE DV.TrangThai = N'Đã thanh toán'

ORDER BY DV.MaDatVe;
GO


/* ============================================================
   23. KIỂM TRA ĐỦ 4 LOẠI GHẾ
   ============================================================
   Đảm bảo database thực sự có đủ:

       Thường
       VIP
       Couple
       Premium
   ============================================================ */

SELECT
    LG.MaLoaiGhe,
    LG.TenLoaiGhe,
    COUNT(G.MaGhe) AS SoLuongGhe

FROM LOAI_GHE LG

LEFT JOIN GHE G
    ON G.MaLoaiGhe = LG.MaLoaiGhe

GROUP BY
    LG.MaLoaiGhe,
    LG.TenLoaiGhe

ORDER BY LG.MaLoaiGhe;
GO


/* ============================================================
   24. KIỂM TRA TRẠNG THÁI SUẤT CHIẾU
   ============================================================
   Tất cả suất seed phải là "Đang chiếu"
   để T01 có thể sử dụng trong demo đặt vé.
   ============================================================ */

SELECT
    TrangThaiSuatChieu,
    COUNT(*) AS SoLuong
FROM SUAT_CHIEU
GROUP BY TrangThaiSuatChieu;
GO


/* ============================================================
   25. KIỂM TRA PHIM
   ============================================================
   Hiển thị danh sách 10 phim mẫu.
   ============================================================ */

SELECT
    MaPhim,
    TenPhim,
    TheLoai,
    ThoiLuong,
    TrangThaiPhim,
    NgayKhoiChieu,
    NgayKetThuc,
    DaoDien,
    DoTuoi
FROM PHIM
ORDER BY MaPhim;
GO


/* ============================================================
   HOÀN TẤT
   ============================================================ */

PRINT N'============================================================';
PRINT N'INSERT_v0.2 HOÀN TẤT';
PRINT N'BASELINE: 17 TABLE - 19 RELATIONSHIPS';
PRINT N'============================================================';
GO
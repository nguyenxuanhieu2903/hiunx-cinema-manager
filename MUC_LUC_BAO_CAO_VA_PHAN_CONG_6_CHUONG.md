# 📋 KẾ HOẠCH BÁO CÁO & PHÂN CHIA CÔNG VIỆC NHÓM (BẢN CHUẨN 6 CHƯƠNG)

> **Môn học:** Hệ Quản Trị Cơ Sở Dữ Liệu (HQTCSDL)  
> **Đề tài:** Hệ Thống Quản Lý & Đặt Vé Xem Phim Trực Tuyến (`QL_RAP_CHIEU_PHIM`)  
> **Quy mô báo cáo:** **6 Chương** | **40 – 50 trang** (Chính văn hoàn chỉnh, chưa tính phụ lục mã nguồn)  
> **Cơ cấu nội dung:** **20%** Hệ thống & Ứng dụng Web PHP | **80%** Chuyên sâu Hệ Quản Trị Cơ Sở Dữ Liệu  
> **Mạch tư duy logic:**  
> `Khảo sát nghiệp vụ & Yêu cầu` ➔ `Mô hình hóa & Cài đặt CSDL chuẩn hóa` ➔ `Lập trình Database Objects (View/SP/Func/Trigger)` ➔ `Giao tác & Tính khả tuần tự (ACID / Serializability)` ➔ `Kiểm soát Tương tranh & Khóa chết (Concurrency / Deadlock)` ➔ `Tích hợp Web, Thực nghiệm toàn diện & Đánh giá`

---

## 💡 ĐÁNH GIÁ SO SÁNH & CƠ SỞ CHỌN CẤU TRÚC 6 CHƯƠNG (40 – 50 TRANG)

| Tiêu chí so sánh | Bản gốc 10 chương (Bị xé nhỏ) | Bản 5 chương (Bị dồn nén quá tải) | **BẢN CHUẨN 6 CHƯƠNG (TỐI ƯU NHẤT)** |
| :--- | :--- | :--- | :--- |
| **Số lượng chương** | 10 chương | 5 chương | **6 chương chuẩn học thuật** |
| **Dung lượng chính văn** | Phình to 65 – 80 trang nếu viết đủ | 30 – 35 trang (ngắn, thiếu chiều sâu) | **40 – 50 trang** (Khớp hoàn hảo mục tiêu đồ án) |
| **Mạch trình bày Demo** | Lý thuyết chương 4–8, dồn hết ảnh demo sang chương 9 (cách nhau 20 trang, người đọc khó theo dõi). | Chèn ảnh vào lý thuyết nhưng chương 4 quá dài (gần 12 trang). | **Mỗi chương chuyên đề có phần minh chứng thực nghiệm ngay sau code lý thuyết**, chương 6 dành riêng cho Demo Web & Đánh giá toàn diện. |
| **Cân bằng tải nhóm (5 người)** | Thành viên nhận chương 9 hoặc 10 rất ít việc, người làm chương 2, 4, 6 bị quá tải. | Thành viên D và E phải chia nhau viết chung Chương 4, dễ chồng chéo phân quyền. | **5 thành viên phụ trách 5 mảng độc lập, dung lượng ~8–10 trang/người**, công bằng, minh bạch. |
| **Tính học thuật môn HQTCSDL** | Bị chia vụn Transaction, Serializability, Concurrency, Deadlock thành 4 chương rời rạc. | Gom tất cả Transaction + Concurrency + Deadlock vào 1 chương khiến chương này nặng nề. | **Tách thành 2 chuyên đề cốt lõi riêng biệt:**<br>• *Chương 4: Giao tác & Tính khả tuần tự*<br>• *Chương 5: Kiểm soát tương tranh & Khóa chết*. |

---

## 📑 MỤC LỤC CHI TIẾT BÁO CÁO CHUẨN 6 CHƯƠNG

* **TRANG BÌA & TRANG PHỤ BÌA**
* **NHẬN XÉT CỦA GIẢNG VIÊN HƯỚNG DẪN**
* **LỜI CẢM ƠN**
* **MỤC LỤC BÁO CÁO**
* **DANH MỤC HÌNH ẢNH**
* **DANH MỤC BẢNG BIỂU**
* **DANH MỤC TỪ VIẾT TẮT**
* **MỞ ĐẦU** *(~2 trang)*
  - 1. Lý do chọn đề tài
  - 2. Mục tiêu nghiên cứu và xây dựng hệ thống
  - 3. Đối tượng và phạm vi nghiên cứu
  - 4. Phương pháp thực hiện
  - 5. Công nghệ nền tảng sử dụng
  - 6. Bố cục của báo cáo

---

### CHƯƠNG 1. TỔNG QUAN HỆ THỐNG VÀ BÀI TOÁN QUẢN LÝ *(~6 – 7 trang)*
* **1.1. Khảo sát nghiệp vụ rạp chiếu phim thực tế**
* **1.2. Phát biểu bài toán quản lý và đặt vé xem phim trực tuyến**
* **1.3. Phân tích các đối tượng người dùng (Actors)**
  - 1.3.1. Phân hệ Khách hàng (Customer)
  - 1.3.2. Phân hệ Nhân viên bán vé / Quản lý ca (Staff)
  - 1.3.3. Phân hệ Quản trị viên hệ thống (Administrator)
* **1.4. Quy trình nghiệp vụ cốt lõi của hệ thống**
  - 1.4.1. Nghiệp vụ Quản lý danh mục phim và phân loại độ tuổi
  - 1.4.2. Nghiệp vụ Quản lý cụm rạp, phòng chiếu và sơ đồ ma trận ghế
  - 1.4.3. Nghiệp vụ Lập lịch và mở bán suất chiếu
  - 1.4.4. Nghiệp vụ Chọn ghế trực quan, giữ chỗ và đặt vé
  - 1.4.5. Nghiệp vụ Thanh toán hóa đơn và kích hoạt vé điện tử
  - 1.4.6. Nghiệp vụ Hủy vé và giải phóng ghế trống
* **1.5. Mô hình kiến trúc tổng quan hệ thống**
  - 1.5.1. Kiến trúc phân tầng: Client Web ➔ PHP Backend (MVC) ➔ SQL Server DBMS
  - 1.5.2. Chu trình xử lý dữ liệu thông qua bộ điều khiển và tầng kết nối `PDO_SQLSRV`
* **1.6. Sơ đồ Use Case tổng quát và đặc tả Use Case chính**
  - 1.6.1. Sơ đồ Use Case tổng thể toàn hệ thống
  - 1.6.2. Bảng đặc tả Use Case nghiệp vụ Đặt vé trực tuyến

---

### CHƯƠNG 2. PHÂN TÍCH, THIẾT KẾ VÀ CÀI ĐẶT CƠ SỞ DỮ LIỆU *(~8 – 9 trang)*
* **2.1. Phân tích yêu cầu dữ liệu và xác định các thực thể**
* **2.2. Sơ đồ thực thể kết hợp (ERD - Entity Relationship Diagram)**
* **2.3. Quá trình chuẩn hóa cơ sở dữ liệu**
  - 2.3.1. Phân tích dữ liệu thô và dị thường lưu trữ
  - 2.3.2. Đưa dữ liệu về Dạng chuẩn 1 (1NF)
  - 2.3.3. Đưa dữ liệu về Dạng chuẩn 2 (2NF) - Loại bỏ phụ thuộc hàm từng phần
  - 2.3.4. Đưa dữ liệu về Dạng chuẩn 3 (3NF) - Loại bỏ phụ thuộc hàm bắc cầu
* **2.4. Thiết kế lược đồ cơ sở dữ liệu quan hệ (Relational Schema)**
  - 2.4.1. Danh mục tổng thể 17 bảng trong CSDL `QL_RAP_CHIEU_PHIM`
  - 2.4.2. Khóa chính (PK), Khóa ngoại (FK) và sơ đồ liên kết giữa các bảng
* **2.5. Từ điển dữ liệu chi tiết các bảng trọng tâm**
  - 2.5.1. Bảng quản lý rạp, phòng chiếu và ghế (`RAP`, `PHONG_CHIEU`, `LOAI_GHE`, `GHE`)
  - 2.5.2. Bảng quản lý danh mục phim và lịch chiếu (`PHIM`, `SUAT_CHIEU`)
  - 2.5.3. Bảng trạng thái ghế theo từng suất chiếu (`GHE_SUATCHIEU` - Khóa chính kép)
  - 2.5.4. Bảng vé, giá vé và khuyến mãi (`LOAI_VE`, `GIA_VE`, `KHUYEN_MAI`)
  - 2.5.5. Bảng nghiệp vụ giao dịch (`DAT_VE`, `CHI_TIET_DAT_VE`, `THANH_TOAN`)
  - 2.5.6. Bảng khách hàng, nhân viên và phân quyền (`KHACH_HANG`, `NHAN_VIEN`, `ROLE`, `TAI_KHOAN`)
* **2.6. Triển khai cài đặt CSDL trên Microsoft SQL Server**
  - 2.6.1. Script DDL khởi tạo cơ sở dữ liệu và cấu trúc các bảng
  - 2.6.2. Thiết lập các ràng buộc toàn vẹn dữ liệu (Domain, Entity, Referential Integrity)
  - 2.6.3. Khởi tạo dữ liệu kiểm thử chuẩn hóa (DML Sample Data)
* **2.7. Tối ưu hóa truy vấn với Chỉ mục (Indexes)**
  - 2.7.1. Chiến lược đánh Clustered Index trên Khóa chính
  - 2.7.2. Xây dựng Non-Clustered Indexes trên các trường lọc tần suất cao (`NgayChieu`, `TrangThai`, `MaPhim`)
* **2.8. Thiết lập phân quyền và bảo mật dữ liệu**
  - 2.8.1. Mô hình phân quyền Database Roles (Role Admin, Role Nhân viên, Role Web App)
  - 2.8.2. Cấp phát đặc quyền truy cập trên các bảng và Stored Procedure

---

### CHƯƠNG 3. LẬP TRÌNH CÁC ĐỐI TƯỢNG CƠ SỞ DỮ LIỆU (DATABASE OBJECTS) *(~8 – 9 trang)*
* **3.1. Tổng quan về lập trình thủ tục trong SQL Server (T-SQL)**
* **3.2. Lập trình Khung nhìn (View)**
  - 3.2.1. Mục đích và vai trò bảo mật, trừu tượng hóa dữ liệu của View
  - 3.2.2. View `VW_LichChieuPhim`: Tổng hợp thông tin phim, phòng, suất chiếu và định dạng hiển thị
  - 3.2.3. View `VW_ThongTinDatVe`: Kết xuất đầy đủ lịch sử vé, khách hàng, số ghế và tổng tiền
  - 3.2.4. Kết quả thực thi truy vấn và kiểm thử trên SQL Server Management Studio (SSMS)
* **3.3. Lập trình Thủ tục lưu trữ (Stored Procedure - SP)**
  - 3.3.1. Khái niệm, cơ chế biên dịch trước và tối ưu hiệu năng của Stored Procedure
  - 3.3.2. `SP_T01_DatVe`: Kiểm tra trạng thái ghế trống ➔ Khóa giữ chỗ ➔ Khởi tạo đơn đặt vé
  - 3.3.3. `SP_T02_ThanhToan`: Xác nhận giao dịch ➔ Ghi nhận thanh toán ➔ Cập nhật đơn vé & Tích điểm hội viên
  - 3.3.4. `SP_T03_HuyVe`: Hủy giao dịch quá hạn ➔ Cập nhật đơn vé ➔ Hoàn trả trạng thái ghế trống
  - 3.3.5. `SP_T04_TaoSuatChieu`: Kiểm tra xung đột phòng/giờ chiếu ➔ Tự động sinh ma trận trạng thái ghế
  - 3.3.6. `SP_T05_DangKyKhachHang`: Khởi tạo tài khoản hệ thống và hồ sơ hội viên đồng thời
  - 3.3.7. Bảng tổng hợp tham số (INPUT/OUTPUT) và hình ảnh thực thi lệnh `EXEC` kèm thông báo
* **3.4. Lập trình Hàm người dùng (User-Defined Functions - UDF)**
  - 3.4.1. Hàm vô hướng `FN_TinhTienVe`: Tính đơn giá vé theo loại ghế (Standard, VIP, Couple) và phụ thu suất chiếu cuối tuần
  - 3.4.2. Hàm vô hướng `FN_TinhTongTienDatVe`: Tính tổng giá trị đơn đặt vé gồm nhiều ghế kèm khuyến mãi
  - 3.4.3. Kết quả gọi hàm trong các câu lệnh `SELECT`
* **3.5. Lập trình Bộ kích hoạt tự động (Triggers)**
  - 3.5.1. Cơ chế thực thi sự kiện với bảng ảo `INSERTED` và `DELETED`
  - 3.5.2. Trigger `TRG_CapNhatTrangThaiGhe`: Tự động cập nhật `TrangThai = 'DaDat'` trong bảng `GHE_SUATCHIEU` khi có bản ghi chèn vào `CHI_TIET_DAT_VE`
  - 3.5.3. Trigger `TRG_CapNhatTongTien`: Tự động tính toán lại tổng tiền trong bảng `DAT_VE` sau thao tác thêm/bớt ghế
  - 3.5.4. Kịch bản kiểm chứng hành vi tự động của Trigger trên dữ liệu mẫu

---

### CHƯƠNG 4. QUẢN LÝ GIAO TÁC VÀ TÍNH KHẢ TUẦN TỰ *(~7 – 8 trang)*
* **4.1. Bản chất của Giao tác (Transaction) trong môi trường cơ sở dữ liệu**
  - 4.1.1. Khái niệm Transaction và tầm quan trọng sống còn trong nghiệp vụ bán vé
  - 4.1.2. Phân tích bốn đặc tính **ACID**:
    * **Atomicity (Nguyên tố):** Đơn vé chỉ hoàn tất khi tất cả ghế được ghi nhận; nếu thất bại một ghế thì hủy toàn bộ
    * **Consistency (Nhất quán):** Dữ liệu không vi phạm ràng buộc toàn vẹn số lượng ghế và trạng thái thanh toán
    * **Isolation (Cô lập):** Hai khách hàng đặt vé cùng lúc không nhìn thấy dữ liệu trung gian chưa hoàn tất của nhau
    * **Durability (Bền vững):** Sau khi xác nhận giao dịch thành công, dữ liệu được ghi vĩnh viễn vào bộ nhớ thứ cấp
* **4.2. Kỹ thuật kiểm soát giao tác và xử lý ngoại lệ trong T-SQL**
  - 4.2.1. Cấu trúc điều khiển: `BEGIN TRANSACTION`, `COMMIT TRANSACTION`, `ROLLBACK TRANSACTION`
  - 4.2.2. Kiểm soát an toàn với khối `BEGIN TRY ... BEGIN CATCH`
  - 4.2.3. Đánh giá trạng thái giao tác và xử lý hủy bỏ an toàn thông qua hàm `XACT_STATE()`
* **4.3. Phân tích chi tiết 5 Giao tác cốt lõi trong hệ thống**
  - 4.3.1. Giao tác T01 – Đặt vé (Các bước Read/Write trên bảng `SUAT_CHIEU`, `GHE_SUATCHIEU`, `DAT_VE`, `CHI_TIET_DAT_VE`)
  - 4.3.2. Giao tác T02 – Thanh toán (Read/Write trên `DAT_VE`, `THANH_TOAN`, `KHACH_HANG`)
  - 4.3.3. Giao tác T03 – Hủy vé (Read/Write trên `DAT_VE`, `GHE_SUATCHIEU`)
  - 4.3.4. Giao tác T04 – Tạo suất chiếu (Read/Write trên `SUAT_CHIEU`, `GHE_SUATCHIEU`, `PHONG_CHIEU`, `GHE`)
  - 4.3.5. Giao tác T05 – Đăng ký khách hàng (Read/Write trên `KHACH_HANG`, `TAI_KHOAN`, `ROLE`)
  - 4.3.6. Bảng đối chiếu thao tác đọc/ghi dữ liệu của các giao tác
* **4.4. Tính khả tuần tự (Serializability)**
  - 4.4.1. Khái niệm Schedule: Lịch trình tuần tự (Serial Schedule) và Lịch trình đan xen (Interleaved Schedule)
  - 4.4.2. Khả tuần tự xung đột (Conflict Serializability): Xác định các cặp thao tác xung đột ($r_i(x) - w_j(x)$, $w_i(x) - r_j(x)$, $w_i(x) - w_j(x)$)
  - 4.4.3. Xây dựng Đồ thị thứ tự xung đột (**Precedence Graph**) cho lịch trình giữa Giao tác Đặt vé ($T_1$) và Giao tác Hủy vé ($T_2$)
  - 4.4.4. Thuật toán kiểm tra chu trình và chứng minh lịch trình đạt chuẩn khả tuần tự xung đột (Acyclic Graph)
  - 4.4.5. Khả tuần tự theo góc nhìn (View Serializability) và đối chiếu với Conflict Serializability
* **4.5. Minh chứng thực nghiệm kiểm soát Transaction và Schedule trên SSMS**
  - 4.5.1. Demo kịch bản giao tác thực thi thành công và ghi nhận COMMIT
  - 4.5.2. Demo kịch bản giao tác phát sinh lỗi chia cho 0 / vi phạm khóa ngoại và tự động ROLLBACK
  - 4.5.3. Demo phân tích thứ tự thực thi lịch trình tuần tự hóa

---

### CHƯƠNG 5. KIỂM SOÁT TƯƠNG TRANH VÀ XỬ LÝ KHÓA CHẾT *(~8 – 9 trang)*
* **5.1. Vấn đề tương tranh (Concurrency) trong hệ thống bán vé xem phim**
  - 5.1.1. Thách thức khi hàng trăm người dùng cùng truy cập chọn ghế trong các suất chiếu giờ vàng
  - 5.1.2. Mối quan hệ giữa tính cô lập dữ liệu và hiệu năng phục vụ
* **5.2. Bốn hiện tượng tương tranh kinh điển và Thực nghiệm trên SQL Server**
  - 5.2.1. **Lost Update (Mất dữ liệu cập nhật):**
    * *Bản chất:* Hai giao tác cùng đọc trạng thái một ghế trống, giao tác 1 đặt trước, giao tác 2 ghi đè làm mất thông tin của giao tác 1
    * *Thực nghiệm 2 Session:* Chụp ảnh màn hình mô phỏng lỗi và giải pháp khắc phục
  - 5.2.2. **Dirty Read (Đọc dữ liệu rác):**
    * *Bản chất:* Giao tác $T_2$ đọc dữ liệu ghế đã đổi sang 'DaGiu' của $T_1$, sau đó $T_1$ bị Rollback, dẫn đến $T_2$ ra quyết định trên dữ liệu không tồn tại
    * *Thực nghiệm 2 Session:* Mô phỏng với mức `READ UNCOMMITTED` và cách chặn bằng `READ COMMITTED`
  - 5.2.3. **Non-repeatable Read (Đọc không lặp lại):**
    * *Bản chất:* Giao tác $T_1$ đọc giá vé, trong lúc $T_1$ chưa xong thì $T_2$ cập nhật tăng giá vé và Commit, khiến $T_1$ đọc lại bị đổi giá
    * *Thực nghiệm 2 Session:* Mô phỏng lỗi và giải pháp nâng lên mức cô lập `REPEATABLE READ`
  - 5.2.4. **Phantom Read (Bóng ma dữ liệu):**
    * *Bản chất:* $T_1$ đếm số suất chiếu của một phim trong ngày; $T_2$ chèn thêm suất chiếu mới thỏa điều kiện; $T_1$ truy vấn lại xuất hiện thêm dòng mới
    * *Thực nghiệm 2 Session:* Mô phỏng lỗi và giải pháp với mức cô lập `SERIALIZABLE`
* **5.3. Các mức độ cô lập (Isolation Levels) trong SQL Server**
  - 5.3.1. Phân tích cơ chế hoạt động của 5 mức cô lập: `READ UNCOMMITTED`, `READ COMMITTED`, `REPEATABLE READ`, `SNAPSHOT`, `SERIALIZABLE`
  - 5.3.2. Bảng so sánh tổng hợp các mức cô lập và khả năng ngăn chặn 4 hiện tượng tương tranh
  - 5.3.3. Đánh giá chi phí tài nguyên (Lock Overhead) và lựa chọn mức cô lập chuẩn cho từng nghiệp vụ trong hệ thống
* **5.4. Khóa chết (Deadlock) và Kỹ thuật xử lý**
  - 5.4.1. Khái niệm Deadlock và phân tích 4 điều kiện Coffman dẫn đến Deadlock
  - 5.4.2. Kịch bản tạo Deadlock kinh điển trong hệ thống: Tranh chấp khóa chéo giữa hai phiên giao dịch trên hai bảng `DAT_VE` và `GHE_SUATCHIEU`
  - 5.4.3. Cơ chế phát hiện Deadlock của SQL Server (Luồng kiểm tra Lock Monitor chu kỳ 5 giây, mã lỗi `Msg 1205`)
  - 5.4.4. Cơ chế lựa chọn nạn nhân giải phóng tài nguyên (Deadlock Victim) và lệnh thiết lập độ ưu tiên `SET DEADLOCK_PRIORITY`
  - 5.4.5. Phân tích đồ thị khóa chết (**Deadlock Graph XML**) trích xuất từ SQL Server Extended Events
* **5.5. Giải pháp phòng chống và Khắc phục Deadlock đa tầng**
  - 5.5.1. Chuẩn hóa thứ tự truy xuất tài nguyên ở tầng Cơ sở dữ liệu
  - 5.5.2. Thu nhỏ phạm vi giao tác và tối ưu hóa thời gian giữ khóa
  - 5.5.3. Xây dựng cơ chế tự động thử lại (**Deadlock Retry Logic**) bằng vòng lặp bẫy lỗi PDO ở tầng ứng dụng Web PHP

---

### CHƯƠNG 6. TRIỂN KHAI THỰC NGHIỆM WEB, ĐÁNH GIÁ VÀ HƯỚNG PHÁT TRIỂN *(~6 – 7 trang)*
* **6.1. Môi trường triển khai và thông số thực nghiệm**
  - 6.1.1. Cấu hình phần cứng và hạ tầng máy chủ
  - 6.1.2. Môi trường phần mềm (PHP 8.2, Apache, Microsoft ODBC Driver 18 for SQL Server, SSMS)
* **6.2. Kết quả vận hành tích hợp trên ứng dụng Web PHP**
  - 6.2.1. Phân hệ Khách hàng:
    * Giao diện Trang chủ hiển thị danh sách phim đang chiếu và sắp chiếu
    * Giao diện Chi tiết phim, xem Trailer và lựa chọn lịch chiếu linh hoạt
    * Giao diện sơ đồ ma trận ghế thời gian thực (phân loại ghế Trống, Ghế VIP, Ghế đang chọn, Ghế đã bán)
    * Giao diện Xác nhận đơn đặt vé và thực hiện thanh toán
  - 6.2.2. Phân hệ Quản trị (Admin Dashboard):
    * Giao diện quản lý danh mục Phim và Phòng chiếu
    * Giao diện tạo lịch chiếu và quản lý trạng thái vé
    * Báo cáo thống kê doanh thu theo ngày và theo phim
* **6.3. Đánh giá mức độ hoàn thiện và hiệu năng hệ thống**
  - 6.3.1. Đánh giá tính toàn vẹn và tính nhất quán dữ liệu khi xử lý đồng thời
  - 6.3.2. Đánh giá thời gian phản hồi của các Stored Procedure và View
  - 6.3.3. So sánh hiệu quả trước và sau khi đánh Index
* **6.4. Những hạn chế tồn đọng của hệ thống**
* **6.5. Hướng phát triển và mở rộng đề tài**
  - 6.5.1. Tích hợp Redis Caching cho ma trận ghế thời gian thực
  - 6.5.2. Áp dụng Message Queue (RabbitMQ / Kafka) cho hàng đợi mua vé giờ cao điểm
  - 6.5.3. Tích hợp cổng thanh toán trực tuyến thực tế (VNPay, MoMo, ZaloPay)
  - 6.5.4. Định hướng chuyển dịch sang kiến trúc Microservices

---

* **KẾT LUẬN** *(~1 trang)*
* **TÀI LIỆU THAM KHẢO**
* **PHỤ LỤC MÃ NGUỒN (SQL SCRIPTS)**
  - Phụ lục A: Toàn văn Script DDL tạo bảng, Khóa chính, Khóa ngoại và Index
  - Phụ lục B: Script DML nạp dữ liệu mẫu
  - Phụ lục C: Toàn văn mã nguồn Views, Functions, Stored Procedures và Triggers
  - Phụ lục D: Kịch bản thử nghiệm 4 hiện tượng tương tranh (Lost Update, Dirty Read, Non-repeatable Read, Phantom Read)
  - Phụ lục E: Kịch bản mô phỏng Deadlock và cấu trúc Deadlock Graph XML

---

## 🖼️ DANH MỤC HÌNH ẢNH CHUẨN HÓA (20 HÌNH CHỌN LỌC)

| Ký hiệu | Tên hình ảnh minh họa | Vị trí chương |
| :---: | :--- | :---: |
| **Hình 1.1** | Mô hình kiến trúc phân tầng hệ thống (Client - Web PHP - SQL Server) | Chương 1 |
| **Hình 1.2** | Sơ đồ Use Case tổng thể hệ thống đặt vé xem phim | Chương 1 |
| **Hình 2.1** | Sơ đồ thực thể kết hợp (ERD) hoàn chỉnh của hệ thống | Chương 2 |
| **Hình 2.2** | Lược đồ quan hệ và cấu trúc các bảng trên SQL Server Management Studio (SSMS) | Chương 2 |
| **Hình 2.3** | Cấu trúc cây chỉ mục (Non-Clustered Index) trên bảng `SUAT_CHIEU` | Chương 2 |
| **Hình 3.1** | Kết quả thực thi truy vấn lịch chiếu thông qua View `VW_LichChieuPhim` | Chương 3 |
| **Hình 3.2** | Kết quả tra cứu chi tiết đơn hàng thông qua View `VW_ThongTinDatVe` | Chương 3 |
| **Hình 3.3** | Kết quả thực thi Stored Procedure `SP_T01_DatVe` và thông báo Messages | Chương 3 |
| **Hình 3.4** | Kết quả gọi hàm `FN_TinhTienVe` với các loại ghế và khung giờ khác nhau | Chương 3 |
| **Hình 3.5** | Kiểm chứng Trigger `TRG_CapNhatTrangThaiGhe` tự động cập nhật trạng thái ghế | Chương 3 |
| **Hình 4.1** | Chu trình thực thi giao tác với `COMMIT` và `ROLLBACK` an toàn trong khối Try...Catch | Chương 4 |
| **Hình 4.2** | Đồ thị thứ tự xung đột (**Precedence Graph**) chứng minh tính khả tuần tự xung đột | Chương 4 |
| **Hình 5.1** | Minh chứng mô phỏng hiện tượng Lost Update và kết quả sau khi xử lý bằng khóa | Chương 5 |
| **Hình 5.2** | Minh chứng mô phỏng hiện tượng Dirty Read giữa hai phiên Session trên SSMS | Chương 5 |
| **Hình 5.3** | Minh chứng mô phỏng hiện tượng Non-repeatable Read và khắc phục bằng `REPEATABLE READ` | Chương 5 |
| **Hình 5.4** | Minh chứng mô phỏng hiện tượng Phantom Read và khắc phục bằng `SERIALIZABLE` | Chương 5 |
| **Hình 5.5** | Thông báo lỗi hệ thống `Msg 1205` khi SQL Server phát hiện Deadlock | Chương 5 |
| **Hình 5.6** | Đồ thị khóa chết (**Deadlock Graph**) trích xuất từ SQL Server Extended Events | Chương 5 |
| **Hình 6.1** | Giao diện Web: Trang chủ hiển thị danh sách phim và chọn lịch chiếu | Chương 6 |
| **Hình 6.2** | Giao diện Web: Sơ đồ ma trận chọn ghế thời gian thực và trang Quản trị Admin | Chương 6 |

---

## 📊 DANH MỤC BẢNG BIỂU CHUẨN HÓA (12 BẢNG CHỌN LỌC)

| Ký hiệu | Tên bảng biểu | Vị trí chương |
| :---: | :--- | :---: |
| **Bảng 1.1** | Phân loại ma trận quyền hạn các nhóm người dùng trong hệ thống | Chương 1 |
| **Bảng 1.2** | Bảng đặc tả Use Case nghiệp vụ Đặt vé trực tuyến | Chương 1 |
| **Bảng 2.1** | Danh mục tổng hợp 17 bảng trong cơ sở dữ liệu `QL_RAP_CHIEU_PHIM` | Chương 2 |
| **Bảng 2.2** | Từ điển dữ liệu các bảng giao dịch chính (`SUAT_CHIEU`, `GHE_SUATCHIEU`, `DAT_VE`, `CHI_TIET_DAT_VE`) | Chương 2 |
| **Bảng 2.3** | Danh mục các chỉ mục (Indexes) và mục tiêu tối ưu hóa hiệu năng truy vấn | Chương 2 |
| **Bảng 3.1** | Danh sách tham số đầu vào và đầu ra của các Stored Procedure chính | Chương 3 |
| **Bảng 4.1** | Bảng phân tích bốn thuộc tính ACID trong các quy trình nghiệp vụ hệ thống | Chương 4 |
| **Bảng 4.2** | Ma trận đối chiếu thao tác Đọc / Ghi (Read / Write) của 5 Giao tác chính | Chương 4 |
| **Bảng 4.3** | Lịch trình thực thi đan xen (Schedule) giữa hai giao tác Đặt vé và Hủy vé | Chương 4 |
| **Bảng 5.1** | Bảng so sánh 5 mức cô lập (Isolation Level) và khả năng ngăn ngừa 4 lỗi tương tranh | Chương 5 |
| **Bảng 5.2** | Bảng đối chiếu 4 điều kiện Coffman dẫn đến Deadlock trong bài toán đặt vé | Chương 5 |
| **Bảng 6.1** | Bảng tổng hợp môi trường thực nghiệm và đánh giá thời gian phản hồi hệ thống | Chương 6 |

---

## 🔤 DANH MỤC TỪ VIẾT TẮT CHUYÊN NGHÀNH

| Viết tắt | Từ tiếng Anh / Thuật ngữ gốc | Diễn giải nghĩa tiếng Việt |
| :---: | :--- | :--- |
| **CSDL** | Database | Cơ sở dữ liệu |
| **HQTCSDL** | Database Management System (DBMS) | Hệ quản trị cơ sở dữ liệu |
| **RDBMS** | Relational Database Management System | Hệ quản trị cơ sở dữ liệu quan hệ |
| **SQL** | Structured Query Language | Ngôn ngữ truy vấn có cấu trúc |
| **T-SQL** | Transact-SQL | Ngôn ngữ thủ tục mở rộng của Microsoft SQL Server |
| **SSMS** | SQL Server Management Studio | Môi trường tích hợp quản trị Microsoft SQL Server |
| **DDL** | Data Definition Language | Ngôn ngữ định nghĩa dữ liệu (`CREATE`, `ALTER`, `DROP`) |
| **DML** | Data Manipulation Language | Ngôn ngữ thao tác dữ liệu (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) |
| **PK / FK** | Primary Key / Foreign Key | Khóa chính / Khóa ngoại |
| **ERD** | Entity Relationship Diagram | Sơ đồ thực thể kết hợp |
| **1NF / 2NF / 3NF** | First / Second / Third Normal Form | Các dạng chuẩn dữ liệu 1, 2 và 3 |
| **SP** | Stored Procedure | Thủ tục lưu trữ nội tại trong cơ sở dữ liệu |
| **UDF / FN** | User-Defined Function | Hàm do người dùng định nghĩa |
| **TRG** | Trigger | Bộ kích hoạt tự động theo sự kiện dữ liệu |
| **ACID** | Atomicity, Consistency, Isolation, Durability | Bốn thuộc tính cốt lõi của giao tác dữ liệu |
| **TRAN** | Transaction | Giao tác / Giao dịch cơ sở dữ liệu |
| **MVC** | Model - View - Controller | Mô hình kiến trúc phần mềm ba tầng |
| **PDO** | PHP Data Objects | Lớp trừu tượng truy cập dữ liệu trong môi trường PHP |
| **ODBC** | Open Database Connectivity | Chuẩn giao tiếp kết nối cơ sở dữ liệu độc lập |
| **WFG** | Wait-For Graph | Đồ thị chờ đợi phân tích khóa chết |

---

## 👥 BẢNG TỔNG QUAN PHÂN CHIA NHIỆM VỤ NHÓM (5 THÀNH VIÊN)

| STT | Thành viên phụ trách | Vai trò đảm nhiệm | Nội dung phân công trong Báo cáo | Dung lượng viết | Thư mục tài nguyên trong Repository |
| :---: | :--- | :--- | :--- | :---: | :--- |
| **01** | **Trưởng nhóm (Leader / Dev)** | **Kiến trúc, Web & Tổng hợp** | **Phần Mở đầu + Chương 1 + Chương 6 + Kết luận**<br>• Khảo sát bài toán, Use Case, Kiến trúc MVC PHP - SQL Server<br>• Demo Web, Đánh giá hiệu năng, Hạn chế, Hướng phát triển<br>• Điều phối, chuẩn hóa form mẫu và đóng gói báo cáo | **~9 – 10 trang** | `routes/web.php`, `controllers/`, `views/`, `models/`, `public/`, `config/`, `Full_source_PHP.txt`, `note_txt/Chức năng hệ thống.txt` |
| **02** | **Thành viên B** | **Thiết kế & Cài đặt CSDL** | **Chương 2: Phân tích, Thiết kế & Cài đặt CSDL**<br>• Phân tích thực thể, sơ đồ ERD, Chuẩn hóa 1NF–3NF<br>• 17 Bảng CSDL, Khóa chính/Khóa ngoại, Từ điển dữ liệu<br>• DDL Script, Ràng buộc dữ liệu, Chỉ mục (Index) & Phân quyền<br>• Phụ lục A, B | **~8 – 9 trang** | `database/01_schema/`, `database/02_data/`, `note_txt/Table_SQL.txt`, `note_txt/Quan hệ.txt` |
| **03** | **Thành viên C** | **Lập trình Database Objects** | **Chương 3: Lập trình Đối tượng CSDL**<br>• 2 Views (`VW_LichChieuPhim`, `VW_ThongTinDatVe`)<br>• 5 Stored Procedures (`SP_T01` đến `SP_T05`)<br>• 2 Functions (`FN_TinhTienVe`, `FN_TinhTongTienDatVe`)<br>• 2 Triggers (`TRG_CapNhatTrangThaiGhe`, `TRG_CapNhatTongTien`)<br>• Chụp ảnh minh chứng thực thi từng đối tượng + Phụ lục C | **~8 – 9 trang** | `database/03_objects/`, `database/03_objects/README.md`, `database/README.md` |
| **04** | **Thành viên D** | **Giao tác & Khả tuần tự hóa** | **Chương 4: Quản lý Giao tác & Tính khả tuần tự**<br>• Thuộc tính ACID trong bài toán đặt vé xem phim<br>• Cơ chế `BEGIN TRAN`, `COMMIT`, `ROLLBACK`, `TRY...CATCH`<br>• Phân tích Read/Write của 5 Transaction (T01 – T05)<br>• Schedule, Khả tuần tự xung đột & Đồ thị Precedence Graph<br>• Minh chứng thực nghiệm giao tác trên SSMS + Phụ lục D | **~8 – 9 trang** | `database/04_transactions/`, `database/04_transactions/README.md`, `note_txt/Demo_HQTCSDL.txt` |
| **05** | **Thành viên E** | **Kiểm soát Tương tranh & Khóa chết** | **Chương 5: Kiểm soát Tương tranh & Khóa chết**<br>• 4 lỗi tương tranh: Lost Update, Dirty, Non-repeatable, Phantom Read<br>• 5 Mức cô lập (Isolation Level) và lựa chọn tối ưu<br>• Khóa chết (Deadlock): 4 điều kiện Coffman, kịch bản gây Deadlock<br>• Đồ thị Deadlock Graph XML, Deadlock Priority & Retry Web PHP<br>• Chụp ảnh 2 Session minh chứng thực nghiệm + Phụ lục E | **~8 – 9 trang** | `database/05_concurrency/`, `database/06_deadlock/`, `database/05_concurrency/README.md`, `database/06_deadlock/README.md` |

---

## 🎯 CHECKLIST CHI TIẾT NHIỆM VỤ TỪNG THÀNH VIÊN

### 👤 1. TRƯỞNG NHÓM (LEADER / FULL-STACK DEV)
* **File nộp riêng để duyệt:** `BaoCao_Phan1_Leader_[TenThanhVien].docx` *(Dung lượng ước tính: ~9 – 10 trang)*
* **Tài nguyên tra cứu:**
  - `routes/web.php` (Định tuyến khách hàng, nhân viên, quản trị)
  - `core/` (`Controller.php`, `Model.php`, `Database.php`, `Auth.php`)
  - `controllers/` (12 Controllers), `views/` (Khách hàng, Nhân viên, Admin), `models/`
  - `Full_source_PHP.txt`, `note_txt/Chức năng hệ thống.txt`
* **Checklist nội dung cần viết:**
  - [ ] **Các trang hành chính:** Bìa chính, Bìa phụ, Nhận xét GV, Lời cảm ơn, Mục lục tự động, Danh mục hình ảnh, Danh mục bảng biểu, Danh mục từ viết tắt.
  - [ ] **Phần Mở đầu:**
    - Lý do chọn đề tài hệ thống bán vé xem phim trực tuyến.
    - Mục tiêu, phạm vi nghiên cứu, phương pháp và công nghệ sử dụng.
    - Bố cục báo cáo (tóm lược 6 chương).
  - [ ] **Chương 1. Tổng quan hệ thống và bài toán quản lý:**
    - 1.1 & 1.2: Khảo sát thực tế các cụm rạp và bài toán đặt vé trực tuyến.
    - 1.3: Phân tích 3 nhóm người dùng (Khách hàng, Nhân viên, Quản trị viên).
    - 1.4: Thuyết minh 6 quy trình nghiệp vụ cốt lõi (Phim, Phòng/Ghế, Suất chiếu, Đặt vé, Thanh toán, Hủy vé).
    - 1.5: Kiến trúc phân tầng MVC PHP kết nối SQL Server (Client ➔ Router ➔ Controller ➔ Model ➔ `PDO_SQLSRV` ➔ Database Objects). Vẽ **Hình 1.1**.
    - 1.6: Vẽ sơ đồ Use Case tổng quát (**Hình 1.2**) và lập Bảng 1.1 (Phân quyền), Bảng 1.2 (Đặc tả Use Case Đặt vé).
  - [ ] **Chương 6. Triển khai thực nghiệm Web, Đánh giá và Hướng phát triển:**
    - 6.1: Trình bày môi trường thực nghiệm (PHP 8.2, Apache, Microsoft ODBC Driver 18, SQL Server).
    - 6.2: Chụp ảnh và phân tích màn hình giao diện Web: Trang chủ, Lịch chiếu, Ma trận chọn ghế thời gian thực, Xác nhận thanh toán, Bảng điều khiển Admin Dashboard (**Hình 6.1, Hình 6.2**).
    - 6.3 đến 6.5: Đánh giá kết quả đạt được, thời gian phản hồi (Lập **Bảng 6.1**), những hạn chế tồn đọng và đề xuất hướng phát triển mở rộng (Redis, RabbitMQ, Cổng thanh toán trực tuyến).
  - [ ] **Kết luận & Tài liệu tham khảo:** Viết tổng kết đề tài và danh mục tài liệu tham khảo chuẩn khoa học.
  - [ ] **Trách nhiệm Tổng hợp & Định dạng:** Ghép nối các file `.docx` của 4 thành viên thành một tài liệu duy nhất, rà soát tính nhất quán số hiệu hình ảnh/bảng biểu, tạo mục lục tự động và xuất bản file PDF hoàn thiện.

---

### 👤 2. THÀNH VIÊN B (PHÂN TÍCH, THIẾT KẾ & CÀI ĐẶT CƠ SỞ DỮ LIỆU)
* **File nộp riêng để duyệt:** `BaoCao_Phan2_ThanhVienB_[TenThanhVien].docx` *(Dung lượng ước tính: ~8 – 9 trang)*
* **Tài nguyên tra cứu:**
  - Script DDL: `database/01_schema/SQL_v.0.2.sql`
  - Script DML: `database/02_data/INSERT_v0.2_final.sql`
  - Ghi chú: `note_txt/Table_SQL.txt`, `note_txt/Quan hệ.txt`
* **Checklist nội dung cần viết:**
  - [ ] **Chương 2. Phân tích, thiết kế và cài đặt cơ sở dữ liệu:**
    - 2.1 & 2.2: Phân tích yêu cầu lưu trữ thông tin và xác định các thực thể. Vẽ sơ đồ thực thể kết hợp ERD chuẩn hóa (**Hình 2.1**).
    - 2.3: Quá trình chuẩn hóa dữ liệu: Trình bày chi tiết lý thuyết và các bước biến đổi từ dữ liệu thô đạt chuẩn 1NF, 2NF và 3NF (chứng minh loại bỏ dị thường thêm, xóa, sửa).
    - 2.4: Lược đồ CSDL quan hệ: Lập **Bảng 2.1** danh mục 17 bảng dữ liệu, phân tích Khóa chính, Khóa ngoại và chụp ảnh lược đồ quan hệ trên SSMS (**Hình 2.2**).
    - 2.5: Lập **Bảng 2.2** Từ điển dữ liệu cho các bảng cốt lõi (`PHIM`, `SUAT_CHIEU`, `GHE`, `GHE_SUATCHIEU`, `DAT_VE`, `CHI_TIET_DAT_VE`, `HOA_DON`) với các cột: Tên trường, Kiểu dữ liệu, Khóa, Ràng buộc, Diễn giải.
    - 2.6: Trình bày cấu trúc DDL tạo bảng, thiết lập các ràng buộc toàn vẹn dữ liệu (PK, FK, UNIQUE Email/Số điện thoại, CHECK Giá vé > 0, CHECK Giờ kết thúc > Giờ bắt đầu, DEFAULT trạng thái) và nạp dữ liệu mẫu.
    - 2.7: Tối ưu hóa truy vấn với Index: Phân tích Clustered Index và Non-Clustered Index trên các cột tìm kiếm thường xuyên. Lập **Bảng 2.3** danh mục Index và vẽ minh họa cấu trúc cây Index (**Hình 2.3**).
    - 2.8: Phân quyền bảo mật dữ liệu: Trình bày mô hình Database Roles (`db_owner`, `Role_NhanVien`, `Role_WebApp`) và các câu lệnh `GRANT` / `REVOKE` tương ứng.
  - [ ] **Biên tập Phụ lục A & B:** Đóng gói toàn bộ Script DDL tạo bảng, Script Index và Script DML nạp dữ liệu mẫu vào phần Phụ lục.

---

### 👤 3. THÀNH VIÊN C (LẬP TRÌNH ĐỐI TƯỢNG CƠ SỞ DỮ LIỆU)
* **File nộp riêng để duyệt:** `BaoCao_Phan3_ThanhVienC_[TenThanhVien].docx` *(Dung lượng ước tính: ~8 – 9 trang)*
* **Tài nguyên tra cứu:**
  - Script SQL Objects: `database/03_objects/` (`SQL_VM_01.sql`, `SQL_VM_02.sql`, `SQL_FN_01.sql`, `SQL_FN_02.sql`, `SQL_TRG_01.sql`, `SQL_TRG_02.sql`)
  - Tài liệu hướng dẫn: `database/03_objects/README.md`, `database/README.md`
  - Kết nối Backend PHP Model: `models/Showtime.php`, `models/Booking.php`
* **Checklist nội dung cần viết:**
  - [ ] **Chương 3. Lập trình các đối tượng cơ sở dữ liệu (Database Objects):**
    - 3.1: Giới thiệu vai trò của lập trình T-SQL trong việc đóng gói quy tắc nghiệp vụ tại máy chủ cơ sở dữ liệu.
    - 3.2: **Lập trình View (Khung nhìn):**
      * Thuyết minh mục đích bảo mật, trừu tượng hóa truy vấn phức tạp của View.
      * Phân tích mã nguồn View `VW_LichChieuPhim` (kết nối `PHIM`, `SUAT_CHIEU`, `PHONG_CHIEU`, `RAP_CHIEU`). Chụp ảnh kết quả chạy lệnh `SELECT * FROM VW_LichChieuPhim` (**Hình 3.1**).
      * Phân tích mã nguồn View `VW_ThongTinDatVe` (tổng hợp hóa đơn, thông tin khách hàng, số ghế). Chụp ảnh kết quả truy vấn (**Hình 3.2**).
    - 3.3: **Lập trình Stored Procedure (Thủ tục lưu trữ):**
      * Trình bày ưu điểm về hiệu năng biên dịch trước và an toàn tham số của SP.
      * Lập **Bảng 3.1** tổng hợp danh sách 5 SP kèm tham số đầu vào/ra.
      * Thuyết minh chi tiết giải thuật, luồng xử lý và đoạn mã nguồn T-SQL chính của 5 SP:
        1. `SP_T01_DatVe`: Kiểm tra ghế trống ➔ Đổi trạng thái 'GiuCho' ➔ Sinh mã đơn đặt vé.
        2. `SP_T02_ThanhToan`: Cập nhật trạng thái đơn đặt 'Đã thanh toán' ➔ Tạo bản ghi `THANH_TOAN` ➔ Tích lũy điểm thưởng cho khách hàng.
        3. `SP_T03_HuyVe`: Hủy đơn đặt vé quá hạn thanh toán ➔ Trả lại trạng thái ghế 'Trong'.
        4. `SP_T04_TaoSuatChieu`: Kiểm tra xung đột lịch chiếu trong phòng ➔ Tự động sinh danh sách bản ghi ghế cho suất chiếu.
        5. `SP_T05_DangKyKhachHang`: Đăng ký đồng bộ tài khoản người dùng và thông tin cá nhân khách hàng.
      * Chụp ảnh thực thi lệnh `EXEC SP_T01_DatVe` và thông báo kết quả thực tế trên SSMS (**Hình 3.3**).
    - 3.4: **Lập trình Function (Hàm người dùng):**
      * Phân tích hàm `FN_TinhTienVe`: Thuật toán tính đơn giá vé dựa trên loại ghế (Ghế thường, Ghế VIP, Ghế đôi) kết hợp phụ thu khung giờ/ngày lễ. Chụp ảnh kết quả gọi hàm (**Hình 3.4**).
      * Phân tích hàm `FN_TinhTongTienDatVe`: Tính tổng tiền toàn bộ vé trong một đơn đặt sau khi trừ chiết khấu.
    - 3.5: **Lập trình Trigger (Bộ kích hoạt):**
      * Cơ chế kích hoạt tự động với bảng ảo `INSERTED` và `DELETED`.
      * Phân tích Trigger `TRG_CapNhatTrangThaiGhe`: Bắt sự kiện chèn vào bảng `CHI_TIET_DAT_VE` để tự động chuyển trạng thái `GHE_SUATCHIEU` thành 'DaDat'.
      * Phân tích Trigger `TRG_CapNhatTongTien`: Tự động tính lại tổng tiền đơn vé khi phát sinh thay đổi chi tiết.
      * Chụp ảnh kịch bản kiểm chứng: Chèn dữ liệu thử nghiệm và chứng minh Trigger tự kích hoạt cập nhật trạng thái dữ liệu chính xác (**Hình 3.5**).
  - [ ] **Biên tập Phụ lục C:** Toàn văn mã nguồn T-SQL của 2 View, 5 SP, 2 Function và 2 Trigger.

---

### 👤 4. THÀNH VIÊN D (GIAO TÁC & TÍNH KHẢ TUẦN TỰ)
* **File nộp riêng để duyệt:** `BaoCao_Phan4_ThanhVienD_[TenThanhVien].docx` *(Dung lượng ước tính: ~8 – 9 trang)*
* **Tài nguyên tra cứu:**
  - Script Transactions: `database/04_transactions/` (`SQL_T01_2.sql` đến `SQL_T05_2.sql`)
  - Hướng dẫn thuyết minh: `database/04_transactions/README.md`, `note_txt/Demo_HQTCSDL.txt`
  - Mô hình gọi từ PHP: `models/Booking.php`, `models/Payment.php`, `models/Showtime.php`
* **Checklist nội dung cần viết:**
  - [ ] **Chương 4. Quản lý giao tác và tính khả tuần tự:**
    - 4.1: Khái niệm Transaction và phân tích bản chất 4 thuộc tính **ACID** trong bài toán đặt vé rạp chiếu phim. Lập **Bảng 4.1** phân tích tính Nguyên tố, Nhất quán, Cô lập và Bền vững của từng nghiệp vụ.
    - 4.2: Kỹ thuật kiểm soát giao tác trong SQL Server:
      * Cấu trúc lệnh `BEGIN TRANSACTION`, `COMMIT TRANSACTION`, `ROLLBACK TRANSACTION`.
      * Cơ chế bẫy lỗi toàn vẹn với khối `BEGIN TRY ... BEGIN CATCH`.
      * Sử dụng hàm `XACT_STATE()` để kiểm tra trạng thái giao tác (`1`: commit được, `-1`: bắt buộc rollback) để tránh tình trạng Uncommittable Transaction.
      * Vẽ **Hình 4.1** chu trình thực thi giao tác với Commit và Rollback an toàn.
    - 4.3: Phân tích 5 Giao tác nghiệp vụ cốt lõi (T01 đến T05):
      * Thuyết minh chi tiết các bước thực hiện của từng Transaction.
      * Lập **Bảng 4.2** phân tích danh mục các thao tác Đọc ($r$) và Ghi ($w$) trên các bảng dữ liệu tương ứng.
    - 4.4: **Tính khả tuần tự (Serializability):**
      * Khái niệm Schedule: Lịch trình tuần tự (Serial) so với Lịch trình đan xen (Interleaved).
      * Phân tích các cặp thao tác xung đột: $r_i(x) - w_j(x)$, $w_i(x) - r_j(x)$, $w_i(x) - w_j(x)$.
      * Lập **Bảng 4.3** mô tả một lịch trình đan xen điển hình giữa Giao tác Đặt vé ($T_1$) và Giao tác Hủy vé ($T_2$).
      * Xây dựng Đồ thị thứ tự xung đột (**Precedence Graph**): Biểu diễn đỉnh là các giao tác, cung có hướng thể hiện thứ tự xung đột trên các hạng mục dữ liệu (`GheSuatChieu_ID`, `DatVe_ID`).
      * Vẽ **Hình 4.2** đồ thị Precedence Graph và chứng minh đồ thị không có chu trình (Acyclic) ➔ Lịch trình đạt tính khả tuần tự xung đột.
      * Giới thiệu khái niệm Khả tuần tự theo góc nhìn (View Serializability) và đối chiếu với Conflict Serializability.
    - 4.5: Thực nghiệm kịch bản giao tác trên SQL Server Management Studio:
      * Chụp ảnh chạy giao tác Đặt vé thành công kèm lệnh Commit.
      * Chụp ảnh kịch bản gây lỗi vi phạm toàn vẹn dữ liệu và chứng minh hệ thống tự động Rollback hoàn trả dữ liệu nguyên vẹn như trước khi giao tác bắt đầu.
  - [ ] **Biên tập Phụ lục D:** Toàn bộ mã nguồn T-SQL của 5 kịch bản Transaction (T01 – T05) và Script lịch trình tuần tự hóa.

---

### 👤 5. THÀNH VIÊN E (KIỂM SOÁT TƯƠNG TRANH & KHÓA CHẾT DEADLOCK)
* **File nộp riêng để duyệt:** `BaoCao_Phan5_ThanhVienE_[TenThanhVien].docx` *(Dung lượng ước tính: ~8 – 9 trang)*
* **Tài nguyên tra cứu:**
  - Thư mục Concurrency: `database/05_concurrency/` (`LOST_UPDATE/`, `DIRTY_READ/`, `NON-REPEATABLE_READ/`, `PHANTOM_READ/`)
  - Thư mục Deadlock: `database/06_deadlock/` (`01_2NV_DatVe/`, `02_DatVe_ThanhToan/`, `03_HuyVe_DatLai/`, `04_SuatChieu_DatVe/`, `05_KhachHang_DatVe/`)
  - Hướng dẫn thực nghiệm: `database/05_concurrency/README.md`, `database/06_deadlock/README.md`, `database/README.md`
* **Checklist nội dung cần viết:**
  - [ ] **Chương 5. Kiểm soát tương tranh và xử lý khóa chết:**
    - 5.1: Đặt vấn đề tương tranh dữ liệu trong hệ thống bán vé xem phim khi nhiều người dùng cùng tranh chấp tài nguyên ghế trong cùng một thời điểm.
    - 5.2: **Bốn hiện tượng tương tranh kinh điển và Thực nghiệm trên SQL Server:**
      * Thuyết minh chi tiết bản chất kỹ thuật, kịch bản phát sinh và hậu quả dữ liệu của 4 hiện tượng.
      * **Lost Update (Mất cập nhật):** Mô tả kịch bản hai khách hàng cùng đặt một ghế. Chụp ảnh 2 Session minh chứng lỗi và kết quả sau khi khắc phục bằng cơ chế khóa thích hợp (**Hình 5.1**).
      * **Dirty Read (Đọc rác):** Mô tả kịch bản một phiên đọc dữ liệu ghế đang được giữ bởi giao tác khác chưa commit rồi bị hủy. Chụp ảnh 2 Session minh chứng lỗi ở mức `READ UNCOMMITTED` và khắc phục bằng `READ COMMITTED` (**Hình 5.2**).
      * **Non-repeatable Read (Đọc không lặp lại):** Mô tả kịch bản giá vé bị sửa đổi giữa hai lần đọc của cùng một giao tác. Chụp ảnh minh chứng lỗi và khắc phục bằng mức cô lập `REPEATABLE READ` (**Hình 5.3**).
      * **Phantom Read (Bóng ma dữ liệu):** Mô tả hiện tượng xuất hiện thêm bản ghi suất chiếu mới trong cùng khoảng thời gian tìm kiếm. Chụp ảnh minh chứng lỗi và khắc phục bằng mức `SERIALIZABLE` (**Hình 5.4**).
    - 5.3: **Các mức độ cô lập (Isolation Levels):**
      * Phân tích cơ chế và bảng ma trận đánh giá 5 mức cô lập trong SQL Server. Lập **Bảng 5.1**.
      * Phân tích trade-off giữa tính toàn vẹn dữ liệu và thông lượng xử lý của hệ thống; đề xuất mức cô lập tối ưu cho từng nghiệp vụ.
    - 5.4: **Khóa chết (Deadlock) và Kỹ thuật xử lý:**
      * Định nghĩa Deadlock và phân tích 4 điều kiện Coffman dẫn đến Deadlock trong bài toán đặt vé. Lập **Bảng 5.2**.
      * Trình bày kịch bản tạo Deadlock kinh điển: Tranh chấp tài nguyên chéo giữa hai Session trên bảng `DAT_VE` và bảng `GHE_SUATCHIEU`.
      * Cơ chế phát hiện Deadlock của SQL Server (Lock Monitor chu kỳ 5s) và mã lỗi thông báo `Msg 1205`. Chụp ảnh màn hình thông báo lỗi (**Hình 5.5**).
      * Cơ chế chỉ định nạn nhân giải phóng khóa (`SET DEADLOCK_PRIORITY LOW / NORMAL / HIGH`).
      * Trích xuất và phân tích đồ thị khóa chết (**Deadlock Graph XML**) từ SQL Server Extended Events (**Hình 5.6**).
    - 5.5: **Giải pháp phòng chống và khắc phục Deadlock đa tầng:**
      * Nguyên tắc thiết kế tầng CSDL (truy cập tài nguyên theo thứ tự cố định, giữ giao dịch ngắn gọn).
      * Phân tích mã nguồn thuật toán tự động thử lại (**Deadlock Retry Logic**) được lập trình bằng vòng lặp bẫy lỗi ngoại lệ PDO (`SQLSTATE 40001` / Driver error `1205`) tại tầng Backend PHP Controller.
  - [ ] **Biên tập Phụ lục E:** Toàn bộ Script mô phỏng 4 hiện tượng tương tranh và kịch bản tạo Deadlock kèm file XML đồ thị khóa chết.

---

## 📏 QUY CHUẨN ĐỊNH DẠNG FILE WORD HỌC THUẬT (BẮT BUỘC)

Nhằm đảm bảo tính thẩm mỹ, chuyên nghiệp và đồng bộ khi ghép 5 file thành tài liệu báo cáo duy nhất đạt dung lượng **40 – 50 trang**, tất cả thành viên bắt buộc phải tuân thủ các thông số kỹ thuật sau:

### 1. Thông số trang in và căn lề (Page Setup):
* **Khổ giấy:** A4 (210 mm × 297 mm), in một mặt.
* **Căn lề (Margins):**
  - Cề Trái (Left): **3.0 cm** *(phục vụ đóng gáy sách)*
  - Lề Phải (Right): **2.0 cm**
  - Lề Trên (Top): **2.0 cm**
  - Lề Dưới (Bottom): **2.0 cm**

### 2. Font chữ và dãn cách (Typography & Spacing):
* **Font chữ tiêu chuẩn:** **Times New Roman** thống nhất toàn bộ tài liệu.
* **Cỡ chữ & Định dạng nội dung thường (Body Text):**
  - Cỡ chữ: **13 pt**
  - Căn lề: Căn đều hai bên (**Justify**)
  - Dãn dòng (Line spacing): **1.3 lines** (hoặc `Multiple 1.35`)
  - Dãn đoạn (Paragraph spacing): Before: **0 pt**, After: **4 pt – 6 pt**
  - Thụt đầu dòng dòng đầu tiên (First line indent): **1.0 cm** (hoặc `0.4 inch`)
* **Định dạng tiêu đề mục (Headings):**
  - **Heading 1 (Tên Chương):** Font chữ HOA, **16 pt**, Đậm, Căn giữa. *(Ví dụ: **CHƯƠNG 2. PHÂN TÍCH, THIẾT KẾ VÀ CÀI ĐẶT CƠ SỞ DỮ LIỆU**)*
  - **Heading 2 (Mục cấp 1):** **14 pt**, Đậm, Căn trái. *(Ví dụ: **2.3. Quá trình chuẩn hóa cơ sở dữ liệu**)*
  - **Heading 3 (Mục cấp 2):** **13 pt**, Đậm - Nghiêng, Căn trái. *(Ví dụ: ***2.3.2. Đưa dữ liệu về Dạng chuẩn 1 (1NF)***)*
  - **Heading 4 (Mục cấp 3 nếu có):** **13 pt**, Nghiêng, Căn trái.

### 3. Quy chuẩn trình bày Hình ảnh, Bảng biểu và Khối mã nguồn:
* **Hình ảnh (Figures):**
  - Đặt căn giữa trang, độ phân giải sắc nét, kích thước chiếm từ 60% – 85% chiều rộng trang văn bản.
  - Chú thích tên hình đặt **BÊN DƯỚI** hình ảnh, căn giữa, font chữ nghiêng, đánh số theo số thứ tự chương: `Hình [SốChương].[SốThứTự]: [Tên hình]`.  
    *(Ví dụ: *Hình 4.2: Đồ thị thứ tự xung đột (Precedence Graph) chứng minh tính khả tuần tự*)*
* **Bảng biểu (Tables):**
  - Đặt căn giữa trang, các cột căn chỉnh hợp lý (chữ căn trái, số liệu căn giữa/phải, tiêu đề cột căn giữa in đậm).
  - Chú thích tên bảng đặt **BÊN TRÊN** bảng, căn giữa, font chữ đậm, đánh số theo số thứ tự chương: `Bảng [SốChương].[SốThứTự]: [Tên bảng]`.  
    *(Ví dụ: **Bảng 5.1: Bảng so sánh 5 mức cô lập trong SQL Server**)*
* **Khối mã nguồn (SQL Code Snippets):**
  - Đặt trong một bảng đơn gồm **1 ô (Single-cell table)** bo viền xám mỏng.
  - Màu nền ô: Xám nhạt (`#F2F4F7`).
  - Font chữ: **Consolas** hoặc **Courier New**, cỡ chữ **10 pt** hoặc **10.5 pt**, dãn dòng `Single` để tiết kiệm diện tích.

### 4. Quy ước nộp bài nội bộ nhóm:
* Mỗi thành viên soạn thảo đúng phần được giao theo cấu trúc mục lục trên, đặt tên file theo cú pháp:
  1. `BaoCao_Phan1_Leader_[HoVaTen].docx`
  2. `BaoCao_Phan2_ThanhVienB_[HoVaTen].docx`
  3. `BaoCao_Phan3_ThanhVienC_[HoVaTen].docx`
  4. `BaoCao_Phan4_ThanhVienD_[HoVaTen].docx`
  5. `BaoCao_Phan5_ThanhVienE_[HoVaTen].docx`
* Nộp file Word đính kèm thư mục ảnh chụp chất lượng cao cho Trưởng nhóm trước hạn chót để thực hiện tổng hợp và kiểm tra chéo kỹ thuật.

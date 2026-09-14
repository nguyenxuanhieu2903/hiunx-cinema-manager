<?php

require_once __DIR__ . '/../core/Model.php';

class Customer extends Model
{
    /**
     * Lấy danh sách tất cả khách hàng
     */
    public function getAll(): array
    {
        $sql = "
            SELECT
                MaKhachHang,
                HoTen,
                SoDienThoai,
                Email,
                DiemTichLuy
            FROM KHACH_HANG
            ORDER BY MaKhachHang
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    /**
     * Tìm một khách hàng theo mã
     */
    public function findById(int $maKhachHang): ?array
    {
        $sql = "
            SELECT
                MaKhachHang,
                HoTen,
                SoDienThoai,
                Email,
                DiemTichLuy
            FROM KHACH_HANG
            WHERE MaKhachHang = :maKhachHang
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':maKhachHang',
            $maKhachHang,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $customer = $stmt->fetch();

        return $customer ?: null;
    }

    /**
     * Đăng ký khách hàng mới
     *
     * Gọi Stored Procedure:
     * SP_T05_DangKyKhachHang
     *
     * SP tự xử lý:
     * - Validation dữ liệu
     * - Kiểm tra trùng mã khách hàng
     * - Kiểm tra trùng số điện thoại
     * - Kiểm tra trùng email
     * - Kiểm tra trùng tên đăng nhập
     * - Kiểm tra trùng mã tài khoản
     * - Kiểm tra ROLE CUSTOMER
     * - INSERT KHACH_HANG
     * - INSERT TAI_KHOAN
     * - COMMIT / ROLLBACK
     */
    public function register(
        int $maKhachHang,
        string $hoTen,
        string $soDienThoai,
        ?string $email,
        int $maTaiKhoan,
        string $tenDangNhap,
        string $matKhauHash
    ): array {
        $sql = "
            EXEC SP_T05_DangKyKhachHang
                @MaKhachHang = :maKhachHang,
                @HoTen = :hoTen,
                @SoDienThoai = :soDienThoai,
                @Email = :email,
                @MaTaiKhoan = :maTaiKhoan,
                @TenDangNhap = :tenDangNhap,
                @MatKhauHash = :matKhauHash
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':maKhachHang',
            $maKhachHang,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':hoTen',
            $hoTen,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':soDienThoai',
            $soDienThoai,
            PDO::PARAM_STR
        );

        if ($email === null || trim($email) === '') {
            $stmt->bindValue(
                ':email',
                null,
                PDO::PARAM_NULL
            );
        } else {
            $stmt->bindValue(
                ':email',
                $email,
                PDO::PARAM_STR
            );
        }

        $stmt->bindValue(
            ':maTaiKhoan',
            $maTaiKhoan,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':tenDangNhap',
            $tenDangNhap,
            PDO::PARAM_STR
        );

        $stmt->bindValue(
            ':matKhauHash',
            $matKhauHash,
            PDO::PARAM_STR
        );

        $stmt->execute();

        $customer = $stmt->fetch();

        if (!$customer) {
            throw new RuntimeException(
                'Đăng ký khách hàng thất bại.'
            );
        }

        return $customer;
    }

    /**
     * Lấy mã khách hàng và mã tài khoản tiếp theo để đăng ký
     */
    public function getNextCustomerAndAccountId(): array
    {
        $khStmt = $this->db->query("SELECT ISNULL(MAX(MaKhachHang), 0) + 1 AS NextKhachHang FROM KHACH_HANG");
        $tkStmt = $this->db->query("SELECT ISNULL(MAX(MaTaiKhoan), 0) + 1 AS NextTaiKhoan FROM TAI_KHOAN");

        return [
            'maKhachHang' => (int) $khStmt->fetchColumn(),
            'maTaiKhoan'  => (int) $tkStmt->fetchColumn()
        ];
    }
}


<?php

require_once __DIR__ . '/../core/Model.php';

class User extends Model
{
    /**
     * Tìm tài khoản theo tên đăng nhập.
     */
    public function findByUsername(string $username): ?array
    {
        $sql = "
            SELECT
                TK.MaTaiKhoan,
                TK.TenDangNhap,
                TK.MatKhauHash,
                TK.TrangThaiTaiKhoan,
                TK.NgayTao,

                R.MaRole,
                R.TenRole,
                R.MoTaRole,

                TK.MaKhachHang,
                TK.MaNhanVien,

                KH.HoTen AS HoTenKhachHang,
                NV.HoTen AS HoTenNhanVien

            FROM TAI_KHOAN TK

            INNER JOIN ROLE R
                ON R.MaRole = TK.MaRole

            LEFT JOIN KHACH_HANG KH
                ON KH.MaKhachHang = TK.MaKhachHang

            LEFT JOIN NHAN_VIEN NV
                ON NV.MaNhanVien = TK.MaNhanVien

            WHERE TK.TenDangNhap = :username
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':username',
            $username,
            PDO::PARAM_STR
        );

        $stmt->execute();

        $user = $stmt->fetch();

        return $user ?: null;
    }
}
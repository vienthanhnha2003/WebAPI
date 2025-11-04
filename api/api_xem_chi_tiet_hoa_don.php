<?php
require 'db.php';

$id = $_GET['id'];

$sql = "SELECT hd.MaHD, hd.NgayLap, kh.HoTen AS TenKH, nv.HoTen AS TenNV, hd.TongTien
        FROM HOADON hd
        JOIN KHACHHANG kh ON hd.MaKH = kh.MaKH
        JOIN NHANVIEN nv ON hd.MaNV = nv.MaNV
        WHERE hd.MaHD = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$hoadon = $result->fetch_assoc();

$sql2 = "SELECT ct.MaThuoc, t.TenThuoc, ct.SoLuong, ct.DonGia, ct.ThanhTien
         FROM CHITIETHOADON ct
         JOIN THUOC t ON ct.MaThuoc = t.MaThuoc
         WHERE ct.MaHD = ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i", $id);
$stmt2->execute();
$res2 = $stmt2->get_result();

$chitiet = [];
while ($row = $res2->fetch_assoc()) {
    $chitiet[] = $row;
}

echo json_encode([
    "HoaDon" => $hoadon,
    "ChiTiet" => $chitiet
]);
?>

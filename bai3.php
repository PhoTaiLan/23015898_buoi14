<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính toán và Phân loại Tour</title>
</head>
<body>
    <h1>Chi tiết đặt tour</h1>
    <?php
        $tenTour = "Tour Phú Quốc nghỉ dưỡng";
        $giaTour = 4500000;
        $soNguoi = 4;

        if ($soNguoi <= 0) {
            echo "<p style='color:red;'>Số người không hợp lệ</p>";
        } else {
            $tongTien = $giaTour * $soNguoi;
            
            // Phân loại tour
            if ($giaTour < 2000000) {
                $phanLoai = "Tour tiết kiệm";
            } elseif ($giaTour <= 4000000) {
                $phanLoai = "Tour tiêu chuẩn";
            } else {
                $phanLoai = "Tour cao cấp";
            }

            echo "<h3>Tên tour: $tenTour</h3>";
            echo "<p>Số lượng khách: $soNguoi người</p>";
            echo "<p>Tổng tiền thanh toán: <strong>" . number_format($tongTien, 0, ',', '.') . " VNĐ</strong></p>";
            echo "<p>Phân loại: <em>$phanLoai</em></p>";
        }
    ?>
</body>
</html>
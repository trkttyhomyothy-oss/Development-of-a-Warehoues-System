<?php
$host     = "localhost";
$user     = "root";
$password = "";
$db_name  = "db_stock1";

$conn = mysqli_connect($host, $user, $password, $db_name);
if (!$conn) {
    echo ("ເຊື່ອມຕໍ່ຖານຂໍ້ມູນໄດ້: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");
?>
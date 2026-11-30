<?php 
$_SERVER = "localhost";
$usesr = "root";
$password = "";
$db_name = "db_stock1";
$conn = mysqli_connect($_SERVER, $usesr, $password, $db_name);
mysqli_set_charset($conn,"utf8");
if($conn){
    echo "ເຊື່ອມໂຍງສຳເລັດ";
}else{
    echo "ເຊື່ອມໂຍງບໍ່ສຳເລັດ";
}
?>
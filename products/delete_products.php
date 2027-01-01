<?php
/** @var mysqli $conn*/
include("connect.php");
$id = $_GET['prod_id']??"";
$delete = mysqli_query($conn, "delete from products where prod_id='$id' ");
if($delete){
    echo "
    <script>
    alert('ລົບຂໍ້ມູນສຳເລັດ');
    location='select_products.php';
    </script>
    ";
}else{
    echo "
    <script>
    alert('ລົບຂໍ້ມູນບໍ່ສຳເລັດ');
    location='select_products.php';
    </script>
    ";
}
?>
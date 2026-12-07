<?php
/** @var mysqli $conn*/
include("connect.php");
$id = $_GET['cate_id'];
$delete = mysqli_query($conn, "delete from categories where cate_id='$id' ");
if($delete){
    echo "
    <script>
    alert('ລົບຂໍ້ມູນສຳເລັດ');
    location='select_categories.php';
    </script>
    ";
}
else{
    echo "
    <script>
    alert('ລົບຂໍ້ມູນບໍ່ສຳເລັດ');
    location='select_categories.php';
    </script>
    ";
}
?>
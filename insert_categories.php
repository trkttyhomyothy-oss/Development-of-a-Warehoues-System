
<?php

include('./connect.php');
/** @var mysqli $conn*/
$cate_name = $_GET['cate_name'];
$remark = $_GET['remark'];

$select = mysqli_query($conn, "select * from categories where cate_name = '$cate_name'");
$check = mysqli_num_rows($select);
if ($check <> 0) {
    echo "
    <script>
        swal.fire({
        
        icon : 'error',
        text : 'ປະເພດສິນຄ້ານີ້ມີແລ້ວ'

        });
    </script>
    
    ";
} else {
    $insert = mysqli_query($conn, "insert into categories set cate_name = '$cate_name' , remark = '$remark';");
    if ($insert) {
        echo "
    <script>
        swal.fire({
        icon : 'success',
        text : 'ບັນທຶກສຳເລັດ'

        });
    </script>
    
    ";
    } else {
        echo "ບັນທຶກລົ້ມເຫຼວ";
    }
}
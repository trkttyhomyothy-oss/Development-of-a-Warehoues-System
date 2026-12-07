<?php
include('connect.php');
/** @var mysqli $conn */

// ຮັບຄ່າ (ໃຊ້ mysqli_real_escape_string ປ້ອງກັນ SQL Injection)
$prod_id  = mysqli_real_escape_string($conn, $_GET['prod_id']);
$cate_id  = mysqli_real_escape_string($conn, $_GET['cate_id']);
$pro_name = mysqli_real_escape_string($conn, $_GET['pro_name']);
$qty      = mysqli_real_escape_string($conn, $_GET['qty']);
$bprice   = mysqli_real_escape_string($conn, $_GET['bprice']);
$sprice   = mysqli_real_escape_string($conn, $_GET['sprice']);
$remard   = mysqli_real_escape_string($conn, $_GET['remard']);

// ກວດລະຫັດສິນຄ້າຊ້ຳ
$select = mysqli_query($conn, "select * from products where prod_id = '$prod_id'");
$check  = mysqli_num_rows($select);

if ($check <> 0) {
    echo "
    <script>
        swal.fire({
            icon : 'error',
            text : 'ລະຫັດສິນຄ້ານີ້ມີແລ້ວ'
        });
    </script>
    ";
} else {
    $insert = mysqli_query($conn, "insert into products set
        prod_id  = '$prod_id',
        cate_id  = '$cate_id',
        pro_name = '$pro_name',
        qty      = '$qty',
        bprice   = '$bprice',
        sprice   = '$sprice',
        remard   = '$remard'");

    if ($insert) {
        echo "
        <script>
            swal.fire({
                icon : 'success',
                text : 'ບັນທຶກສຳເລັດ'
            });
            $('.reset').click();
        </script>
        ";
    } else {
        echo "ບັນທຶກລົ້ມເຫຼວ";
    }
}
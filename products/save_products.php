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

    $insert= mysqli_query($conn, "UPDATE products set 
        cate_id  = '$cate_id',
        pro_name = '$pro_name',
        qty      = '$qty',
        bprice   = '$bprice',
        sprice   = '$sprice',
        remard   = '$remard'
        where prod_id ='$prod_id' "); 
    if ($insert) {
        echo "
        <script>
            swal.fire({
                icon : 'success',
                text : 'ບັນທຶກສຳເລັດ'
            }).then(function(r){
            if(r.isConfirmed){
            location = 'select_products.php'
            }
        });
        </script>
        ";
    } else {
        echo "ບັນທຶກລົ້ມເຫຼວ";
    }

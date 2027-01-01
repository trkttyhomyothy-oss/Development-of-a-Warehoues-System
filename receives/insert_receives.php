<?php

/**@var mysqli $conn */
include('connect.php');
$prod_id = $_GET['prod_id'];
$r_qty = $_GET['r_qty'];
$r_bprice = $_GET['r_bprice'];
$r_amount = $_GET['r_amount'];
$remark = $_GET['remark'];
$sql = mysqli_query($conn, "
insert into receives(prod_id,r_qty,r_bprice,r_amount,r_date,
r_time,remark)values ('$prod_id','$r_qty','$r_bprice','$r_amount',
curdate(),curtime(),'$remark') ");

if ($sql) {
    mysqli_query($conn, "update products set qty=qty+'$r_qty',bprice='$r_bprice' where 
    prod_id='$prod_id' ");
    echo "<script>
    Swal.fire({
        position: 'top',
        icon: 'success',
        title: 'ບັນທຶກສຳເລັດ',
        showConfirmButton: false,
        timer: 1500
    });
    window.setTimeout(function(){
        location.reload();
    }, 1500);
    </script>";
}

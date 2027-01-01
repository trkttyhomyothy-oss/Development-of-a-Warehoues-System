<?php
/**@var mysqli $conn */
include('connect.php');
$prod_id = $_GET['prod_id']??"";
$o_qty = $_GET['o_qty']??"";
$o_sprice = $_GET['o_sprice']??"";
$o_amount = $_GET['o_amount']??"";
$remark = $_GET['remark']??"";

// ການເຮັດຄຳສັ່ງກວດສອບຈຳນວນສິນຄ້າ ເພື່ອໃນກໍລະນີບໍ່ພໍຂາຍ
$select2 = mysqli_query($conn, "select qty from products where prod_id='$prod_id' and qty=$o_qty  ");
$check = mysqli_num_rows($select2);
if($check <> 0){
    echo "<script> 
    Swal.fire({
    icon: 'error',
    title: 'ສິນຄ້າບໍ່ພໍຂາຍ(ໄກ້ໝົດ)',
    confirmButtonText:'Ok',
    time: 1500,
    });
    </script>";
}else{
    $select = mysqli_query($conn,"insert into orders
        (prod_id, o_qty, o_sprice, o_amount, o_date, o_time, remark)
        values ('$prod_id', '$o_qty', '$o_sprice', '$o_amount', curdate(), curtime(), '$remark')");

if($select ){
    mysqli_query($conn, "update products set qty=qty-'$o_qty',sprice='$o_sprice' where prod_id='$prod_id' ");
    echo "<script> 
    Swal.fire({
    position:'top',
    icon: 'success',
    title: 'ບັນທຶກຂໍ້ມູນສຳເລັດ',
    showConfirmButton: false,
    time: 1500,
    });
    window.setTimeout(function(){
        location.reload();
    }, 1500);
    </script>";
}else{
    echo "Error⚠";
}
}
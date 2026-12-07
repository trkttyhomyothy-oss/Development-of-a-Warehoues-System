<?php
    // Your PHP code for saving or updating categories goes here
/** @var mysqli $conn*/
    include('connect.php');
    $id = $_GET['cate_id'] ?? "";
    $name = $_GET['cate_name']?? "";
    $remark = $_GET['remark']?? "";
    $sql = mysqli_query($conn, "UPDATE categories SET cate_name = '$name', remark = '$remark' WHERE cate_id = '$id' ");
    if($sql){
        echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'ອັບເດດສຳເລັດ',
                showConfirmButton: false,
                timer: 1500
            });
            window.setTimeout(function(){
                window.location.href = 'select_categories.php';
            }, 1500);
        </script>
        ";
    }else{
        echo "ການແກ້ໃຂລົ້ມເຫຼວ";
    }

<?php

/**@var mysqli $conn */
include("connect.php");
$prod_id = $_GET['prod_id']?? "";
$sql = mysqli_query($conn, "select sprice from products where prod_id='$prod_id' ");
$data = mysqli_fetch_array($sql);
if ($data) {
    echo $data['sprice'];
} else {
    echo 'ບໍ່ມີຂໍ້ມູນ';
}
?>
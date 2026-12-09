<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-4.1.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Document</title>
</head>

<body>
    <div class="container-fluid mt-2">
        <div class="card">
            <div class="card-header bg-success text-light text-center">
                <h5>ຟອມບັນທຶກຂໍ້ມູນ<span class="text-warning">ສິນຄ້າ</span></h5>
            </div>
            <div class="card-body">
                <table class="table table-hover table-striped table-bordered table-wrapper table-sm">
                    <tr>
                        <th>ລະຫັດໂຄ້ດ</th>
                        <th>ຊື່ປະເພດສິນຄ້າ</th>
                        <th>ຊື່ສິນຄ້າ</th>
                        <th>ຈຳນວນ</th>
                        <th>ລາຄາຊື້</th>
                        <th>ລາຄາຂາຍ</th>
                        <th>ໝາຍເຫດ</th>
                        <th>ແກ້ໃຂ</th>
                        <th>ລົບ</th>

                    </tr>
                    <?php 
                    /** @var mysqli $conn*/
                    include('connect.php');
                    $select = mysqli_query($conn, "select a.cate_name, b.prod_id ,b.pro_name, b.qty, b.bprice, b.sprice,b.remard from categories as a, products as b where a.cate_id = b.cate_id");
                    while ($row = mysqli_fetch_array($select)) {
                    ?>
                    <tr>
                        <td><?php echo $row['prod_id']; ?></td>
                        <td><?php echo $row['cate_name']; ?></td>
                        <td><?php echo $row['pro_name']; ?></td>
                        <td><?php echo $row['qty']; ?></td>
                        <td><?php echo $row['bprice']; ?></td>
                        <td><?php echo $row['sprice']; ?></td>
                        <td><?php echo $row['remard']; ?></td>
                        <td>
                            <a href="update_products.php?prod_id=<?php echo $row['prod_id']; ?>" class="btn btn-warning btn-sm">
                                <i class="fa-solid fa-pen-to-square"></i> ແກ້ໃຂ
                            </a>
                        </td>
                        <td>
                            <a href="delete_products.php?prod_id=<?php echo $row['prod_id']; ?>" class="btn btn-danger btn-sm delete">
                                <i class="fa-solid fa-trash"></i> ລົບ
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
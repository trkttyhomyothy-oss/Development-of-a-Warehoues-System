<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-4.1.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script>
        $(document).ready(function() {
            $(".delete").click(function(e) {
                e.preventDefault();
                const href = $(this).attr("href");
                swal.fire({
                    title: "ທ່ານຕ້ອງການລົບຂໍ້ມູນນີ້ແທ້ ຫຼື ບໍ່?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "ລົບ",
                    cancelButtonText: "ຍົກເລີກ",
                }).then((result) => {
                    if (result.value) {
                        document.location.href = href;
                    }
                });
            });
            $('.search').keyup(function() {
                var search = $('.search').val();
                $.get('data_search.php', {
                        search: search
                    },
                    function(output) {
                        $('.table').html(output);
                    }
                );
            })
        });
    </script>
    <title>ລາຍການສິນຄ້າ</title>
</head>
<style>
    * {
        justify-content: center;
        text-align: center;
    }

    body {
        background-color: darkcyan;
    }
</style>

<body>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header bg-success text-light text-center">
                <h2>ລາຍການສິນຄ້າ</h2>
            </div>

            <div class="p-2">
                <a href="form_products.php" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-plus"></i> ເພີ່ມສິນຄ້າ
                </a>
            </div>
            <div class="card-body">
                <div class="crad-header  text-center  ">
                    <input type="text" class="form-control search" placeholder="ກະລຸນາປ້ອນລະຫັດ, ຊື່ ເພື່ອຄົ້ນຫາ">
                    <table class="table table-hover table-striped table-bordered table-sm">
                        <tr>
                            <th class="bg-success text-light">ລຳດັບ</th>
                            <th class="bg-success text-light">ລະຫັດສິນຄ້າ</th>
                            <th class="bg-success text-light">ປະເພດສິນຄ້າ</th>
                            <th class="bg-success text-light">ຊື່ສິນຄ້າ</th>
                            <th class="bg-success text-light">ຈຳນວນ</th>
                            <th class="bg-success text-light">ລາຄາຊື້</th>
                            <th class="bg-success text-light">ລາຄາຂາຍ</th>
                            <th class="bg-success text-light">ໝາຍເຫດ</th>
                            <th class="bg-warning text-light">ແກ້ໄຂ</th>
                            <th class="bg-danger text-light">ລົບ</th>
                        </tr>
                        <?php
                        include('connect.php');
                        /** @var mysqli $conn */
                        $sql = mysqli_query($conn, "select a.cate_name, b.prod_id, b.pro_name, b.qty, b.bprice, b.sprice, b.remard from categories a ,products as b where a.cate_id = b.cate_id");
                        $a = 1;
                        while ($data = mysqli_fetch_array($sql)) {
                        ?>
                            <tr>
                                <td><?php echo $a; ?></td>
                                <td><?php echo htmlspecialchars($data['prod_id']); ?></td>
                                <td><?php echo htmlspecialchars($data['cate_name']); ?></td>
                                <td><?php echo htmlspecialchars($data['pro_name']); ?></td>
                                <td><?php echo number_format($data['qty']); ?></td>
                                <td><?php echo number_format($data['bprice'], 2); ?></td>
                                <td><?php echo number_format($data['sprice'], 2); ?></td>
                                <td><?php echo htmlspecialchars($data['remard']); ?></td>
                                <td><a href="update_products.php?prod_id=<?php echo urlencode($data['prod_id']); ?>" class="btn btn-warning btn-sm">ແກ້ໄຂ</a></td>
                                <td><a href="delete_products.php?prod_id=<?php echo urlencode($data['prod_id']); ?>" class="btn btn-danger btn-sm delete">ລົບ</a></td>
                            </tr>
                        <?php $a++;
                        } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
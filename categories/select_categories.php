<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-4.1.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <Script>
        $(document).ready(function () {
            $(".delete").click(function (e) {
                e.preventDefault();
                const href = $(this).altr("href")
                swal.fire({
                    title: "ທ່ານຕ້ອງການລົບຂໍ້ມູນນີ້ແທ້ ຫຼື ບໍ່?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!",
                }).then((result) => {
                    if (result.value) {
                        document.location.href = href;
                    };
                });
            });
        });
    </Script>
    <title>Document</title>
</head>
<Style>
    *{
        justify-content: CENTER;
        text-align: center
       
    }
    BODY{
   background-color: darkcyan;
    }
    </Style>
<body>
    
    <?php include('connect.php');
    /** @var mysqli $conn*/
    $sql = mysqli_query($conn, "select * from categories ");
    ?>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header bg-success text-light text-center">
                <h2>ຟອມປ້ອນຂໍ້ມູນ</h2>
            </div>

            <table class="table table-hover table-striped table-bordered table-sm">
                <tr>
                    <th class="bg-success text-light">ລຳດັບ</th>
                    <th class="bg-success text-light">ຊື່ປະເພດສິນຄ້າ</th>
                    <th class="bg-success text-light">ໝາຍເຫດ</th>
                    <th class="bg-warning text-light">ແກ້ໃຂ</th>
                    <th class="bg-danger text-light">ລົບ</th>
                </tr>
                <?php
                $a = 1;
                while ($data = mysqli_fetch_array($sql)) {
                
                ?>
                <tr>
                    <td><?php echo $a; ?></td>
                    <td><?php echo $data['cate_name']; ?></td>
                    <td><?php echo $data['remark']; ?></td>
                    <td><a href="update_categories.php?cate_id=<?php echo $data['cate_id']; ?>" class="btn btn-warning btn-sm">ແກ້ໃຂ</a></td>
                    <td><a href="delete_categories.php?cate_id=<?php echo $data['cate_id']; ?>" class="btn btn-danger btn-sm">ລົບ</a></td>
                    </tr>
                    <?php $a++; }?>
            </table>
        </div>
    </div>
    </div>
</body>

</html>
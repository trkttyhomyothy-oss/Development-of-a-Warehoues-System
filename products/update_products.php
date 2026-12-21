<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-4.1.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>ແກ້ໄຂສິນຄ້າ</title>
    <style>
        body { background-color: darkcyan; font-family: 'Noto Sans Lao', sans-serif; }
        .card { border: 0; }
    </style>
    <script>
        $(document).ready(function() {
            $('#send').click(function(e) {
                e.preventDefault();
                var prod_id = $('.prod_id').val().trim();
                var cate_id = $('.cate_id').val().trim();
                var pro_name = $('.pro_name').val().trim();
                var qty = $('.qty').val().trim();
                var sprice = $('.sprice').val().trim();
                var bprice = $('.bprice').val().trim();
                var remard = $('.remard').val().trim();

                if (!prod_id) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
                        text: 'ກະລຸນາປ້ອນລະຫັດສິນຄ້າ',
                        confirmButtonText: 'OK',
                        width: '300px'
                    })
                } else if (!cate_id) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
                        text: 'ກະລຸນາເລືອກປະເພດສິນຄ້າ',
                        confirmButtonText: 'OK',
                        width: '300px'
                    })
                } else if (!pro_name) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
                        text: 'ກະລຸນາຊື່ປະເພດສິນຄ້າ',
                        confirmButtonText: 'OK',
                        width: '300px'
                    })
                } else if (!qty) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
                        text: 'ກະລຸນາປ້ອນຈຳນວນ',
                        confirmButtonText: 'OK',
                        width: '300px'
                    })
                } else if (!bprice) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
                        text: 'ກະລຸນາປ້ອນລາຄາຊື້',
                        confirmButtonText: 'OK',
                        width: '300px'
                    })
                } else if (!sprice) {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກຂໍ້ມູນໄດ້',
                        text: 'ກະລຸນາປ້ອນລາຄາຂາຍ',
                        confirmButtonText: 'OK',
                        width: '300px'
                    })
                } else {
                    $.get('./save_products.php', {
                            prod_id: prod_id,
                            cate_id: cate_id,
                            pro_name: pro_name,
                            qty: qty,
                            bprice: bprice,
                            sprice: sprice,
                            remard: remard
                        },
                        function(output) {
                            $('.show').html(output);
                        }
                    )
                }
            });
        });
    </script>
</head>
<body>
 <?php
    include('connect.php');
    /**
     * @var mysqli $conn
     */
    $prod_id = $_GET['prod_id'];
    $sql = "select c.cate_name , c.cate_id , p.prod_id , p.pro_name , p.qty , p.bprice , p.sprice , p.remard from products p , categories c where p.cate_id = c.cate_id and prod_id = '$prod_id'";
    $select = mysqli_query($conn, $sql);

    $data = mysqli_fetch_array($select)


    ?>
    <div class=" container-fluid py-5 ">
        <div class="row">
            <div class=" col-md-4"></div>
            <div class=" col-md-4">
                <div class=" border-0 card shadow rounded-4 overflow-hidden">
                    <div class="card-header bg-warning">
                        <h2 class=" text-center">ຟອມແກ້ໄຂຂໍ້ມູນ</h2>
                    </div>
                    <div class=" border-0 card-body">
                        <form action="" onsubmit=" return false">
                            <div class=" row">
                                <div class=" col-md-6">
                                    <label for="" class=" fw-medium mt-3 form-label">ລະຫັດສິນຄ້າ</label>
                                    <input type="number" name="prod_id" id="" class=" prod_id form-control" value="<?php echo $data['prod_id']; ?>" readonly>
                                    <label for="" class=" fw-medium mt-3 form-label">ປະເພດສິນຄ້າ</label>
                                    <select name="cate_id" id="" class="cate_id form-select">
                                        <option value="<?php echo $data['cate_id']; ?>"><?php echo $data['cate_name']; ?></option>
                                        <?php
                                        $sql = "select * from categories";
                                        $select = mysqli_query($conn, $sql);
                                        while($row = mysqli_fetch_array($select)){

                                        
                                        ?>
                                        <option value="<?php echo $row['cate_id']; ?>"><?php echo $row['cate_name']; ?></option>
                                        <?php }; ?>
                                    </select>
                                    <label for="" class=" fw-medium mt-3 form-label">ຊື່ສິນຄ້າ</label>
                                    <input type="text" name="pro_name" id="" class=" pro_name form-control" value="<?php echo $data['pro_name']; ?>">
                                </div>
                                <div class=" col-md-6">
                                    <label for="" class=" fw-medium mt-3 form-label">ຈຳນວນ</label>
                                    <input type="number" name="qty" id="" class=" qty form-control" value="<?php echo $data['qty']; ?>">
                                    <label for="" class=" fw-medium mt-3 form-label">ລາຄາຊື້</label>
                                    <input type="number" name="bprice" id="" class=" bprice form-control" value="<?php echo $data['bprice']; ?>">
                                    <label for="" class=" fw-medium mt-3 form-label">ລາຄາຂາຍ</label>
                                    <input type="number" name="sprice" id="" class=" sprice form-control" value="<?php echo $data['sprice']; ?>">
                                </div>
                            </div>
                            <label for="" class=" fw-medium mt-3 form-label">ຄວາມຄິດເຫັນ</label>
                            <textarea name="remard" id="" class="remard form-control"><?php echo $data['remard']; ?></textarea>
                            <div class=" py-3 d-flex justify-content-center gap-3">
                                <a href="./select_products.php" class=" btn btn-outline-primary" role="button"><i class=" fas fa-arrow-circle-left   me-1 "></i>ເກັບຄືນ</a>
                                <button type="button" class=" btn btn-warning"id="send"><i class=" fas fa-pen me-1 "></i>ແກ້ໄຂ</button>
                            </div>
                        </form>
                    </div>
                    <div class=" card-footer border-0">
                        <div class="show"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>


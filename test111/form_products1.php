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

</body>
<div class="container-fluid mt-3">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center bg-info text-light">
                    <h3>ຟອມບັນທຶກຂໍ້ມູນສິນຄ້າ</h3>
                </div>
                <div class="crad-body">
                    <form action="">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="prod_id">ລະຫັດໂຄ້ດ</label>
                                    <input type="number" name="prod_id" id="prod_id" class="form-control"  placeholder="ລະຫັດບາໂຄ້ດ">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="cate_id">ປະເພດກຸ່ມສິນຄ້າ</label>
                                    <select name="cate_id" id="cate_id" class="form-control">
                                        <option value="">ເລືອກປະເພດກຸ່ມສິນຄ້າ
                                            <?php 
                                            /** @var mysqli $conn */
                                            include("connect.php");
                                            $sql = mysqli_query($conn, "select * from categories");
                                            while($data = mysqli_fetch_array($sql)){
                                                ?>
                                                <option value="<?php echo $data['cate_id'] ?>"><?php echo $data['cate_name'] ?></option>
                                                </option>
                                                <?php
                                            }   
                                            ?>
                                    </select>
                                </div>
                                <div class="from-group mb-3">
                                    <label for="prod_name">ຊື່ສິນຄ້າ</label>
                                    <input type="text" name="prod_name" id="prod_name" class="form-control" placeholder="ຊື່ສິນຄ້າ">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="qty">ຈຳນວນ</label>
                                    <input type="number" name="qty" id="qty" class="form-control" placeholder="ລາຄາສິນຄ້າ">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="bprice">ລາຄາຊື້</label>
                                    <input type="number" name="bprice" id="bprice" class="form-control" placeholder="ລາຄາສິນຄ້າ">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="sprice">ລາຄາຂາຍ</label>
                                    <input type="number" name="sprice" id="sprice" class="form-control" placeholder="ລາຄາສິນຄ້າ">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</html>
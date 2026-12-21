<?php
include('connect.php');
/** @var mysqli $conn*/

// ດຶງກຸ່ມສິນຄ້າມາໃສ່ dropdown
$categories = [];
$result = mysqli_query($conn, "SELECT cate_id, cate_name FROM categories ORDER BY cate_name");
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}
?>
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
    <script>
        $(document).ready(function() {

            // ເຄື່ອງສະແກນບາໂຄ້ດສົ່ງ Enter -> ໂດດໄປຊ່ອງຕໍ່ໄປ
            $("#prod_id").keydown(function(e) {
                if (e.key === "Enter") {
                    e.preventDefault();
                    $("#cate_id").focus();
                }
            });

            // ປຸ່ມບັນທຶກ
            $("#sand").click(function(e) {
                e.preventDefault();
                var prod_id = $("#prod_id").val().trim();
                var cate_id = $("#cate_id").val();
                var pro_name = $("#pro_name").val().trim();
                var qty = $("#qty").val();
                var bprice = $("#bprice").val();
                var sprice = $("#sprice").val();
                var remard = $("#remard").val();

                if (prod_id == "") {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກໄດ້',
                        text: 'ກະລຸນາປ້ອນລະຫັດ ບຮາໂຄ້ດສິນຄ້າ',
                        confirmButtonText: 'ຕົກລົງ',
                        width: 300
                    });
                } else if (cate_id == "") {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກໄດ້',
                        text: 'ກະລຸນາປ້ອນກຸ່ມປະເພດສິນຄ້າ',
                        confirmButtonText: 'ຕົກລົງ',
                        width: 300
                    });
                } else if (pro_name == "") {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກໄດ້',
                        text: 'ກະລຸນາປ້ອນຊື່ສິນຄ້າ',
                        confirmButtonText: 'ຕົກລົງ',
                        width: 300
                    });
                } else if (qty == "") {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກໄດ້',
                        text: 'ກະລຸນາປ້ອນຈຳນວນ',
                        confirmButtonText: 'ຕົກລົງ',
                        width: 300
                    });
                } else if (bprice == "") {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກໄດ້',
                        text: 'ກະລຸນາປ້ອນລາຄາຊື້',
                        confirmButtonText: 'ຕົກລົງ',
                        width: 300
                    });
                } else if (sprice == "") {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກໄດ້',
                        text: 'ກະລຸນາປ້ອນລາຄາຂາຍ',
                        confirmButtonText: 'ຕົກລົງ',
                        width: 300
                    });
                } else if (remard == "") {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກໄດ້',
                        text: 'ກະລຸນາປ້ອນໝາຍເຫດ',
                        confirmButtonText: 'ຕົກລົງ',
                        width: 300
                    });
                } else {
                    $.get("insert_products.php", {
                            prod_id: prod_id, 
                            cate_id: cate_id,
                            pro_name: pro_name,
                            qty: qty,
                            bprice: bprice,
                            sprice: sprice,
                            remard: remard
                        },
                        function(output) {
                            $(".show").html(output);
                        }
                    );
                }
            });

            // ປຸ່ມລ້າງຂໍ້ມູນ
            $(".reset").click(function() {
                $("#prod_id").val("");
                $("#cate_id").val("");
                $("#pro_name").val("");
                $("#qty").val("0");
                $("#bprice").val("0");
                $("#sprice").val("0");
                $("#remard").val("");
                $(".show").html("");
                $("#prod_id").focus();
            });

        });

        
    </script>
</head>

<body>
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-info text-light text-center">
                        <h2 class="text-center">ຟອມບັນທຶກຂໍ້ມູນສິນຄ້າ</h2>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="form-group">
                                <label for="prod_id" class="form-label">ລະຫັດສິນຄ້າ / ບາໂຄ້ດ</label>
                                <input type="text" class="form-control" id="prod_id" name="prod_id"
                                    maxlength="50" placeholder="ສະແກນບາໂຄ້ດ ຫຼື ພິມລະຫັດ" required autofocus>
                            </div>
                            <div class="form-group ">
                                <label for="cate_id" class="form-label">ປະເພດກຸ່ມສິນຄ້າ</label>
                                <select class="form-select" id="cate_id" name="cate_id" required>
                                    <option value="">-- ເລືອກກຸ່ມສິນຄ້າ --</option>
                                    <?php foreach ($categories as $c): ?>
                                        <option value="<?= htmlspecialchars($c['cate_id']) ?>">
                                            <?= htmlspecialchars($c['cate_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="pro_name">ຊື່ສິນຄ້າ</label>
                                <input type="text" id="pro_name" name="pro_name" class="form-control" placeholder="ປ້ອນຊື່ສິນຄ້າ">
                            </div>
                            <div class="form-group">
                                <label for="qty">ຈຳນວນ</label>
                                <input type="text" id="qty" name="qty" class="form-control" placeholder="ປ້ອນຈຳນວນ">
                            </div>
                            <div class="form-group">
                                <label for="bprice">ລາຄາຊື້</label>
                                <input type="text" id="bprice" name="bprice" class="form-control" placeholder="ປ້ອນລາຄາຊື້">
                            </div>
                            <div class="form-group">
                                <label for="sprice">ລາຄາຂາຍ</label>
                                <input type="text" id="sprice" name="sprice" class="form-control" placeholder="ປ້ອນລາຄາຂາຍ">
                            </div>
                            <div class="form-group">
                                <label for="remard">ໝາຍເຫດ</label>
                                <textarea id="remard" name="remard" class="form-control" placeholder="ປ້ອນໝາຍເຫດ"></textarea>
                            </div>
                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-outline-primary" id="sand">
                                    <i class="fas fa-save"></i> ບັນທຶກ
                                </button>
                                <button type="button" class="btn btn-outline-danger reset">
                                    <i class="fas fa-redo"></i> ລ້າງຂໍ້ມູນ
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="show"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4"></div>
        </div>
    </div>
</body>

</html>
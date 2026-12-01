<!DOCTYPE html>
<html lang="lo">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ຟອມປະເພດສິນຄ້າ</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-4.1.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            font-family: 'Noto Sans Lao', sans-serif;
        }
    </style>
    <script>
        $(document).ready(function() {

            // ປຸ່ມບັນທຶກ
            $(".sand").click(function(e) {
                e.preventDefault();
                var cate_name = $("#cate_name").val().trim();
                var remark = $("#remark").val();

                if (cate_name == "") {
                    Swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາມາດບັນທຶກໄດ້',
                        text: 'ກະລຸນາປ້ອນຊື່ປະເພດສິນຄ້າ',
                        confirmButtonText: 'ຕົກລົງ',
                        width: 300
                    });
                } else {
                    // ຊື່ຕົວແປ cate_name ແລະ method GET ກົງກັບ code1
                    $.get("insert_categories.php", {
                            cate_name: cate_name,
                            remark: remark
                        },
                        function(output) {
                            $(".show").html(output);
                        }
                    );
                }
            });

            // ປຸ່ມລ້າງຂໍ້ມູນ
            $(".reset").click(function() {
                $("#cate_name").val("");
                $("#remark").val("");
                $(".show").html("");
                $("#cate_name").focus();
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
                    <div class="card-header" style="background: linear-gradient(to right, #e600ff, #2d1193); color: aliceblue;">
                        <h2 class="text-center">ຟອມປະເພດສິນຄ້າ</h2>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="mb-3">
                                <label for="cate_name">ຊື່ປະເພດສິນຄ້າ</label>
                                <input type="text" id="cate_name" name="cate_name" class="form-control" placeholder="ປ້ອນຊື່ປະເພດສິນຄ້າ">
                            </div>
                            <div class="mb-3">
                                <label for="remark">ໝາຍເຫດ</label>
                                <textarea id="remark" name="remark" class="form-control" placeholder="ປ້ອນໝາຍເຫດ"></textarea>
                            </div>
                            <div class="text-center mt-4">
                                <button type="button" class="btn btn-outline-primary sand">
                                    <i class="fas fa-save"></i> ບັນທຶກ
                                </button>
                                <button type="button" class="btn btn-outline-danger reset">
                                    <i class="fas fa-redo"></i> ລ້າງຂໍ້ມູນ
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer" style="background: linear-gradient(to right, #e600ff, #2d1193); color: aliceblue;">
                        <div class="show"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4"></div>
        </div>
    </div>
</body>

</html>
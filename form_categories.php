<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-4.1.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="../icon/css/all.min.css"> -->
    <title>Document</title>
    <script>
        $(document).ready(function() {
            $("#sand").click(function() {
                var name = $("#cate_name").val();
                var remark = $("#remark").val();
                if (name == "") {
                    swal.fire({
                        icon: 'error',
                        title: 'ບໍ່ສາດມາດບັນທຶກໄດ້',
                        text: 'ກະລຸນາປ້ອນຊື່ປະເພດສິນຄ້າ',
                        confirmbuttontext: 'ຕົກລົງ',
                        width: 300,

                    });
                } else {
                    $.post("insert_categories.php", {
                            name: name,
                            remark: remark
                        },
                        function(output) {
                            $(".show").html(output);
                        });
                }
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
                    <div class="card-header " style="background: linear-gradient(to right,  #e600ff, #2d1193); color: aliceblue;">
                        <h2 align="center">
                            ຟອມປະເພດສິນຄ້າ
                        </h2>
                    </div>
                    <div class="card-body">
                        <form action="4" method="GET">
                            <div class="row">
                                <div class="form-group">
                                    <label for="">ຊື່ປະເພດສິນຄ້າ</label>
                                    <input type="text" id="cate_name" class="form-control" placeholder="ປ້ອນຊື່ສິນຄ້າ">
                                </div>
                                <div class="form-group">
                                    <label for="">ໝາຍເຫດ</label>
                                    <textarea type="text" id="remark" name="remark" class="form-control" placeholder="ປ້ອນໝາຍເຫດ"></textarea>
                                </div>
                                <div class="form-group text-center mt-4">
                                    <button type="button" class="btn btn-outline-primary" id="sand">
                                        <i class="fas fa-save">ບັນທຶກ</i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger reset">
                                        <i class="fas fa-redo fa-spin">ລ້າງຂໍ້ມູນ</i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer" style="background: linear-gradient(to right,  #e600ff, #2d1193); color: aliceblue; color: aliceblue;">
                        <div class="show"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
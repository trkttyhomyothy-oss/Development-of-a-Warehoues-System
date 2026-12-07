<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-4.1.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Document</title>
</head>
<style>
    *{
        justify-content: center;

    }
    body {
        background-color: darkcyan;
    }
</style>
<script>
    $(document).ready(function () {
        $("#send").click(function(){
            var id = $("#cate_id").val();
            var name = $("#cate_name").val();
            var remark = $("#remark").val();
            if(name == ""){
                Swal.fire({
                    position: 'top',
                    icon: 'error',
                    title:'ປ້ອນປະເພດສິນຄ້າ',
                    showConfirmButton:false,
                    timer: 1500,
                })
            }else{
                $.get("save_update.php",{
                    cate_id:id,
                    cate_name:name,
                    remark:remark,
                },
                function(output){
                    $(".show").html(output);
                }
                );
            }
        })
    });
</script>
<body>
<?php
/** @var mysqli $conn*/
include("connect.php");
$cate_id = $_GET['cate_id'] ?? " ";
$sql = mysqli_query($conn, "select *from categories where cate_id = '$cate_id' ");
$update = mysqli_fetch_array($sql);
?>
<div class="container-fluid mt-5">
    <div class="row">
        <div class="col-mb-4"></div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header text-center text-right bg-info">
                    <h3>ຟອມແກ້ໃຂຂໍ້ມູນ</h3>
                </div>
                <div class="card-body">
                    <form action="">
                        <div class="row">
                            <div class="form-group mb-4">
                                <label for="cate_id">ລຳດັບ</label>
                                <input type="text" name="cate_id" id="cate_id" class="form-control" value="<?php echo $update['cate_id'] ?>">
                            </div>
                            <div class="form-group mb-4">
                                <label for="cate_name">ຊື່ປະເພດສິນຄ້າ</label>
                                <input type="text" name="cate_name" id="cate_name" class="form-control" value="<?php echo $update['cate_name'] ?>">
                            </div>
                            <div class="form-group mb-4">
                                <label for="remark">ໝາຍເຫດ</label>
                                <textarea name="remark" id="remark"  class="form-control"><?php echo $update['remark'] ?></textarea>
                        </div>
                        <div class="form-group mb-4">
                            <a href="select_categories.php" class="btn btn-outline-primary" role="button"><i class="fas fa-arrow-left"></i></a>
                            <button type="submit" class="btn btn-outline-info" id="send"><b class="fasfa-edit">ແກ້ໃຂ</b>
                        </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer">
                    <div class="show"></div>
                </div>
                <div class="col-md-4"></div>
            </div>
        </div>
    </div>
</div>
</body>

</html>
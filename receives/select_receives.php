<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-4.1.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function () {
            $('.search').click(function(){
                var date1 = $('#date1').val();
                var date2 = $('#date2').val();
                $.get('search_receives.php',{
                    date1:date1,
                    date2:date2,
                },function (output) { 
                    $('.show_search').html(output);
                 });
            });
        });
    </script>
    <title>Document</title>
</head>
<style>
    * {
        font-family: 'Noto sans lao looped';
    }
</style>

<body>
    <?php
    /**@var mysqli $conn */
    include('connect.php');
    $re = mysqli_query($conn, "select r.r_id,p.prod_id,
p.pro_name,r.r_qty,r.r_bprice,r.r_amount,r.r_date,
r.r_time,r.remark from receives as r,products as p 
where r.prod_id=p.prod_id order by r.r_id desc");
    ?>
    <div class="container-fluid mt-3">
        <div class="card">
            <div class="card-header text-center bg-warning">
                ລາຍງານຂໍ້ມູນການນຳເຂົ້າສິນຄ້າ
            </div>
            <div class="row px-5">

                <div class="col-md-4 mb-3">
                    ວັນທີເລີ່ມຕົ້ນ
                    <input type="date" name="" id="date1" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    ວັນທີສິ້ນສຸດ
                    <input type="date" name="" id="date2" class="form-control">
                </div>
                <div class="col-md-4 ">
                    <button class="btn btn-success mt-4 search"><i class="fas fa-seach">ຄົ້ນຫາ</i></button>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="show_search">
                            <table class=" table table-bordered table-sm table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th class="bg-success text-light">ລຳດັບ</th>
                                        <th class="bg-success text-light">ລະຫັດສິນຄ້າ</th>
                                        <th class="bg-success text-light">ຊື່ສິນຄ້າ</th>
                                        <th class="bg-success text-light">ຈຳນວນຮັບເຂົ້າ</th>
                                        <th class="bg-success text-light">ລາຄາຊື້</th>
                                        <th class="bg-success text-light">ເງິນລວມ</th>
                                        <th class="bg-success text-light">ວັນທີ ແລະ ເວລາຮັບເຂົ້າ</th>
                                        <th class="bg-success text-light">ໝາຍເຫດ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <?php
                                        $a = 1;
                                        while ($row = mysqli_fetch_array($re)) {
                                        
                                        ?>
                                        <td><?php echo $a; ?></td>
                                        <td><?php echo $row['prod_id']; ?></td>
                                        <td><?php echo $row['pro_name']; ?></td>
                                        <td><?php echo $row['r_qty']; ?></td>
                                        <td><?php echo number_format($row['r_bprice'])." ກີບ" ?></td>
                                        <td><?php echo number_format($row['r_amount'])." ກີບ" ?></td>
                                        <td><?php echo $row['r_date']."    ".$row['r_time']; ?></td>
                                    </tr>
                                    <?php 
                                    $a ++;
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
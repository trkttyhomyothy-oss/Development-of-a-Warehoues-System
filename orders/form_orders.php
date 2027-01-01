<!DOCTYPE html>
<html lang="lo">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ຟອມບັນທຶກສິນຄ້າຂາຍອອກ</title>

    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://code.jquery.com/jquery-4.1.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('#prod_id').keyup(function() {
                var prod_id = $('#prod_id').val();
                $.get('get_orders.php', {
                    prod_id: prod_id
                }, function(output) {
                    $('#pro_name').val(output);
                });
                $.get('get_sprice.php', {
                    prod_id: prod_id
                }, function(output) {
                    $('#o_sprice').val(output);
                });
            });
            // ຄິດໃລ່ເງິນ
            $('#o_sprice').keyup(function() {
                var o_sprice = parseInt($("#o_sprice").val());
                var o_qty = parseInt($("#o_qty").val());
                var totals = parseInt(o_sprice * o_qty) || 0;
                $("#o_amount").val(totals);
            });
            $('#o_qty').keyup(function() {
                var o_sprice = parseInt($("#o_sprice").val());
                var o_qty = parseInt($("#o_qty").val());
                var totals = parseInt(o_sprice * o_qty) || 0;
                $("#o_amount").val(totals);
            });
            $('#sand').click(function() {
                var prod_id = $('#prod_id').val();
                var o_qty = $('#o_qty').val();
                var o_sprice = $('#o_sprice').val();
                var o_amount = $('#o_amount').val();
                var remark = $('#remark').val();
                $.get('insert_orders.php', {
                    prod_id: prod_id,
                    o_qty: o_qty,
                    o_sprice: o_sprice,
                    o_amount: o_amount,
                    remark: remark
                }, function(output) {
                    $('.show').html(output);
                });
            });
        });
       
    </script>
</head>

<body>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-5">
                <div class="card shadow-sm">

                    <div class="card-header bg-success text-white text-center">
                        <h3 class="mb-0">
                            <i class="fa-solid fa-cart-shopping me-2"></i>ຟອມບັນທຶກສິນຄ້າຂາຍອອກ
                        </h3>
                    </div>

                    <div class="card-body">
                        <form action="">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="prod_id" class="form-label">ລະຫັດສິນຄ້າ</label>
                                    <input type="number" name="prod_id" id="prod_id"
                                        class="form-control" placeholder="ປ້ອນລະຫັດ">
                                </div>
                                <div class="col-md-6">
                                    <label for="pro_name" class="form-label">ຊື່ສິນຄ້າ</label>
                                    <input type="text" name="pro_name" id="pro_name"
                                        class="form-control" placeholder="ສະແດງຊື່ສິນຄ້າ" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label for="o_qty" class="form-label">ຈຳນວນ</label>
                                    <input type="number" name="o_qty" id="o_qty"
                                        class="form-control" placeholder="ປ້ອນຈຳນວນ">
                                </div>
                                <div class="col-md-6">
                                    <label for="o_sprice" class="form-label">ລາຄາຂາຍ</label>
                                    <input type="number" name="o_sprice" id="o_sprice"
                                        class="form-control" placeholder="ສະແດງລາຄາ" readonly>
                                </div>

                                <div class="col-12">
                                    <label for="o_amount" class="form-label">ເງິນລວມ</label>
                                    <input type="number" name="o_amount" id="o_amount"
                                        class="form-control" placeholder="ສະແດງເງິນລວມ" readonly>
                                </div>

                                <div class="col-12">
                                    <label for="remark" class="form-label">ໝາຍເຫດ</label>
                                    <textarea name="remark" id="remark"
                                        class="form-control" placeholder="ໝາຍເຫດ..."></textarea>
                                </div>
                                <div>
                                    <div class="col-12 text-center">
                                        <button type="reset" class="btn btn-secondary">
                                            <i class="fa-solid fa-rotate-left me-1"></i>ລ້າງຟອມ
                                        </button>
                                        <button type="button" class="btn btn-success " id="sand">
                                            <i class="fa-solid fa-floppy-disk me-1"></i>ບັນທຶກ
                                        </button>
                                    </div>
                                </div>
                                <div class="show"></div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer"></div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card">
                    <div class="card card-body ">
                        <?php
                        /**@var mysqli $conn */
                        include('connect.php');
                        $sql = mysqli_query($conn, "select max(bill_no)from orders");
                        $result = mysqli_fetch_array($sql);
                        ?>
                        <h3 class="text-center">
                            <b>ເລກທີໃບບິນ
                                <?php
                                if ($result[0] == "") {
                                    echo "0001";
                                } else {
                                    echo $result[0] + 1;
                                }
                                ?>
                            </b>
                        </h3>
                        <table class="table">
                            <tr>
                                <th>ລຳດັບ</th>
                                <th>ລາຍການ</th>
                                <th>ຈຳນວນ</th>
                                <th>ເງິນລວມ</th>
                                <th>ລົບ</th>
                            </tr>
                            <?php
                            $select = mysqli_query($conn, "select p.pro_name,o.*from products as p,
                            orders as o where p.prod_id=o.prod_id and bill_status=' ' ");
                            $a = 1;
                            while ($data = mysqli_fetch_array($select)) {


                            ?>
                                <tr>
                                    <td><?= $a; ?> </td>
                                    <td><?= $data['pro_name']; ?></td>
                                    <td><?= $data['o_qty']; ?></td>
                                    <td><?= $data['o_sprice']; ?></td>
                                    <td><?= $data['o_amount']; ?></td>
                                    <td><a href="delete_orders.php?o_id<?= $data['o_id']; ?>" class="btn btn-danger delete"><i class="fas fa-trash-alt"></i></a></td>
                                </tr>
                            <?php
                                $a++;
                            }
                            $o_amount = mysqli_query($conn, "select sum(o_amount)from orders where bill_status=' ' ");
                            $s_amount = mysqli_fetch_array($o_amount);
                            ?>
                            <tr>
                                <td colspan="4" class=" text-success">ລວມເງິນທັງໝົດ</td>
                                <td><?= number_format($s_amount[0]) . " ກີບ" ?></td>
                            </tr>
                        </table>
                        <div class="fom-group text-center">
                            <a href="update_bill.php" class=" btn btn-outline-primary">
                                <i class="fas fa-print"></i>ອອກໃບບິນ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
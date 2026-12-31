# ບົດທີ 4 jQuery , PHP , MySQL  ໃນການພັດທະນາລະບົບສາງສິນຄ້າ
	ໃນບົດຮຽນນີ້ ເຮົາຈະໄດ້ຮຽນກຽ່ວກັບການພັດທະນາລະບົບຊອບແວ ໂດຍນຳໃຊ້ບົດຮຽນທີ່ໄດ້ຮຽນມາເຊິ່ງຫຼັກໆແມ່ນພາສາ jQuery, PHP,sql ເພື່ອບໍລິຫານຈັດການຖານຂໍ້ມູນ Mysql ນອກຈາກນັ້ນ, ຍັ່ງມີພາສາ html,css ແລະ ອື່ນໆ..... 
## ໃນລະບົບບໍລິຫານສາງສິນຄ້າທີ່ເຮົາຈະພັດທະນາມີ 8 ຕາຕະລາງ:
	1. ຕາຕະລາງ ປະເພດສິນຄ້າ (categories)
	2. ຕາຕະລາງ ຂໍ້ມູນສິນຄ້າ(products)
	3. ຕາຕະລາງ ນຳເຂົ້າສິນຄ້າ ( )
	4. ຕາຕະລາງ ສົ່ງອອກສິນຄ້າ (orders)
	5. ຕາຕະລາງ ແຂວງ (provines)
	6. ຕາຕະລາງ ເມືອງ (districts)
	7. ຕາຕະລາງ ບ້ານ (village)
	8. ຕາຕະລາງ ຜູ້ນຳໃຊ້ (user)
   ເຊິ່ງໃນແຕ່ລະຕາຕະລາງ ເຮົາຈະສ້າງແບບຟອມ ເພື່ອບັນທຶກຂໍ້ມູນ ແລະ ສ້າງຟາຍລາຍງານຕາ່ງໆ ເພື່ອໃຫ້ຕອບສະໜອງກັບຄວາມຕ້ອງການຂອງຜູ້ຊົມໃຊ້

1. ຈົ່ງສ້າງຖານຂໍ້ມູນຊື່ວ່າ db_stock
```sql
	create database db_stock1 default character set utf8 collate utf8_general_ci;
```
2. ຈົ່ງຕາຕະລາງເພື່ອເກັບກຳຂໍ້ມູນຂອງປະເພດສິນຄ້າ ຊື່ວ່າ (categories)
   ເຊິ່ງເຮົາມີຂໍ້ມູນດັ່ງນີ້:
   cate_id ລະຫັດ pk ກຳນົດເປັນ key ຫຼັກເພື່ອນຳໃຊ້ໃນການເຊື່ອມໂຍງ
   cate_namek ຊື່ປະເພດສິນຄ້າ
   remark ໝາຍເຫດ
```sql
create table categories(
	cate_id int(59) auto_increment primary key,
	cate_name varchar(100) not null,
	remark text not null
)default charset=utf8;
```
   - ຈົ່ງສ້າງ folder ຊື່ stock ຫຼັງຈາກນັ່ນໃຫ້ສ້າງຟາຍຊື່ວ່າ connect.php ເພື່ອເຊື່ອມໂຍງກັບຖານຂໍ້ມູນ db_stock1
```PHP
  <?php 
connect.php
$_SERVER = "localhost";
$usesr = "root";
$password = "";
$db_name = "db_stock1";
$conn = mysqli_connect($_SERVER, $usesr, $password, $db_name);
mysqli_set_charset($conn,"utf8");
?>
```
*- ຈົ່ງສ້າງຟອມ (form categories) ເພື່ອໃຊ້ໃນການປ້ອນຂໍ້ມູນ ໃຫ້ນຳໃຊ້ bootstrap  ເພື່ອໄຫ້ແບບຟອມຮອງຮັບທຸກ ອຸປະກອນ ແລະ ໃຫ້ ນຳໃຊ້ jquery ເພື່ອສົ່ງຂໍ້ມູນໄປຫາຟາຍທີ່ຮັບ*
```html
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
                    $.get("insert_categories.php", {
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
```

+ ຈົ່ງສ້າງຟາຍລາຍງານ (insert_categories.php) ເພື່ອຮັບເອົາຂໍ້ມຸນຈາກຟອມຫຼັງຈາກນັ້ນໃຫ້ບັນທຶກເຂົ້າໄປໃນຕາຕະ
ລາງໂດຍມີເງື່ອນໃຂວ່າ ຖ້າຫາກວ່າ ສິນຄ້າປະເພດໃດ ທີ່ມີຢູ່ແລ້ວແມ່ນບໍ່ໄຫ້ບັນທຶກເຂົ້າໄປອິກ
```html

```
ຈົ່ງສ້າງຕາຕະລາງ ເພື່ອເກັບກຳຂໍ້ມູນສິນຄ້າ ຊື່ວ່າ: receives (ໃຫ້ຮອງຮັບ ພາສາລາວ)ມີຂໍ້ມູນດັ່ງນີ້:
r_id ລິຫັດpk
prod_id ລະຫັດຂໍ້ມູນສິນຄ້າ fk
r_qty   ຈຳນວນນຳເຂົ້າ
r_bprice    ລາຄານຳເຂົ້າ
r_amount ເງິນລວມ
r_date ວັນທີເດື່ອນປີ ນຳເຂົ້າ
r_time ເວລານຳເຂົ້າ
remark ໝາຍເຫດ

  - ຈົ່ງສ້າງຟອມ (form_receives.php)
  ເພື່ອໃຊ້ໃນການປ້ອນຂໍ້ມູນຈາກຟອມແລ້ວນຳໄປບັນທຶກລົງໃນຕາຕະລາງ receives ໂດຍມີເງື່ອນໃຂວ່າທຸກຄັ້ງທີ່ບັນທຶກເຂົ້າໄປນັ້ນຕ້ອງໄຫ້ຈຳນວນສິນຄ້າຢູ່ໃນ ຕາຕະລາງ products ເພີ່ມຂື້ນຕາມຈຳນວນທີ່ເຮົາເພິ່ມເຂົ້າໄປນັ້ນ,
  - ຫຼັງຈາກນັ້ນໃຫ້ສ້າງ form ລາຍງານຂໍ້ມູນຊື່ວ່າ (select_receives.php) ເພື່ອດືງຂໍ້ມູນຈາກຕາຕະລາງ receives ໃນຖານຂໍ້ມູນ ອອກມາສະແດງຜົນໃນໜ້າເວັບ web application ພ້ອມທັງສາມາດແກ້ໃຂ ແລະ ລົບຂໍ້ມູນໄດ້. 

+ຈົ່ງສ້າງຕາຕະລາງ ເພື່ອເກັບກຳຂໍ້ມູນຂາຍສິນຄ້າອອກຊື່ວ່າ:Order (ໃຫ້ຊັບພອດພາສາລາວ)
o_id      ລະຫັດສິນຄ້າຂາຍອອກ PK
bill_no ເລກທິໃບບິນ
o_qty ຈຳນວນຂາຍ
o_sprice ລາຄາຂາຍ
o_amount ເງິນລວມ
o_date ວັນທີຂາຍ
o_time ເວລາຂາຍ
bill_status ສະຖານະບິນ
remark ໝາຍເຫດ

create table orders(
o_id int(34)auto_increment primary key,
bill_no int(34) not null,
prod_id varchar(34) not null, foreign key(prod_id) references products(prod_id),
o_qty int(34) not null,
o_sprice decimal(12,2) not null,
o_amount decimal(12,2) not null,
o_date date not null,
o_time time not null,
bill_status varchar(34) not null,
remark varchar(100) not null
)default charset=utf8;
- ຕາຕະລາງ orders ຈະເຊື່ອມໂຍງກັບຕາຕະລາງ products ດ້ວຍ ຟິວ prod_id ເພື່ອໃຫ້ຮູ້ວ່າສິນຄ້າທີ່ຂາຍອອກນັ້ນມີຫຍັງແນ່?
- ຈົ່ງສ້າງ ຟອມ form_order.php ທຸກຄັ້ງທີ່ບັນທຶກຕ້ອງອອກໃບບິນໃດ້
- ຈົ່ງສ້າງ ຟາຍຮັບ insert_order.php ເພື່ອບັນທຶກຂໍ້ມູນ ໂດຍມີເງື່ອນໄຂດັ່ງນີ້
ທຸກຄັ້ງທີ່ຂາຍສິນຄ້າອອກຕ້ອງໃຫ້ຈຳນວນສິນຄ້າທີ່ຢູ່ໃນຕາຕະລາງ products ນັ້ນຫຼຸດຈໍານວນຕາມທີ່ຂາຍອອກ
- ຈົ່ງສ້າງຟາຍລາຍງານຂໍ້ມູນ (select_orders.php) ເພື່ອດັ່ງຂໍ້ມູນຈາກຕາຕະລາງ orders
ໃນຖານຂໍ້ມູນເພື່ອເອົາມາສະແດງໃນໜ້າ web Application ແລ້ວໃຫ້ສາມາດຊອກຫາວັນທີຂາຍ ແລະ ວັນທີ່ຍຸດຂາຍຄືກັບ ຕາຕະລາງ receives.
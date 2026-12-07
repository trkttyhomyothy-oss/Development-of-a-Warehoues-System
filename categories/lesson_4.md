# ບົດທີ 4 jQuery , PHP , MySQL  ໃນການພັດທະນາລະບົບສາງສິນຄ້າ
	ໃນບົດຮຽນນີ້ ເຮົາຈະໄດ້ຮຽນກຽ່ວກັບການພັດທະນາລະບົບຊອບແວ ໂດຍນຳໃຊ້ບົດຮຽນທີ່ໄດ້ຮຽນມາເຊິ່ງຫຼັກໆແມ່ນພາສາ jQuery, PHP,sql ເພື່ອບໍລິຫານຈັດການຖານຂໍ້ມູນ Mysql ນອກຈາກນັ້ນ, ຍັ່ງມີພາສາ html,css ແລະ ອື່ນໆ..... 
## ໃນລະບົບບໍລິຫານສາງສິນຄ້າທີ່ເຮົາຈະພັດທະນາມີ 8 ຕາຕະລາງ:
	1. ຕາຕະລາງ ປະເພດສິນຄ້າ (categories)
	2. ຕາຕະລາງ ຂໍ້ມູນສິນຄ້າ(products)
	3. ຕາຕະລາງ ນຳເຂົ້າສິນຄ້າ (receives)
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
```

+ ຈົ່ງສ້າງຟາຍລາຍງານ (insert_categories.php) ເພື່ອຮັບເອົາຂໍ້ມຸນຈາກຟອມຫຼັງຈາກນັ້ນໃຫ້ບັນທຶກເຂົ້າໄປໃນຕາຕະ
ລາງໂດຍມີເງື່ອນໃຂວ່າ ຖ້າຫາກວ່າ ສິນຄ້າປະເພດໃດ ທີ່ມີຢູ່ແລ້ວແມ່ນບໍ່ໄຫ້ບັນທຶກເຂົ້າໄປອິກ
```html

```

  3. ຈົ່ງສ້າງຕາຕະລາງ ເກັບກຳຂໍ້ມູນຂອງສິນຄ້າ
   ຊື່ວ່າ products ໃຫ້ຮອງຮັບພາສາລາວ ເຊິ່ງປະກອບມີດັ່ງນີ້:
   prod_id ລະຫັດສິນຄ້າ(ກຳນົດໃຫ້ເປັນ key ຫຼັກເພື່ອໃຊ້ໃນການເຊື່ອມໂຍງ) ກຳນົດຄ່າເປັນ varchar (ເພື່ອໃຊ້ໃນການຮອງຮັບເຄື່ອງສະແກນບາໂຄ້ດ)
   cate_id ລະຫັດກຸ່ມ fk (ກຳນົດເປັນຄີສຳຮອງ ເຊິ່ງເຊື່ອມໂຍງກັບຕາຕະລາງ categories)
   pro_name ຊື່ສິນຄ້າ
   qty ຈຳນວນສິນຄ້າ
   bprice ລາຄາຊື່
   sprice ລາຄາຂາຍ
   remard ໝາຍເຫດ

    CREATE TABLE products (
    prod_id VARCHAR(50) PRIMARY KEY,
    cate_id INT NOT NULL,
    pro_name VARCHAR(255) NOT NULL,
    qty INT DEFAULT 0,
    bprice DECIMAL(12,2) DEFAULT 0,
    sprice DECIMAL(12,2) DEFAULT 0,
    remard TEXT,
    FOREIGN KEY (cate_id) REFERENCES categories(cate_id)
)DEFAULT CHARSET=utf8;
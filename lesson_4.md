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


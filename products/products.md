# 3. ຈົ່ງສ້າງຕາຕະລາງ ເກັບກຳຂໍ້ມູນຂອງສິນຄ້າ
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

+ ຈົ່ງສ້າງຕາຕະລາງ Products ຈະເຊື່ອມກັບຕາຕະລາງ categories ພ້ອມຟີວ cate_id ເພື່ອໃຫ້ຮູ້ວ່າ ສິນຄ້າແຕ່ລະຢ່າງທີ່ເຮົາບັນທຶກນັ້ນແມ່ນນອນຢູ່ໃນສິນຄ້າປະເພດໃດ?
+ ຈົ່ງສ້າງ file (form_products.php) ເພື່ອປ້ອນຂໍ້ມູນໃຫ້ນຳໃຊ້ bootstrap ເພື່ອໃຫ້ຮອງຮັບທຸກໆອຸປະກອນ ແລະ ນຳໃຊ້ jquery ເພື່ອສ່ົ່ງຂໍ້ມູນໄປຫາຟາຍຮັບ
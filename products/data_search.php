 <table class="table table-hover table-striped table-bordered table-sm">
     <tr>
         <th class="bg-success text-light">ລຳດັບ</th>
         <th class="bg-success text-light">ລະຫັດສິນຄ້າ</th>
         <th class="bg-success text-light">ປະເພດສິນຄ້າ</th>
         <th class="bg-success text-light">ຊື່ສິນຄ້າ</th>
         <th class="bg-success text-light">ຈຳນວນ</th>
         <th class="bg-success text-light">ລາຄາຊື້</th>
         <th class="bg-success text-light">ລາຄາຂາຍ</th>
         <th class="bg-success text-light">ໝາຍເຫດ</th>
         <th class="bg-warning text-light">ແກ້ໄຂ</th>
         <th class="bg-danger text-light">ລົບ</th>
     </tr>
     <?php

        include('connect.php');
        /** @var mysqli $conn */
        $search = $_GET['search'];
        $sql = mysqli_query($conn, "select a.cate_name, b.prod_id, b.pro_name,b.qty, b.bprice, b.sprice, b.remard from categories as a ,products as b where a.cate_id = b.cate_id and (b.prod_id like '%$search%' or b.pro_name like '%$search%' or a.cate_id like '%$search%' or a.cate_name like '%$search%' )");

        $a = 1;
        while ($data = mysqli_fetch_array($sql)) {
        ?>
         <tr>
             <td><?php echo $a; ?></td>
             <td><?php echo htmlspecialchars($data['prod_id']); ?></td>
             <td><?php echo htmlspecialchars($data['cate_name']); ?></td>
             <td><?php echo htmlspecialchars($data['pro_name']); ?></td>
             <td><?php echo number_format($data['qty']); ?></td>
             <td><?php echo number_format($data['bprice'], 2); ?></td>
             <td><?php echo number_format($data['sprice'], 2); ?></td>
             <td><?php echo htmlspecialchars($data['remard']); ?></td>
             <td><a href="update_products.php?prod_id=<?php echo urlencode($data['prod_id']); ?>" class="btn btn-warning btn-sm">ແກ້ໄຂ</a></td>
             <td><a href="delete_products.php?prod_id=<?php echo urlencode($data['prod_id']); ?>" class="btn btn-danger btn-sm delete">ລົບ</a></td>
         </tr>
     <?php
            $a++;
        } ?>
 </table>
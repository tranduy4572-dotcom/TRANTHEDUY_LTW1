<?php
require_once __DIR__ ."/functions/common.php";
$products_c1 =[
  ["id"=>"LT001", "proname"=>"Dell Insprison", "quantity" =>  10, "price"=> 16500000, "image"=>"dell.jpg"], 
  ["id"=> "LT002", "proname"=> "HP Pavilion 14", "quantity"=> 8, "price"=> 17200000, "image"=>"hp.jpg"],
];
$products_c2 =[ 
  ["id"=> "PK001", "proname"=> "chuột Logitech", "quantity"=> 30, "price"=> 320000,"image"=> "m331.jpg"],
  ["id"=> "PK002", "proname"=> "bàn phím Dareu EK87","quantity" =>20 , "price"=> 690000,"image"=> "ek87.jpg"],

];
?>
<?php require __DIR__ . "/includes/header.php"; ?>
<div class="container">
  <section>
    <?php showProductTable($products_c1, "Danh sach lap top"); ?>
  </section>
  <section>
    <?php showProductTable($products_c2, "Danh sách phụ kiện"); ?>

  </section>
  <section>
    <h2>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Laudantium officia, error saepe doloribus eos accusamus ab consequatur quas deleniti numquam quod amet magnam optio adipisci eius magni, cumque ipsum! Dolorum!</h2>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Obcaecati iste veniam ab. Dicta repellendus, ullam voluptate voluptatem ipsum totam veniam vitae illo soluta, rem modi expedita repellat enim ipsa eveniet.</p>
  </section>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
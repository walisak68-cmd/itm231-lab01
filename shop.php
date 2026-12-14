<?php
    date_default_timezone_set('Asia/Bangkok');
    $shopName = "ITM Coffee Shop";
    $now = date ("d/m/Y H:i");

    $featured = 'กาแฟลาเต้'; 
    $price = '60';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop</title>
</head>
<body>
    <h1>
        เปิดแล้วจ้า <?= $shopName; ?>
    </h1>
    <p>
        Time now <?= $now; ?>
    </p>
    <p>
        สินค้าแนะนำ <?= $featured; ?> ราคา <?= $price; ?> บาท
    </p>

 </body>

</html>
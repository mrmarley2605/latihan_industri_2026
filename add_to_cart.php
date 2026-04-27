<?php
session_start();

if(!isset($_POST['menu'])){
    header("Location: menu.php?error=1");
    exit();
}

// simpan sebagai associative array (senang handle nanti)
$_SESSION['cart'] = [];

foreach($_POST['menu'] as $menu_id){
    $_SESSION['cart'][$menu_id] = 1; // default quantity = 1
}

header("Location: order.php");
exit();
?>



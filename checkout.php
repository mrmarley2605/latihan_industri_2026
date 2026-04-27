<?php
session_start();
include "config/database.php";

// kalau cart kosong
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    echo "Cart kosong!";
    exit();
}

$total_all = 0;

foreach($_SESSION['cart'] as $menu_id => $qty){

    // ambil harga menu
    $result = mysqli_query($conn, "SELECT price FROM menu WHERE id='$menu_id'");
    $menu = mysqli_fetch_assoc($result);

    $price = $menu['price'];
    $total = $price * $qty;

    $total_all += $total;
}

// simpan jumlah dalam session
$_SESSION['total_payment'] = $total_all;

// test dulu
echo "Total Payment: RM " . $total_all;

// STOP sini dulu (jangan redirect lagi)
?>
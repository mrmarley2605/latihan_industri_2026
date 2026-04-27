<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['last_order_id'])){
    echo "Tiada order!";
    exit();
}

$order_id = $_SESSION['last_order_id'];

/* 🔥 FIX SINI */
$sql = "UPDATE orders SET status_payment='Paid' WHERE id='$order_id'";

if(mysqli_query($conn,$sql)){
    echo "<script>
    alert('Pembayaran berjaya!');
    window.location.href='index.php';
    </script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>

<?php
include "../config/database.php";

$order_id = $_GET['order_id'];
$status_id = $_GET['status_id'];

if($status_id == 1){
    // ✅ BERJAYA
    mysqli_query($conn, "UPDATE orders SET status_payment='Paid' WHERE id='$order_id'");
    
    echo "<script>
    alert('Pembayaran berjaya!');
    window.location.href='../order_history.php';
    </script>";

}else{
    // ❌ CANCEL / FAILED
    mysqli_query($conn, "UPDATE orders SET status_payment='Pending' WHERE id='$order_id'");
    
    echo "<script>
    alert('Pembayaran tidak berjaya!');
    window.location.href='../order_history.php';
    </script>";
}
?>
<?php
include "config/database.php";

/* DEBUG (optional - boleh tengok data masuk) */
file_put_contents("log.txt", print_r($_POST, true));

/* DATA DARI TOYYIBPAY */
$billcode = $_POST['billcode'] ?? '';
$status   = $_POST['status_id'] ?? '';

if($status == 1){

    mysqli_query($conn, "
    UPDATE orders 
    SET status_payment='Paid' 
    WHERE billcode='$billcode'
    ");
}
?>
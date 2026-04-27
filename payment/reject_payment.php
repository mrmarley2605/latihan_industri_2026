<?php
include "../config/database.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "UPDATE orders SET status_payment='Rejected' WHERE id='$id'";
    $conn->query($sql);
}

header("Location: ../admin/manage_orders.php");
exit();
?>
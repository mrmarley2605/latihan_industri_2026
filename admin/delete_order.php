<?php
include "../config/database.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "DELETE FROM orders WHERE id='$id'";
    $conn->query($sql);
}

header("Location: manage_orders.php");
exit();
?>
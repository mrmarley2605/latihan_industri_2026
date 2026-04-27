<?php

include "../config/database.php";

$id = $_GET['id'];

$sql = "UPDATE orders SET payment_status='Paid' WHERE id='$id'";

$conn->query($sql);

header("Location: manage_orders.php");

?>
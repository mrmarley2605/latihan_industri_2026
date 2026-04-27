<?php
include "../config/database.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "UPDATE orders SET status_payment='Paid' WHERE id='$id'";
    $conn->query($sql);
}

/* CHECK REDIRECT */
if(isset($_GET['redirect']) && $_GET['redirect'] == "manage"){
    header("Location: ../admin/manage_orders.php?highlight=$id");
} else {
    header("Location: ../admin/dashboard.php");
}

exit();
?>
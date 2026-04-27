<?php

include "../config/database.php";

$id = $_GET['id'];

$sql = "DELETE FROM menu WHERE id='$id'";
$conn->query($sql);

header("Location: manage_menu.php");

?>
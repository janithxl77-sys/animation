<?php
include 'config.php';
$id = $_POST['id'];
$db->exec("UPDATE products SET likes = likes + 1 WHERE id=$id");
?>
<?php
include 'config.php';
$pid = $_POST['product_id'];
$comment = SQLite3::escapeString($_POST['comment']);
$db->exec("INSERT INTO comments (product_id, comment) VALUES ($pid, '$comment')");
?>
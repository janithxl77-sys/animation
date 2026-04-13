<?php
include 'config.php';
$loc = $_POST['location'];
$db->exec("UPDATE settings SET value='$loc' WHERE key='location'");
?>
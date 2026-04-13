<?php
include 'config.php';
$loc = $db->querySingle("SELECT value FROM settings WHERE key='location'");
echo json_encode(['location' => $loc]);
?>
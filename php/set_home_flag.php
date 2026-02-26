<?php
session_start();
$_SESSION['from_home_menu'] = true;
echo json_encode(['success' => true]);
?>
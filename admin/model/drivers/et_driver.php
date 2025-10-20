<?php
header('Content-Type: application/json');

include_once __DIR__ . '/../../controller/function.php';
include_once __DIR__ . '/../../../include/config.php';

$DriverInfoClass = new DriverInfoClass($conn);

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
    $driver = $DriverInfoClass->getDriverInfoByUserId($user_id);
    
    echo json_encode($driver);
} else {
    echo json_encode(['error' => 'User ID not provided']);
}
?>
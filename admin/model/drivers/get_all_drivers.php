<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json');

try {
    include_once __DIR__ . '/../../controller/function.php';
    include_once __DIR__ . '/../../../include/config.php';
    
    $DriverInfoClass = new DriverInfoClass($conn);
    $drivers = $DriverInfoClass->getAllDrivers();
    
    echo json_encode($drivers);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
<?php
session_start();
include_once __DIR__ . '/../../controller/function.php';
include_once __DIR__ . '/../../../include/config.php';

$UserClass = new UserClass($conn);
$DriverInfoClass = new DriverInfoClass($conn);

if (isset($_POST['submit'])) {
    $user_id = $_POST['user_id'];

    // Delete driver info first
    $DriverInfoClass->deleteDriverInfo($user_id);
    
    // Then delete user
    $result = $UserClass->deleteUser($user_id);

    if ($result) {
        $_SESSION['alert'] = 'success';
        $_SESSION['text'] = 'Driver deleted successfully.';
    } else {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'An error occurred while deleting the driver.';
    }

    header('Location: ../../drivers.php');
    exit;
}
?>
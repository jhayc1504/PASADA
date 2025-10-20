<?php
session_start();
include_once __DIR__ . '/../../controller/function.php';
include_once __DIR__ . '/../../../include/config.php';

$DriverInfoClass = new DriverInfoClass($conn);

if (isset($_POST['submit'])) {
    $user_id = $_POST['user_id'];
    $availability = $_POST['availability'];

    $result = $DriverInfoClass->updateAvailability($user_id, $availability);

    if ($result) {
        $_SESSION['alert'] = 'success';
        $_SESSION['text'] = 'Driver availability updated successfully.';
    } else {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'An error occurred while updating availability.';
    }

    header('Location: ../../drivers.php');
    exit;
}
?>

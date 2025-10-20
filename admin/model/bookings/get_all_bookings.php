<?php
include_once '../../controller/function.php';
include_once '../../../include/config.php';

$BookingClass = new BookingClass($conn);
$bookings = $BookingClass->getAllBookings();

header('Content-Type: application/json');
echo json_encode($bookings);
?>
<?php
include_once '../../controller/function.php';
include_once '../../../include/config.php';

$BookingClass = new BookingClass($conn);

if (isset($_GET['booking_id'])) {
    $booking_id = $_GET['booking_id'];
    $booking = $BookingClass->getBookingById($booking_id);
    
    header('Content-Type: application/json');
    echo json_encode($booking);
} else {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Booking ID not provided']);
}
?>
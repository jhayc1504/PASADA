<?php
session_start();
include_once __DIR__ . '/../../controller/function.php';
include_once __DIR__ . '/../../../include/config.php';

$BookingClass = new BookingClass($conn);

if (isset($_POST['submit'])) {
    $commuter_id = $_POST['commuter_id'];
    $pickup_location = trim($_POST['pickup_location']);
    $dropoff_location = trim($_POST['dropoff_location']);
    $passenger_type = $_POST['passenger_type'] ?? 'regular';
    $payment_method = $_POST['payment_method'] ?? 'cash';

    // Create the booking with passenger type
    $result = $BookingClass->createBooking(
        $commuter_id,
        $pickup_location,
        $dropoff_location,
        $passenger_type,
        $payment_method
    );

    if ($result) {
        $_SESSION['alert'] = 'success';
        $_SESSION['text'] = 'New booking created successfully with ' . ucfirst($passenger_type) . ' fare rate.';
    } else {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'An error occurred while creating the booking.';
    }

    header('Location: ../../bookings.php');
    exit;
}
?>
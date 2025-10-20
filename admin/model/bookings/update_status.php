<?php
session_start();
include_once '../../controller/function.php';
include_once '../../../include/config.php';

$BookingClass = new BookingClass($conn);

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['submit'])) {
    header('Content-Type: application/json');

    $booking_id = $_POST['booking_id'] ?? null;
    $status = $_POST['status'] ?? null;
    $driver_id = $_POST['driver_id'] ?? null;

    if (!$booking_id || !$status) {
        echo json_encode(['success' => false, 'message' => 'Missing required parameters.']);
        exit;
    }

    // For accepting bookings, assign driver
    if ($status === 'accepted' && $driver_id) {
        // Get fare for the booking
        $booking = $BookingClass->getBookingById($booking_id);
        if (!$booking) {
            echo json_encode(['success' => false, 'message' => 'Booking not found.']);
            exit;
        }

        $fare = $booking['fare'];
        $result = $BookingClass->assignDriver($booking_id, $driver_id, $fare);
    } else {
        // Regular status update
        $result = $BookingClass->updateBookingStatus($booking_id, $status);
    }

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Booking status updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update booking status.']);
    }
    exit;
}

// Handle form submissions (existing functionality)
if (isset($_POST['submit'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    // Update booking status
    $result = $BookingClass->updateBookingStatus($booking_id, $status);

    if ($result) {
        $_SESSION['alert'] = 'success';
        $_SESSION['text'] = 'Booking status updated successfully.';
    } else {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'An error occurred while updating status.';
    }

    header('Location: ../../bookings.php');
    exit;
}
?>

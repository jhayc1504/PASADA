<?php
session_start();
include_once 'function.php';
include_once '../../include/config.php';

$BookingClass = new BookingClass($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $booking_id = $_POST['booking_id'] ?? null;

    if (!$booking_id) {
        echo json_encode(['success' => false, 'message' => 'Booking ID is required.']);
        exit;
    }

    try {
        // Get booking details with additional information
        $sql = "SELECT b.*,
                CONCAT(c.first_name, ' ', c.last_name) as commuter_name,
                CONCAT(d.first_name, ' ', d.last_name) as driver_name,
                di.vehicle_type,
                di.plate_number,
                di.rating as driver_rating
                FROM `bookings` b
                LEFT JOIN `users` c ON b.commuter_id = c.user_id
                LEFT JOIN `users` d ON b.driver_id = d.user_id
                LEFT JOIN `driver_info` di ON d.user_id = di.user_id
                WHERE b.booking_id = ?";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Database prepare error: ' . $conn->error]);
            exit;
        }

        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $booking = $result->fetch_assoc();
            echo json_encode(['success' => true, 'booking' => $booking]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Booking not found.']);
        }

        $stmt->close();
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Exception: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>

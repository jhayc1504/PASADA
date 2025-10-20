<?php

// ========== USER CLASS ==========
if (!class_exists('UserClass')) {
    class UserClass {
        private $conn;

        function __construct($conn) {
            $this->conn = $conn;
        }

        // CREATE
        function createUser($first_name, $last_name, $email, $phone, $username, $password, $user_type, $photo = '') {
            $sql = "INSERT INTO `users`(`first_name`, `last_name`, `email`, `phone`, `username`, `password`, `user_type`, `photo`) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssssssss", $first_name, $last_name, $email, $phone, $username, $password, $user_type, $photo);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // READ
        function getUserById($user_id) {
            $sql = "SELECT * FROM `users` WHERE `user_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();
            return $user;
        }

        function getAllUsers() {
            $sql = "SELECT * FROM `users` ORDER BY `user_id` DESC";
            $result = $this->conn->query($sql);
            $users = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $users[] = $row;
                }
            }
            return $users;
        }

        function getUsersByType($user_type) {
            $sql = "SELECT * FROM `users` WHERE `user_type` = ? ORDER BY `user_id` DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $user_type);
            $stmt->execute();
            $result = $stmt->get_result();
            $users = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $users[] = $row;
                }
            }
            $stmt->close();
            return $users;
        }

        function getActiveUsers() {
            $sql = "SELECT * FROM `users` WHERE `status` = 'active' ORDER BY `user_id` DESC";
            $result = $this->conn->query($sql);
            $users = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $users[] = $row;
                }
            }
            return $users;
        }

        // UPDATE
        function updateUser($user_id, $first_name, $last_name, $email, $phone, $username, $photo) {
            $sql = "UPDATE `users` SET `first_name` = ?, `last_name` = ?, `email` = ?, 
                    `phone` = ?, `username` = ?, `photo` = ? WHERE `user_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssssssi", $first_name, $last_name, $email, $phone, $username, $photo, $user_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        function updateUserStatus($user_id, $status) {
            $sql = "UPDATE `users` SET `status` = ? WHERE `user_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $status, $user_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        function updatePassword($user_id, $password) {
            $sql = "UPDATE `users` SET `password` = ? WHERE `user_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $password, $user_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // DELETE
        function deleteUser($user_id) {
            $sql = "DELETE FROM `users` WHERE `user_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // VALIDATION
        function emailExists($email, $exclude_user_id = null) {
            if ($exclude_user_id) {
                $sql = "SELECT `email` FROM `users` WHERE `email` = ? AND `user_id` != ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $email, $exclude_user_id);
            } else {
                $sql = "SELECT `email` FROM `users` WHERE `email` = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("s", $email);
            }
            $stmt->execute();
            $stmt->store_result();
            $count = $stmt->num_rows;
            $stmt->close();
            return $count > 0;
        }

        function usernameExists($username, $exclude_user_id = null) {
            if ($exclude_user_id) {
                $sql = "SELECT `username` FROM `users` WHERE `username` = ? AND `user_id` != ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $username, $exclude_user_id);
            } else {
                $sql = "SELECT `username` FROM `users` WHERE `username` = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("s", $username);
            }
            $stmt->execute();
            $stmt->store_result();
            $count = $stmt->num_rows;
            $stmt->close();
            return $count > 0;
        }

        // LOGIN
        function loginUser($username, $password) {
            $sql = "SELECT * FROM `users` WHERE `username` = ? AND `status` = 'active'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    $stmt->close();
                    return $user;
                }
            }
            $stmt->close();
            return false;
        }
    }
}

// ========== BOOKING CLASS ==========
if (!class_exists('BookingClass')) {
    class BookingClass {
        private $conn;

        function __construct($conn) {
            $this->conn = $conn;
        }

        // CREATE
        function createBooking($commuter_id, $pickup_location, $dropoff_location, $passenger_type = 'regular', $num_commuters = 1, $payment_method = 'cash') {
            // Get base fare based on passenger type and multiply by number of commuters
            $base_fare = $this->getFareByPassengerType($passenger_type);
            $fare = $base_fare * $num_commuters;

            $sql = "INSERT INTO `bookings`(`commuter_id`, `pickup_location`, `dropoff_location`, `passenger_type`, `num_commuters`, `fare`, `payment_method`)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("issidis", $commuter_id, $pickup_location, $dropoff_location, $passenger_type, $num_commuters, $fare, $payment_method);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }
        
        // Get fare by passenger type
        function getFareByPassengerType($passenger_type) {
            // Check if fare_rates table exists
            $table_check = $this->conn->query("SHOW TABLES LIKE 'fare_rates'");
            if ($table_check->num_rows == 0) {
                // Table doesn't exist, return default fares
                $default_fares = [
                    'regular' => 20.00,
                    'student' => 15.00,
                    'pwd' => 15.00,
                    'senior' => 15.00
                ];
                return $default_fares[$passenger_type] ?? 20.00;
            }
            
            $sql = "SELECT `base_fare` FROM `fare_rates` WHERE `passenger_type` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $passenger_type);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $stmt->close();
                return $row['base_fare'];
            }
            
            $stmt->close();
            return 50.00; // Default fare
        }
        
        // Get all fare rates
        function getAllFareRates() {
            // Check if fare_rates table exists
            $table_check = $this->conn->query("SHOW TABLES LIKE 'fare_rates'");
            if ($table_check->num_rows == 0) {
                // Table doesn't exist, return default rates
                return [
                    ['passenger_type' => 'regular', 'base_fare' => 20.00, 'description' => 'Standard fare'],
                    ['passenger_type' => 'student', 'base_fare' => 15.00, 'description' => 'Student discount'],
                    ['passenger_type' => 'pwd', 'base_fare' => 15.00, 'description' => 'PWD discount'],
                    ['passenger_type' => 'senior', 'base_fare' => 15.00, 'description' => 'Senior discount']
                ];
            }

            $sql = "SELECT * FROM `fare_rates` ORDER BY `base_fare` ASC";
            $result = $this->conn->query($sql);
            $rates = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $rates[] = $row;
                }
            }
            return $rates;
        }

        // READ
        function getBookingById($booking_id) {
            $sql = "SELECT b.*, 
                    CONCAT(c.first_name, ' ', c.last_name) as commuter_name,
                    CONCAT(d.first_name, ' ', d.last_name) as driver_name
                    FROM `bookings` b
                    LEFT JOIN `users` c ON b.commuter_id = c.user_id
                    LEFT JOIN `users` d ON b.driver_id = d.user_id
                    WHERE b.booking_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $booking = $result->fetch_assoc();
            $stmt->close();
            return $booking;
        }

        function getAllBookings() {
            $sql = "SELECT b.*, 
                    CONCAT(c.first_name, ' ', c.last_name) as commuter_name,
                    CONCAT(d.first_name, ' ', d.last_name) as driver_name
                    FROM `bookings` b
                    LEFT JOIN `users` c ON b.commuter_id = c.user_id
                    LEFT JOIN `users` d ON b.driver_id = d.user_id
                    ORDER BY b.created_at DESC";
            $result = $this->conn->query($sql);
            $bookings = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $bookings[] = $row;
                }
            }
            return $bookings;
        }

        function getBookingsByStatus($status) {
            $sql = "SELECT b.*, 
                    CONCAT(c.first_name, ' ', c.last_name) as commuter_name,
                    CONCAT(d.first_name, ' ', d.last_name) as driver_name
                    FROM `bookings` b
                    LEFT JOIN `users` c ON b.commuter_id = c.user_id
                    LEFT JOIN `users` d ON b.driver_id = d.user_id
                    WHERE b.status = ?
                    ORDER BY b.created_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $status);
            $stmt->execute();
            $result = $stmt->get_result();
            $bookings = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $bookings[] = $row;
                }
            }
            $stmt->close();
            return $bookings;
        }
        
        function getBookingsByPassengerType($passenger_type) {
            $sql = "SELECT b.*, 
                    CONCAT(c.first_name, ' ', c.last_name) as commuter_name,
                    CONCAT(d.first_name, ' ', d.last_name) as driver_name
                    FROM `bookings` b
                    LEFT JOIN `users` c ON b.commuter_id = c.user_id
                    LEFT JOIN `users` d ON b.driver_id = d.user_id
                    WHERE b.passenger_type = ?
                    ORDER BY b.created_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $passenger_type);
            $stmt->execute();
            $result = $stmt->get_result();
            $bookings = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $bookings[] = $row;
                }
            }
            $stmt->close();
            return $bookings;
        }

        // UPDATE
        function updateBookingStatus($booking_id, $status) {
            $sql = "UPDATE `bookings` SET `status` = ? WHERE `booking_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $status, $booking_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        function assignDriver($booking_id, $driver_id, $fare) {
            $sql = "UPDATE `bookings` SET `driver_id` = ?, `fare` = ?, `status` = 'accepted', 
                    `accepted_at` = NOW() WHERE `booking_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("idi", $driver_id, $fare, $booking_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // DELETE
        function deleteBooking($booking_id) {
            $sql = "DELETE FROM `bookings` WHERE `booking_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $booking_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // STATISTICS
        function getTotalBookings() {
            $sql = "SELECT COUNT(*) as total FROM `bookings`";
            $result = $this->conn->query($sql);
            $row = $result->fetch_assoc();
            return $row['total'];
        }

        function getBookingsByStatusCount($status) {
            $sql = "SELECT COUNT(*) as total FROM `bookings` WHERE `status` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $status);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            return $row['total'];
        }

        function getBookingsByDriver($driver_id) {
            $sql = "SELECT b.*,
                    CONCAT(c.first_name, ' ', c.last_name) as commuter_name
                    FROM `bookings` b
                    LEFT JOIN `users` c ON b.commuter_id = c.user_id
                    WHERE b.driver_id = ?
                    ORDER BY b.created_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $driver_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $bookings = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $bookings[] = $row;
                }
            }
            $stmt->close();
            return $bookings;
        }
    }
}

// ========== DRIVER INFO CLASS ==========
if (!class_exists('DriverInfoClass')) {
    class DriverInfoClass {
        private $conn;

        function __construct($conn) {
            $this->conn = $conn;
        }

        // CREATE
        function createDriverInfo($user_id, $license_number, $vehicle_type, $plate_number, $vehicle_model) {
            $sql = "INSERT INTO `driver_info`(`user_id`, `license_number`, `vehicle_type`, `plate_number`, `vehicle_model`) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("issss", $user_id, $license_number, $vehicle_type, $plate_number, $vehicle_model);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // READ
        function getDriverInfoByUserId($user_id) {
            $sql = "SELECT di.*, CONCAT(u.first_name, ' ', u.last_name) as driver_name, u.email, u.phone
                    FROM `driver_info` di
                    LEFT JOIN `users` u ON di.user_id = u.user_id
                    WHERE di.user_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $driver = $result->fetch_assoc();
            $stmt->close();
            return $driver;
        }

        function getAllDrivers() {
            $sql = "SELECT di.*, CONCAT(u.first_name, ' ', u.last_name) as driver_name, u.email, u.phone, u.status
                    FROM `driver_info` di
                    LEFT JOIN `users` u ON di.user_id = u.user_id
                    ORDER BY di.driver_info_id DESC";
            $result = $this->conn->query($sql);
            $drivers = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $drivers[] = $row;
                }
            }
            return $drivers;
        }

        // UPDATE
        function updateDriverInfo($user_id, $license_number, $vehicle_type, $plate_number, $vehicle_model) {
            $sql = "UPDATE `driver_info` SET `license_number` = ?, `vehicle_type` = ?, 
                    `plate_number` = ?, `vehicle_model` = ? WHERE `user_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssssi", $license_number, $vehicle_type, $plate_number, $vehicle_model, $user_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        function updateAvailability($user_id, $availability) {
            $sql = "UPDATE `driver_info` SET `availability` = ? WHERE `user_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $availability, $user_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // DELETE
        function deleteDriverInfo($user_id) {
            $sql = "DELETE FROM `driver_info` WHERE `user_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }
    }
}

?>
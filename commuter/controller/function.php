<?php

// ========== CLIENT CLASS ==========
if (!class_exists('ClientClass')) {
    class ClientClass {
        private $conn;

        function __construct($conn) {
            $this->conn = $conn;
        }

        // CREATE
        function createClient($full_name, $contact_number, $email, $address, $photo = '') {
            $sql = "INSERT INTO `clients`(`full_name`, `contact_number`, `email`, `address`, `photo`) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssss", $full_name, $contact_number, $email, $address, $photo);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // READ
        function getClientById($client_id) {
            $sql = "SELECT * FROM `clients` WHERE `client_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $client_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $client = $result->fetch_assoc();
            $stmt->close();
            return $client;
        }

        function getAllClients() {
            $sql = "SELECT * FROM `clients` ORDER BY `client_id` DESC";
            $result = $this->conn->query($sql);
            $clients = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $clients[] = $row;
                }
            }
            return $clients;
        }

        function getActiveClients() {
            $sql = "SELECT * FROM `clients` WHERE `status` = 'active' ORDER BY `client_id` DESC";
            $result = $this->conn->query($sql);
            $clients = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $clients[] = $row;
                }
            }
            return $clients;
        }

        // UPDATE
        function updateClient($client_id, $full_name, $contact_number, $email, $address, $photo) {
            $sql = "UPDATE `clients` SET `full_name` = ?, `contact_number` = ?, `email` = ?, 
                    `address` = ?, `photo` = ? WHERE `client_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssssi", $full_name, $contact_number, $email, $address, $photo, $client_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        function updateClientStatus($client_id, $status) {
            $sql = "UPDATE `clients` SET `status` = ? WHERE `client_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $status, $client_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // DELETE
        function deleteClient($client_id) {
            $sql = "DELETE FROM `clients` WHERE `client_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $client_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // VALIDATION
        function emailExists($email) {
            $sql = "SELECT `email` FROM `clients` WHERE `email` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            $count = $stmt->num_rows;
            $stmt->close();
            return $count > 0;
        }
    }
}

// ========== PET CLASS ==========
if (!class_exists('PetClass')) {
    class PetClass {
        private $conn;

        function __construct($conn) {
            $this->conn = $conn;
        }

        // CREATE
        function createPet($client_id, $pet_name, $pet_category, $breed, $age, $weight, $color, $gender, $medical_notes) {
            $sql = "INSERT INTO `pets`(`client_id`, `pet_name`, `pet_category`, `breed`, `age`, `weight`, `color`, `gender`, `medical_notes`) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("isssissss", $client_id, $pet_name, $pet_category, $breed, $age, $weight, $color, $gender, $medical_notes);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // READ
        function getPetById($pet_id) {
            $sql = "SELECT * FROM `pets` WHERE `pet_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $pet_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $pet = $result->fetch_assoc();
            $stmt->close();
            return $pet;
        }

        function getAllPets() {
            $sql = "SELECT p.*, c.full_name as owner_name FROM `pets` p
                    LEFT JOIN `clients` c ON p.client_id = c.client_id
                    ORDER BY p.pet_id DESC";
            $result = $this->conn->query($sql);
            $pets = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $pets[] = $row;
                }
            }
            return $pets;
        }

        function getPetsByClient($client_id) {
            $sql = "SELECT * FROM `pets` WHERE `client_id` = ? ORDER BY `pet_id` DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $client_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $pets = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $pets[] = $row;
                }
            }
            $stmt->close();
            return $pets;
        }

        function getPetsByCategory($pet_category) {
            $sql = "SELECT p.*, c.full_name as owner_name FROM `pets` p
                    LEFT JOIN `clients` c ON p.client_id = c.client_id
                    WHERE p.pet_category = ? ORDER BY p.pet_id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $pet_category);
            $stmt->execute();
            $result = $stmt->get_result();
            $pets = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $pets[] = $row;
                }
            }
            $stmt->close();
            return $pets;
        }

        // UPDATE
        function updatePet($pet_id, $pet_name, $pet_category, $breed, $age, $weight, $color, $gender, $medical_notes) {
            $sql = "UPDATE `pets` SET `pet_name` = ?, `pet_category` = ?, `breed` = ?, `age` = ?, 
                    `weight` = ?, `color` = ?, `gender` = ?, `medical_notes` = ? WHERE `pet_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssidsssi", $pet_name, $pet_category, $breed, $age, $weight, $color, $gender, $medical_notes, $pet_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // DELETE
        function deletePet($pet_id) {
            $sql = "DELETE FROM `pets` WHERE `pet_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $pet_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }
    }
}

// ========== APPOINTMENT CLASS ==========
if (!class_exists('AppointmentClass')) {
    class AppointmentClass {
        private $conn;

        function __construct($conn) {
            $this->conn = $conn;
        }

        // CREATE
        function createAppointment($client_id, $pet_id, $vet_id, $appointment_date, $appointment_time, 
                                   $duration_minutes, $service_type, $purpose, $notes) {
            $sql = "INSERT INTO `appointments`(`client_id`, `pet_id`, `vet_id`, `appointment_date`, `appointment_time`, 
                    `duration_minutes`, `service_type`, `purpose`, `notes`) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("iiissssss", $client_id, $pet_id, $vet_id, $appointment_date, $appointment_time, 
                             $duration_minutes, $service_type, $purpose, $notes);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // READ
        function getAppointmentById($appointment_id) {
            $sql = "SELECT a.*, c.full_name as client_name, p.pet_name, 
                    CONCAT(v.first_name, ' ', v.last_name) as vet_name
                    FROM `appointments` a
                    LEFT JOIN `clients` c ON a.client_id = c.client_id
                    LEFT JOIN `pets` p ON a.pet_id = p.pet_id
                    LEFT JOIN `veterinarians` v ON a.vet_id = v.vet_id
                    WHERE a.appointment_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $appointment_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $appointment = $result->fetch_assoc();
            $stmt->close();
            return $appointment;
        }

        function getAllAppointments() {
            $sql = "SELECT a.*, c.full_name as client_name, p.pet_name, 
                    CONCAT(v.first_name, ' ', v.last_name) as vet_name
                    FROM `appointments` a
                    LEFT JOIN `clients` c ON a.client_id = c.client_id
                    LEFT JOIN `pets` p ON a.pet_id = p.pet_id
                    LEFT JOIN `veterinarians` v ON a.vet_id = v.vet_id
                    ORDER BY a.appointment_date DESC, a.appointment_time DESC";
            $result = $this->conn->query($sql);
            $appointments = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $appointments[] = $row;
                }
            }
            return $appointments;
        }

        function getAppointmentsByStatus($status) {
            $sql = "SELECT a.*, c.full_name as client_name, p.pet_name, 
                    CONCAT(v.first_name, ' ', v.last_name) as vet_name
                    FROM `appointments` a
                    LEFT JOIN `clients` c ON a.client_id = c.client_id
                    LEFT JOIN `pets` p ON a.pet_id = p.pet_id
                    LEFT JOIN `veterinarians` v ON a.vet_id = v.vet_id
                    WHERE a.status = ?
                    ORDER BY a.appointment_date DESC, a.appointment_time DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $status);
            $stmt->execute();
            $result = $stmt->get_result();
            $appointments = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $appointments[] = $row;
                }
            }
            $stmt->close();
            return $appointments;
        }

        function getAppointmentsByVet($vet_id) {
            $sql = "SELECT a.*, c.full_name as client_name, p.pet_name
                    FROM `appointments` a
                    LEFT JOIN `clients` c ON a.client_id = c.client_id
                    LEFT JOIN `pets` p ON a.pet_id = p.pet_id
                    WHERE a.vet_id = ?
                    ORDER BY a.appointment_date DESC, a.appointment_time DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $vet_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $appointments = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $appointments[] = $row;
                }
            }
            $stmt->close();
            return $appointments;
        }

        function getAppointmentsByDate($appointment_date) {
            $sql = "SELECT a.*, c.full_name as client_name, p.pet_name, 
                    CONCAT(v.first_name, ' ', v.last_name) as vet_name
                    FROM `appointments` a
                    LEFT JOIN `clients` c ON a.client_id = c.client_id
                    LEFT JOIN `pets` p ON a.pet_id = p.pet_id
                    LEFT JOIN `veterinarians` v ON a.vet_id = v.vet_id
                    WHERE a.appointment_date = ?
                    ORDER BY a.appointment_time ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $appointment_date);
            $stmt->execute();
            $result = $stmt->get_result();
            $appointments = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $appointments[] = $row;
                }
            }
            $stmt->close();
            return $appointments;
        }

        // UPDATE
        function updateAppointment($appointment_id, $appointment_date, $appointment_time, $duration_minutes, 
                                   $service_type, $purpose, $notes) {
            $sql = "UPDATE `appointments` SET `appointment_date` = ?, `appointment_time` = ?, 
                    `duration_minutes` = ?, `service_type` = ?, `purpose` = ?, `notes` = ? 
                    WHERE `appointment_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssisssi", $appointment_date, $appointment_time, $duration_minutes, 
                             $service_type, $purpose, $notes, $appointment_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        function updateAppointmentStatus($appointment_id, $status) {
            $sql = "UPDATE `appointments` SET `status` = ? WHERE `appointment_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $status, $appointment_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // DELETE
        function deleteAppointment($appointment_id) {
            $sql = "DELETE FROM `appointments` WHERE `appointment_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $appointment_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }
    }
}

// ========== VETERINARIAN CLASS ==========
if (!class_exists('VeterinarianClass')) {
    class VeterinarianClass {
        private $conn;

        function __construct($conn) {
            $this->conn = $conn;
        }

        // CREATE
        function createVeterinarian($first_name, $last_name, $email, $phone_number, $username, $password, $photo = '') {
            $sql = "INSERT INTO `veterinarians`(`first_name`, `last_name`, `email`, `phone_number`, `username`, `password`, `photo`) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssssss", $first_name, $last_name, $email, $phone_number, $username, $password, $photo);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // READ
        function getVeterinarianById($vet_id) {
            $sql = "SELECT * FROM `veterinarians` WHERE `vet_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $vet_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $vet = $result->fetch_assoc();
            $stmt->close();
            return $vet;
        }

        function getAllVeterinarians() {
            $sql = "SELECT * FROM `veterinarians` ORDER BY `vet_id` DESC";
            $result = $this->conn->query($sql);
            $vets = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $vets[] = $row;
                }
            }
            return $vets;
        }

        function getActiveVeterinarians() {
            $sql = "SELECT * FROM `veterinarians` WHERE `account_status` = 'true' ORDER BY `vet_id` DESC";
            $result = $this->conn->query($sql);
            $vets = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $vets[] = $row;
                }
            }
            return $vets;
        }

        // UPDATE
        function updateVeterinarian($vet_id, $first_name, $last_name, $email, $phone_number, $username, $photo) {
            $sql = "UPDATE `veterinarians` SET `first_name` = ?, `last_name` = ?, `email` = ?, 
                    `phone_number` = ?, `username` = ?, `photo` = ? WHERE `vet_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssssssi", $first_name, $last_name, $email, $phone_number, $username, $photo, $vet_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        function updateVetStatus($vet_id, $account_status) {
            $sql = "UPDATE `veterinarians` SET `account_status` = ? WHERE `vet_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $account_status, $vet_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // DELETE
        function deleteVeterinarian($vet_id) {
            $sql = "DELETE FROM `veterinarians` WHERE `vet_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $vet_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // VALIDATION
        function usernameExists($username) {
            $sql = "SELECT `username` FROM `veterinarians` WHERE `username` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();
            $count = $stmt->num_rows;
            $stmt->close();
            return $count > 0;
        }
    }
}

// ========== STAFF CLASS ==========
if (!class_exists('StaffClass')) {
    class StaffClass {
        private $conn;

        function __construct($conn) {
            $this->conn = $conn;
        }

        // CREATE
        function createStaff($first_name, $last_name, $email, $phone_number, $username, $password, $position, $photo = '') {
            $sql = "INSERT INTO `staff`(`first_name`, `last_name`, `email`, `phone_number`, `username`, `password`, `position`, `photo`) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssssssss", $first_name, $last_name, $email, $phone_number, $username, $password, $position, $photo);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        
        // READ
        function getStaffById($staff_id) {
            $sql = "SELECT * FROM `staff` WHERE `staff_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $staff_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $staff = $result->fetch_assoc();
            $stmt->close();
            return $staff;
        }

        function getAllStaff() {
            $sql = "SELECT * FROM `staff` ORDER BY `staff_id` DESC";
            $result = $this->conn->query($sql);
            $staff_list = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $staff_list[] = $row;
                }
            }
            return $staff_list;
        }

        // UPDATE
        function updateStaff($staff_id, $first_name, $last_name, $email, $phone_number, $username, $position, $photo) {
            $sql = "UPDATE `staff` SET `first_name` = ?, `last_name` = ?, `email` = ?, 
                    `phone_number` = ?, `username` = ?, `position` = ?, `photo` = ? WHERE `staff_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssssssi", $first_name, $last_name, $email, $phone_number, $username, $position, $photo, $staff_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // DELETE
        function deleteStaff($staff_id) {
            $sql = "DELETE FROM `staff` WHERE `staff_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $staff_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // Add this method to StaffClass (after updateStaff method)
        function updateStaffStatus($staff_id, $account_status) {
            $sql = "UPDATE `staff` SET `account_status` = ? WHERE `staff_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("si", $account_status, $staff_id);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }

        // Add this method to StaffClass (after getAllStaff method)
        function getActiveStaff() {
            $sql = "SELECT * FROM `staff` WHERE `account_status` = 'true' ORDER BY `staff_id` DESC";
            $result = $this->conn->query($sql);
            $staff_list = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $staff_list[] = $row;
                }
            }
            return $staff_list;
        }

        // Add this validation method to StaffClass
        function usernameExists($username) {
            $sql = "SELECT `username` FROM `staff` WHERE `username` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();
            $count = $stmt->num_rows;
            $stmt->close();
            return $count > 0;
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
            // Get fare based on passenger type
            $fare = $this->getFareByPassengerType($passenger_type);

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
                    'regular' => 50.00,
                    'student' => 20.00,
                    'pwd' => 15.00,
                    'senior' => 15.00
                ];
                return $default_fares[$passenger_type] ?? 50.00;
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
                    ['passenger_type' => 'regular', 'base_fare' => 50.00, 'description' => 'Standard fare'],
                    ['passenger_type' => 'student', 'base_fare' => 20.00, 'description' => 'Student discount'],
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

        function getBookingsByCommuter($commuter_id) {
            $sql = "SELECT b.*,
                    CONCAT(d.first_name, ' ', d.last_name) as driver_name
                    FROM `bookings` b
                    LEFT JOIN `users` d ON b.driver_id = d.user_id
                    WHERE b.commuter_id = ?
                    ORDER BY b.created_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $commuter_id);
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

        function getRecentBookingsByCommuter($commuter_id, $limit = 5) {
            $sql = "SELECT b.*,
                    CONCAT(d.first_name, ' ', d.last_name) as driver_name
                    FROM `bookings` b
                    LEFT JOIN `users` d ON b.driver_id = d.user_id
                    WHERE b.commuter_id = ?
                    ORDER BY b.created_at DESC
                    LIMIT ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ii", $commuter_id, $limit);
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

        function getTotalBookingsByCommuter($commuter_id) {
            $sql = "SELECT COUNT(*) as total FROM `bookings` WHERE `commuter_id` = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $commuter_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            return $row['total'];
        }

        function getCompletedBookingsByCommuter($commuter_id) {
            $sql = "SELECT COUNT(*) as total FROM `bookings` WHERE `commuter_id` = ? AND `status` = 'completed'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $commuter_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            return $row['total'];
        }

        function getPendingBookingsByCommuter($commuter_id) {
            $sql = "SELECT COUNT(*) as total FROM `bookings` WHERE `commuter_id` = ? AND `status` = 'pending'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $commuter_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            return $row['total'];
        }

        function getCancelledBookingsByCommuter($commuter_id) {
            $sql = "SELECT COUNT(*) as total FROM `bookings` WHERE `commuter_id` = ? AND `status` = 'cancelled'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $commuter_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            return $row['total'];
        }

        function getTotalSpentByCommuter($commuter_id) {
            $sql = "SELECT SUM(fare) as total FROM `bookings` WHERE `commuter_id` = ? AND `status` = 'completed'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $commuter_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            return $row['total'] ?? 0;
        }

        function getAverageRatingByCommuter($commuter_id) {
            $sql = "SELECT AVG(r.driver_rating) as average
                    FROM `ratings` r
                    INNER JOIN `bookings` b ON r.booking_id = b.booking_id
                    WHERE b.commuter_id = ? AND r.driver_rating IS NOT NULL";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $commuter_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();
            return round($row['average'] ?? 0, 1);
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

        function getOngoingBookingByCommuter($commuter_id) {
            $sql = "SELECT b.*,
                    CONCAT(d.first_name, ' ', d.last_name) as driver_name,
                    d.phone as driver_phone,
                    di.rating as driver_rating,
                    di.vehicle_type,
                    di.plate_number
                    FROM `bookings` b
                    LEFT JOIN `users` d ON b.driver_id = d.user_id
                    LEFT JOIN `driver_info` di ON d.user_id = di.user_id
                    WHERE b.commuter_id = ? AND b.status = 'ongoing'
                    ORDER BY b.created_at DESC
                    LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $commuter_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $booking = $result->fetch_assoc();
            if ($booking) {
                // Calculate ETA (placeholder - in a real app, this would be based on location/distance)
                $booking['eta'] = '8 mins';
            }
            $stmt->close();
            return $booking;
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

?>

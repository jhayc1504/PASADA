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

?>
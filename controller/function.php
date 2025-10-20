<?php

/**
 * PASADA RIDE SHARING SYSTEM
 * Login Class - Handles authentication for Admin, Driver, and Commuter
 */
class LoginClass {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Authenticate user from unified users table
     * Works for Admin, Driver, and Commuter
     */
    public function authenticateUser($usernameOrEmail, $password) {
        // Sanitize input
        $usernameOrEmail = $this->sanitize($usernameOrEmail);
        
        // Query from unified users table
        $sql = "SELECT * FROM `users` 
                WHERE (`email` = ? OR `username` = ?) 
                AND `status` = 'active' 
                LIMIT 1";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            error_log("Login prepare error: " . $this->conn->error);
            return false;
        }
        
        $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $row['password'])) {
                // Set session based on user type
                $this->setUserSession($row);
                
                // If driver, get additional driver info
                if ($row['user_type'] === 'driver') {
                    $driverInfo = $this->getDriverInfo($row['user_id']);
                    if ($driverInfo) {
                        $_SESSION['driver_info'] = $driverInfo;
                    }
                }
                
                $stmt->close();
                return $row;
            }
        }
        
        $stmt->close();
        return false;
    }
    
    /**
     * Get driver-specific information
     */
    private function getDriverInfo($userId) {
        $sql = "SELECT * FROM `driver_info` WHERE `user_id` = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $driverInfo = $result->fetch_assoc();
            $stmt->close();
            return $driverInfo;
        }
        
        $stmt->close();
        return null;
    }
    
    /**
     * Set session variables based on user type
     */
    private function setUserSession($user) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['user_type'];
        $_SESSION['user_type'] = $user['user_type'];
        $_SESSION['name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['phone'] = $user['phone'];
        
        // Set specific ID based on user type
        switch ($user['user_type']) {
            case 'admin':
                $_SESSION['admin_id'] = $user['user_id'];
                break;
            case 'driver':
                $_SESSION['driver_id'] = $user['user_id'];
                break;
            case 'commuter':
                $_SESSION['commuter_id'] = $user['user_id'];
                break;
        }
    }
    
    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && isset($_SESSION['role']);
    }
    
    /**
     * Get current user type
     */
    public function getUserType() {
        return $_SESSION['role'] ?? null;
    }
    
    /**
     * Logout user
     */
    public function logout() {
        session_unset();
        session_destroy();
        return true;
    }
    
    /**
     * Sanitize input
     */
    private function sanitize($input) {
        return mysqli_real_escape_string($this->conn, trim($input));
    }
}


/**
 * PASADA RIDE SHARING SYSTEM
 * Signup Class - Handles registration for Commuters and Drivers
 */
class SignupClass {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Register a new commuter (passenger)
     */
    public function registerCommuter($data) {
        try {
            // Validate inputs
            $validation = $this->validateCommuterInputs($data);
            if (!$validation['valid']) {
                return [
                    "success" => false,
                    "message" => $validation['message']
                ];
            }
            
            // Sanitize inputs
            $sanitizedData = $this->sanitizeData($data);
            
            // Check if email/username already exists
            $existsCheck = $this->checkUserExists($sanitizedData['email'], $sanitizedData['username']);
            if (!$existsCheck['available']) {
                return [
                    "success" => false,
                    "message" => $existsCheck['message']
                ];
            }
            
            // Hash password
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
            
            // Insert commuter
            return $this->insertUser($sanitizedData, $hashedPassword, 'commuter');
            
        } catch (Exception $e) {
            error_log("Commuter registration error: " . $e->getMessage());
            return [
                "success" => false,
                "message" => "An error occurred during registration. Please try again."
            ];
        }
    }
    
    /**
     * Register a new driver
     */
    public function registerDriver($data) {
        try {
            // Validate inputs
            $validation = $this->validateDriverInputs($data);
            if (!$validation['valid']) {
                return [
                    "success" => false,
                    "message" => $validation['message']
                ];
            }
            
            // Sanitize inputs
            $sanitizedData = $this->sanitizeData($data);
            
            // Check if email/username already exists
            $existsCheck = $this->checkUserExists($sanitizedData['email'], $sanitizedData['username']);
            if (!$existsCheck['available']) {
                return [
                    "success" => false,
                    "message" => $existsCheck['message']
                ];
            }
            
            // Hash password
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
            
            // Start transaction
            $this->conn->begin_transaction();
            
            try {
                // Insert user
                $userResult = $this->insertUser($sanitizedData, $hashedPassword, 'driver');
                
                if ($userResult['success']) {
                    // Insert driver info
                    $driverInfoResult = $this->insertDriverInfo($userResult['user_id'], $data);
                    
                    if ($driverInfoResult['success']) {
                        $this->conn->commit();
                        return [
                            "success" => true,
                            "message" => "Driver registration successful! You can now login.",
                            "user_id" => $userResult['user_id'],
                            "redirect" => "login.php"
                        ];
                    } else {
                        $this->conn->rollback();
                        return $driverInfoResult;
                    }
                } else {
                    $this->conn->rollback();
                    return $userResult;
                }
                
            } catch (Exception $e) {
                $this->conn->rollback();
                throw $e;
            }
            
        } catch (Exception $e) {
            error_log("Driver registration error: " . $e->getMessage());
            return [
                "success" => false,
                "message" => "An error occurred during registration. Please try again."
            ];
        }
    }
    
    /**
     * Insert user into users table
     */
    private function insertUser($data, $hashedPassword, $userType) {
        $sql = "INSERT INTO `users`
                (`first_name`, `last_name`, `email`, `phone`, `username`, `password`,
                 `user_type`, `status`, `country`, `province`, `city`, `barangay`, `street`, `photo`, `created_at`)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'active', ?, ?, ?, ?, ?, NULL, NOW())";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            error_log("Database prepare error: " . $this->conn->error);
            return [
                "success" => false,
                "message" => "Database error. Please try again later."
            ];
        }

        $stmt->bind_param(
            "ssssssssssss",
            $data['firstName'],
            $data['lastName'],
            $data['email'],
            $data['phone'],
            $data['username'],
            $hashedPassword,
            $userType,
            $data['country'],
            $data['province'],
            $data['city'],
            $data['barangay'],
            $data['street']
        );

        if ($stmt->execute()) {
            $userId = $stmt->insert_id;
            $stmt->close();

            return [
                "success" => true,
                "message" => "Registration successful! You can now login.",
                "user_id" => $userId,
                "redirect" => "login.php"
            ];
        }

        error_log("Database execution error: " . $stmt->error);
        $stmt->close();
        return [
            "success" => false,
            "message" => "Registration failed. Please try again."
        ];
    }
    
    /**
     * Insert driver-specific information
     */
    private function insertDriverInfo($userId, $data) {
        $sql = "INSERT INTO `driver_info` 
                (`user_id`, `license_number`, `vehicle_type`, `plate_number`, 
                 `vehicle_model`, `availability`, `rating`, `total_rides`) 
                VALUES (?, ?, ?, ?, ?, 'offline', 5.00, 0)";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            error_log("Driver info prepare error: " . $this->conn->error);
            return [
                "success" => false,
                "message" => "Error saving driver information."
            ];
        }
        
        $licenseNumber = $this->sanitize($data['licenseNumber'] ?? '');
        $vehicleType = $this->sanitize($data['vehicleType'] ?? '');
        $plateNumber = $this->sanitize($data['plateNumber'] ?? '');
        $vehicleModel = $this->sanitize($data['vehicleModel'] ?? '');
        
        $stmt->bind_param(
            "issss",
            $userId,
            $licenseNumber,
            $vehicleType,
            $plateNumber,
            $vehicleModel
        );
        
        if ($stmt->execute()) {
            $stmt->close();
            return ["success" => true];
        }
        
        error_log("Driver info execution error: " . $stmt->error);
        $stmt->close();
        return [
            "success" => false,
            "message" => "Failed to save driver information."
        ];
    }
    
    /**
     * Check if email or username already exists
     */
    private function checkUserExists($email, $username) {
        $sql = "SELECT `user_id` FROM `users` WHERE `email` = ? OR `username` = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $stmt->close();
            return [
                "available" => false,
                "message" => "Email or username already exists. Please use a different one or login."
            ];
        }
        
        $stmt->close();
        return ["available" => true];
    }
    
    /**
     * Validate commuter inputs
     */
    private function validateCommuterInputs($data) {
        $requiredFields = ['firstName', 'lastName', 'email', 'phone', 'username', 'password'];
        
        foreach ($requiredFields as $field) {
            if (empty(trim($data[$field]))) {
                return [
                    "valid" => false,
                    "message" => "All fields are required."
                ];
            }
        }
        
        return $this->validateCommonFields($data);
    }
    
    /**
     * Validate driver inputs
     */
    private function validateDriverInputs($data) {
        $requiredFields = ['firstName', 'lastName', 'email', 'phone', 'username', 
                          'password', 'licenseNumber', 'vehicleType', 'plateNumber', 'vehicleModel'];
        
        foreach ($requiredFields as $field) {
            if (empty(trim($data[$field]))) {
                return [
                    "valid" => false,
                    "message" => "All fields are required for driver registration."
                ];
            }
        }
        
        // Validate license number format (example: D01-12-345678)
        if (!preg_match('/^[A-Z0-9\-]+$/i', $data['licenseNumber'])) {
            return [
                "valid" => false,
                "message" => "Invalid license number format."
            ];
        }
        
        // Validate plate number
        if (!preg_match('/^[A-Z0-9\s\-]+$/i', $data['plateNumber'])) {
            return [
                "valid" => false,
                "message" => "Invalid plate number format."
            ];
        }
        
        return $this->validateCommonFields($data);
    }
    
    /**
     * Validate common fields (email, phone, password, username)
     */
    private function validateCommonFields($data) {
        // Validate email format
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return [
                "valid" => false,
                "message" => "Invalid email format."
            ];
        }
        
        // Validate phone number (Philippine format: 09XXXXXXXXX or +639XXXXXXXXX)
        if (!$this->validatePhoneNumber($data['phone'])) {
            return [
                "valid" => false,
                "message" => "Invalid phone number. Use format: 09XXXXXXXXX"
            ];
        }
        
        // Validate password length
        if (strlen($data['password']) < 6) {
            return [
                "valid" => false,
                "message" => "Password must be at least 6 characters long."
            ];
        }
        
        // Validate username (alphanumeric and underscore only)
        if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $data['username'])) {
            return [
                "valid" => false,
                "message" => "Username must be 3-20 characters (letters, numbers, underscore only)."
            ];
        }
        
        // Validate name fields
        if (strlen(trim($data['firstName'])) < 2 || strlen(trim($data['lastName'])) < 2) {
            return [
                "valid" => false,
                "message" => "First name and last name must be at least 2 characters."
            ];
        }
        
        return ["valid" => true];
    }
    
    /**
     * Validate Philippine phone number
     */
    private function validatePhoneNumber($phone) {
        $cleanPhone = preg_replace('/[\s\-\(\)]/', '', $phone);
        return preg_match('/^(09|\+639)\d{9}$/', $cleanPhone);
    }
    
    /**
     * Sanitize all data
     */
    private function sanitizeData($data) {
        $sanitized = [];
        foreach ($data as $key => $value) {
            $sanitized[$key] = $this->sanitize($value);
        }
        return $sanitized;
    }
    
    /**
     * Sanitize single input
     */
    private function sanitize($input) {
        return mysqli_real_escape_string($this->conn, trim($input));
    }
}

?>
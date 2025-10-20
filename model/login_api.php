<?php
/**
 * PASADA RIDE SHARING SYSTEM
 * Login/Signin Endpoint
 * Handles login for Admin, Driver, and Commuter
 */

session_start();
require_once '../include/config.php';
require_once '../controller/function.php';

header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);
    exit;
}

try {
    // Get and sanitize input
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Validate required fields
    if (empty($username) || empty($password)) {
        echo json_encode([
            "success" => false,
            "message" => "Username/email and password are required"
        ]);
        exit;
    }
    
    // Check if LoginClass exists
    if (!class_exists('LoginClass')) {
        error_log("LoginClass not found!");
        echo json_encode([
            "success" => false,
            "message" => "System error: LoginClass not found"
        ]);
        exit;
    }
    
    // Initialize login class
    $loginObj = new LoginClass($conn);
    
    // Authenticate user
    $user = $loginObj->authenticateUser($username, $password);
    
    if ($user) {
        // Login successful - prepare response with redirect URL
        $redirectUrl = '';
        
        switch ($user['user_type']) {
            case 'admin':
                $redirectUrl = 'admin/dashboard.php';
                break;
            case 'driver':
                $redirectUrl = 'driver/dashboard.php';
                break;
            case 'commuter':
                $redirectUrl = 'commuter/dashboard.php';
                break;
            default:
                $redirectUrl = 'index.php';
        }
        
        $response = [
            "success" => true,
            "message" => "Login successful! Welcome " . $user['first_name'],
            "user" => [
                "user_id" => $user['user_id'],
                "user_type" => $user['user_type'],
                "name" => $user['first_name'] . ' ' . $user['last_name'],
                "email" => $user['email'],
                "phone" => $user['phone']
            ],
            "redirect" => $redirectUrl
        ];
        
        // Add driver info if user is a driver
        if ($user['user_type'] === 'driver' && isset($_SESSION['driver_info'])) {
            $response['user']['driver_info'] = [
                'vehicle_type' => $_SESSION['driver_info']['vehicle_type'],
                'plate_number' => $_SESSION['driver_info']['plate_number'],
                'availability' => $_SESSION['driver_info']['availability']
            ];
        }
        
        echo json_encode($response);
    } else {
        // Login failed
        echo json_encode([
            "success" => false,
            "message" => "Invalid username/email or password. Please try again."
        ]);
    }
    
} catch (Exception $e) {
    // Log error and return generic message
    error_log("Login error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage() // Show error for debugging
    ]);
}
?>
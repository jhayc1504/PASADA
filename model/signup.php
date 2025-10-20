<?php
session_start();
require_once '../include/config.php';
require_once '../controller/function.php';

header('Content-Type: application/json');
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(array("success" => false, "message" => "Invalid request method."));
    exit;
}
$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);

// Base required fields
$requiredFields = ['firstName', 'lastName', 'email', 'contactNumber', 'country', 'province', 'city', 'password'];

// Add optional fields for drivers
if (isset($data['user_type']) && $data['user_type'] === 'driver') {
    // Barangay and street are optional for drivers
} else {
    // For commuters, barangay and street are required
    $requiredFields[] = 'barangay';
    $requiredFields[] = 'street';
}

$missingFields = array();

foreach ($requiredFields as $field) {
    if (empty($data[$field])) {
        $missingFields[] = $field;
    }
}

if (!empty($missingFields)) {
    echo json_encode(array(
        "success" => false, 
        "message" => "Missing required fields: " . implode(', ', $missingFields)
    ));
    exit;
}

$signupObj = new SignupClass($conn);

// Determine user type and call appropriate method
if (isset($data['user_type'])) {
    if ($data['user_type'] === 'commuter') {
        $response = $signupObj->registerCommuter($data);
    } elseif ($data['user_type'] === 'driver') {
        $response = $signupObj->registerDriver($data);
    } else {
        $response = [
            "success" => false,
            "message" => "Invalid user type specified."
        ];
    }
} else {
    // Default to commuter if no type specified (for backward compatibility)
    $response = $signupObj->registerCommuter($data);
}

echo json_encode($response);
?>
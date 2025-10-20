<?php
session_start();
include_once __DIR__ . '/../../controller/function.php';
include_once __DIR__ . '/../../../include/config.php';

$UserClass = new UserClass($conn);
$DriverInfoClass = new DriverInfoClass($conn);

if (isset($_POST['submit'])) {
    $first_name = trim($_POST['firstName']);
    $last_name = trim($_POST['lastName']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $user_type = 'driver';
    $photo = '';
    
    // Driver info
    $license_number = trim($_POST['license_number']);
    $vehicle_type = $_POST['vehicle_type'];
    $plate_number = trim($_POST['plate_number']);
    $vehicle_model = trim($_POST['vehicle_model']);

    // Validate if email already exists
    if ($UserClass->emailExists($email)) {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'Email already exists in the system.';
        header('Location: ../../drivers.php');
        exit;
    }

    // Validate if username already exists
    if ($UserClass->usernameExists($username)) {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'Username already exists in the system.';
        header('Location: ../../drivers.php');
        exit;
    }

    // Create the user
    $userCreated = $UserClass->createUser(
        $first_name,
        $last_name,
        $email,
        $phone,
        $username,
        $password,
        $user_type,
        $photo
    );

    if ($userCreated) {
        // Get the newly created user ID
        $user = $UserClass->loginUser($username, $_POST['password']);
        
        if ($user) {
            // Create driver info
            $driverInfoCreated = $DriverInfoClass->createDriverInfo(
                $user['user_id'],
                $license_number,
                $vehicle_type,
                $plate_number,
                $vehicle_model
            );
            
            if ($driverInfoCreated) {
                $_SESSION['alert'] = 'success';
                $_SESSION['text'] = 'New driver added successfully.';
            } else {
                $_SESSION['alert'] = 'warning';
                $_SESSION['text'] = 'Driver user created but vehicle info failed.';
            }
        }
    } else {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'An error occurred while adding the driver.';
    }

    header('Location: ../../drivers.php');
    exit;
}
?>
<?php
include_once '../../controller/function.php';
include_once '../../../include/config.php';

$UserClass = new UserClass($conn);

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
    $user = $UserClass->getUserById($user_id);
    
    // Don't send password to client
    if ($user) {
        unset($user['password']);
    }
    
    header('Content-Type: application/json');
    echo json_encode($user);
} else {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'User ID not provided']);
}
?>

<?php
include_once '../../controller/function.php';
include_once '../../../include/config.php';

$UserClass = new UserClass($conn);
$users = $UserClass->getAllUsers();

// Remove passwords from response
foreach ($users as &$user) {
    unset($user['password']);
}

header('Content-Type: application/json');
echo json_encode($users);
?>
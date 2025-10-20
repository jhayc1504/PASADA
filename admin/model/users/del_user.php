
<?php
session_start();
include_once '../../controller/function.php';
include_once '../../../include/config.php';

$UserClass = new UserClass($conn);

if (isset($_POST['submit'])) {
    $user_id = $_POST["user_id"];

    // Prevent deleting admin users
    $user = $UserClass->getUserById($user_id);
    if ($user['user_type'] === 'admin') {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'Cannot delete admin users.';
        header('Location: ../../users.php');
        exit;
    }

    // Delete the user
    $query = $UserClass->deleteUser($user_id);
    
    if ($query) {
        $_SESSION['alert'] = 'success';
        $_SESSION['text'] = 'User deleted successfully.';
    } else {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'An error occurred while deleting the user.';
    }

    header('Location: ../../users.php');
    exit;
}
?>
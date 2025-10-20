
<?php
session_start();
include_once '../../controller/function.php';
include_once '../../../include/config.php';

$UserClass = new UserClass($conn);

if (isset($_POST['submit'])) {
    $user_id = $_POST['user_id'];
    $status = $_POST["status"];

    // Update the user status
    $update_result = $UserClass->updateUserStatus($user_id, $status);

    if ($update_result) {
        $_SESSION['alert'] = 'success';
        $_SESSION['text'] = 'User status updated successfully.';
    } else {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'An error occurred while updating status.';
    }

    header('Location: ../../users.php');
    exit;
}
?>

<?php
session_start();
include_once '../../controller/function.php';
include_once '../../../include/config.php';

$UserClass = new UserClass($conn);

if (isset($_POST['submit'])) {
    $user_id = $_POST['user_id'];
    $first_name = $_POST["firstName"];
    $last_name = $_POST["lastName"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $username = $_POST["username"];
    $photo = '';

    // Validate if email already exists (excluding current user)
    if ($UserClass->emailExists($email, $user_id)) {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'Email already exists for another user.';
        header('Location: ../../users.php');
        exit;
    }

    // Validate if username already exists (excluding current user)
    if ($UserClass->usernameExists($username, $user_id)) {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'Username already exists for another user.';
        header('Location: ../../users.php');
        exit;
    }

    // Update the user
    $update_result = $UserClass->updateUser(
        $user_id,
        $first_name,
        $last_name,
        $email,
        $phone,
        $username,
        $photo
    );

    if ($update_result) {
        $_SESSION['alert'] = 'success';
        $_SESSION['text'] = 'User information updated successfully.';
    } else {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'An error occurred while updating user information.';
    }

    header('Location: ../../users.php');
    exit;
}
?>

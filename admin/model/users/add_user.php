
<?php
session_start();
include_once '../../controller/function.php';
include_once '../../../include/config.php';

$UserClass = new UserClass($conn);

if (isset($_POST['submit'])) {
    $first_name = $_POST["firstName"];
    $last_name = $_POST["lastName"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT);
    $user_type = $_POST["user_type"];
    $photo = '';

    // Validate if email already exists
    if ($UserClass->emailExists($email)) {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'Email already exists in the system.';
        header('Location: ../../users.php');
        exit;
    }

    // Validate if username already exists
    if ($UserClass->usernameExists($username)) {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'Username already exists in the system.';
        header('Location: ../../users.php');
        exit;
    }

    // Create the new user
    $query = $UserClass->createUser(
        $first_name,
        $last_name,
        $email,
        $phone,
        $username,
        $password,
        $user_type,
        $photo
    );

    if ($query) {
        $_SESSION['alert'] = 'success';
        $_SESSION['text'] = 'New user added successfully.';
    } else {
        $_SESSION['alert'] = 'danger';
        $_SESSION['text'] = 'An error occurred while adding the user.';
    }

    header('Location: ../../users.php');
    exit;
}
?>
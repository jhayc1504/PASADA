<?php
session_start();
include '../include/config.php'; 
include 'controller/function.php';

$userId = $_SESSION['user_id'] ?? null;

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../index.php");
    exit();
} 

$role = $_SESSION['role'] ?? 'admin';
$userName = $_SESSION['name'] ?? 'Admin User';

// Get current page filename for active menu
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PASADA - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="css/admin.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg top-header">
        <div class="container">
            <a class="navbar-brand" href="index.php">PA<span>SADA</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav nav-menu">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage == 'users.php') ? 'active' : ''; ?>" href="users.php">
                            Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage == 'drivers.php') ? 'active' : ''; ?>" href="drivers.php">
                            Drivers
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage == '#') ? 'active' : ''; ?>" href="#">
                            Commuters
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($currentPage == 'bookings.php') ? 'active' : ''; ?>" href="bookings.php">
                            Bookings
                        </a>
                    </li>
                   
                    <li class="nav-item d-lg-none">
                        <hr class="dropdown-divider my-2">
                    </li>
                    <li class="nav-item d-lg-none">
                        <a class="nav-link" href="profile.php">
                            <i class="fas fa-user me-2"></i>My Profile
                        </a>
                    </li>
                    <li class="nav-item d-lg-none">
                        <a class="nav-link text-danger logout-btn" href="javascript:void(0)">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
            <div class="header-icons d-none d-lg-flex">
                <div style="position:relative">
                    <img src="../../assets/images/user/LOGO1.png" alt="User" class="user-avatar" id="profileBtn">
                    <div class="profile-dropdown" id="profileDropdown">
                        <div class="profile-header">
                            <img src="../../assets/images/user/LOGO1.png" alt="Admin">
                            <div class="profile-info">
                                <h6><?php echo htmlspecialchars($userName); ?></h6>
                                <small class="text-muted"><?php echo ucfirst($role); ?></small>
                            </div>
                        </div>
                        <a href="profile.php" class="dropdown-item">
                            <i class="fas fa-user"></i>
                            <span>My Profile</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="javascript:void(0)" class="dropdown-item logout logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.all.min.js"></script>
    
    <!-- Logout Handler Script -->
    <script>
    // Profile dropdown toggle
    document.getElementById('profileBtn')?.addEventListener('click', function(e) {
        e.stopPropagation();
        document.getElementById('profileDropdown').classList.toggle('show');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('profileDropdown');
        if (dropdown && !e.target.closest('.user-avatar') && !e.target.closest('.profile-dropdown')) {
            dropdown.classList.remove('show');
        }
    });

    // Logout functionality with SweetAlert2
    document.querySelectorAll('.logout-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Are you sure?',
                text: "You will be logged out of your account",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4CAF50',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, logout!',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Logging out...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Redirect to logout page
                    setTimeout(() => {
                        window.location.href = 'include/logout.php';
                    }, 500);
                }
            });
        });
    });
    </script>
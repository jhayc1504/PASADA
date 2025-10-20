<?php
include 'include/header.php';
include 'controller/function.php';

// Initialize database connection and classes
$conn = new mysqli('localhost', 'root', '', 'pasada_db');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$bookingClass = new BookingClass($conn);

// Get commuter ID from session (assuming user_id is stored in session)
$commuter_id = $_SESSION['user_id'] ?? 1; // Default to 1 for testing

// Fetch real booking statistics
$totalBookings = $bookingClass->getTotalBookingsByCommuter($commuter_id);
$completedRides = $bookingClass->getCompletedBookingsByCommuter($commuter_id);
$pendingBookings = $bookingClass->getPendingBookingsByCommuter($commuter_id);
$cancelledBookings = $bookingClass->getCancelledBookingsByCommuter($commuter_id);
$totalSpent = $bookingClass->getTotalSpentByCommuter($commuter_id);
$averageRating = $bookingClass->getAverageRatingByCommuter($commuter_id);

// Check for ongoing ride
$ongoingRide = $bookingClass->getOngoingBookingByCommuter($commuter_id);

// Fetch recent bookings (last 5)
$recentBookings = $bookingClass->getRecentBookingsByCommuter($commuter_id, 5);

// Format recent bookings for display
$formattedRecentBookings = [];
foreach ($recentBookings as $booking) {
    $formattedRecentBookings[] = [
        'booking_id' => $booking['booking_id'],
        'driver_name' => $booking['driver_name'] ?: null,
        'pickup' => $booking['pickup_location'],
        'dropoff' => $booking['dropoff_location'],
        'fare' => $booking['fare'],
        'status' => $booking['status'],
        'date' => date('M j, Y g:i A', strtotime($booking['created_at'])),
        'rating' => $booking['rating'] ?? null
    ];
}

// Static favorite drivers (this would need a favorites table in the future)
$favoriteDrivers = [
    [
        'driver_id' => 2,
        'name' => 'Juan Cruz',
        'rating' => 4.85,
        'total_rides' => 5,
        'vehicle' => 'Tricycle - ABC 1234'
    ],
    [
        'driver_id' => 3,
        'name' => 'Maria Santos',
        'rating' => 4.92,
        'total_rides' => 3,
        'vehicle' => 'Car - XYZ 5678'
    ]
];
?>

<main class="container-fluid">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); padding: 30px; border-radius: 16px; color: white; box-shadow: 0 4px 20px rgba(76, 175, 80, 0.3);">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h2 class="mb-2" style="font-weight: 700; font-size: 2rem;">
                            <i class="fas fa-home me-2"></i>Welcome Back!
                        </h2>
                        <p class="mb-0" style="opacity: 0.95; font-size: 1rem;">
                            Hi <strong><?php echo htmlspecialchars($userName); ?></strong>, where would you like to go today?
                        </p>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <a href="book-ride.php" class="btn btn-light btn-lg" style="border-radius: 50px; padding: 12px 30px; font-weight: 600;">
                            <i class="fas fa-plus-circle me-2"></i>Book a Ride
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-info">
                    <h6>Total Bookings</h6>
                    <h3><?php echo $totalBookings; ?></h3>
                    <small style="opacity: 0.9;">All time bookings</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h6>Completed Rides</h6>
                    <h3><?php echo $completedRides; ?></h3>
                    <small style="opacity: 0.9;">Successfully completed</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card" style="background: linear-gradient(135deg, #FFC107 0%, #FF9800 100%);">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h6>Pending</h6>
                    <h3><?php echo $pendingBookings; ?></h3>
                    <small style="opacity: 0.9;">Awaiting confirmation</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="stat-icon">
                    <i class="fas fa-peso-sign"></i>
                </div>
                <div class="stat-info">
                    <h6>Total Spent</h6>
                    <h3>₱<?php echo number_format($totalSpent, 2); ?></h3>
                    <small style="opacity: 0.9;">All time spending</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Ongoing Ride Alert -->
    <?php if (isset($ongoingRide)): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div style="background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%); padding: 24px; border-radius: 16px; color: white; box-shadow: 0 4px 20px rgba(33, 150, 243, 0.3);">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h4 style="margin: 0 0 16px 0; font-weight: 700;">
                            <i class="fas fa-motorcycle me-2"></i>Ride in Progress
                        </h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div style="background: rgba(255,255,255,0.15); padding: 16px; border-radius: 12px;">
                                    <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 0.85rem;">Driver</p>
                                    <h6 style="margin: 0; font-weight: 700;"><?php echo $ongoingRide['driver_name']; ?></h6>
                                    <div style="margin-top: 4px;">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star" style="color: <?php echo $i <= floor($ongoingRide['driver_rating']) ? '#FFC107' : 'rgba(255,255,255,0.3)'; ?>; font-size: 0.75rem;"></i>
                                        <?php endfor; ?>
                                        <span style="margin-left: 4px; font-size: 0.85rem;"><?php echo $ongoingRide['driver_rating']; ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div style="background: rgba(255,255,255,0.15); padding: 16px; border-radius: 12px;">
                                    <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 0.85rem;">Vehicle</p>
                                    <h6 style="margin: 0; font-weight: 700;"><?php echo $ongoingRide['vehicle_type']; ?></h6>
                                    <p style="margin: 4px 0 0 0; opacity: 0.9; font-size: 0.85rem;"><?php echo $ongoingRide['plate_number']; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                        <div style="background: rgba(255,255,255,0.15); padding: 20px; border-radius: 12px; display: inline-block;">
                            <p style="margin: 0 0 8px 0; opacity: 0.9; font-size: 0.85rem;">Estimated Arrival</p>
                            <h2 style="margin: 0; font-weight: 700; font-size: 2.5rem;"><?php echo $ongoingRide['eta']; ?></h2>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-light" style="border-radius: 50px; padding: 10px 24px; font-weight: 600;">
                                <i class="fas fa-map-marked-alt me-2"></i>Track Driver
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Quick Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.05)'">
                <div style="width: 60px; height: 60px; background: rgba(76, 175, 80, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <i class="fas fa-star" style="font-size: 28px; color: #FFC107;"></i>
                </div>
                <h3 style="margin: 0 0 8px 0; font-weight: 700; color: #1a2332;"><?php echo $averageRating; ?></h3>
                <p style="margin: 0; color: #666; font-size: 0.9rem; font-weight: 500;">Your Rating</p>
            </div>
        </div>
        
        
        <div class="col-md-4">
            <div style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.05)'">
                <div style="width: 60px; height: 60px; background: rgba(255, 152, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <i class="fas fa-route" style="font-size: 28px; color: #FF9800;"></i>
                </div>
                <h3 style="margin: 0 0 8px 0; font-weight: 700; color: #1a2332;">156 km</h3>
                <p style="margin: 0; color: #666; font-size: 0.9rem; font-weight: 500;">Total Distance</p>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="table-container">
                <div class="table-header">
                    <div>
                        <h3 class="table-title">
                            <i class="fas fa-history me-2" style="color: #4CAF50;"></i>Recent Bookings
                        </h3>
                        <p class="table-stats" style="margin: 0;">Your latest ride bookings</p>
                    </div>
                    <a href="my-bookings.php" class="btn btn-view">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>DRIVER</th>
                                <th>ROUTE</th>
                                <th>FARE</th>
                                <th>STATUS</th>
                                <th>DATE</th>
                                <th style="text-align: center;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($formattedRecentBookings as $booking):
                                $statusInfo = [
                                    'pending' => ['color' => '#FFC107', 'bg' => 'rgba(255, 193, 7, 0.1)', 'icon' => 'clock', 'text' => 'Pending'],
                                    'accepted' => ['color' => '#2196F3', 'bg' => 'rgba(33, 150, 243, 0.1)', 'icon' => 'check', 'text' => 'Accepted'],
                                    'ongoing' => ['color' => '#9C27B0', 'bg' => 'rgba(156, 39, 176, 0.1)', 'icon' => 'route', 'text' => 'Ongoing'],
                                    'completed' => ['color' => '#4CAF50', 'bg' => 'rgba(76, 175, 80, 0.1)', 'icon' => 'check-circle', 'text' => 'Completed'],
                                    'cancelled' => ['color' => '#F44336', 'bg' => 'rgba(244, 67, 54, 0.1)', 'icon' => 'times-circle', 'text' => 'Cancelled']
                                ];
                                $status = $statusInfo[$booking['status']];
                            ?>
                            <tr>
                                <td style="font-weight: 700; color: #4CAF50;">#<?php echo $booking['booking_id']; ?></td>
                                <td>
                                    <?php if ($booking['driver_name']): ?>
                                        <strong style="color: #1a2332;"><?php echo $booking['driver_name']; ?></strong>
                                        <?php if ($booking['rating']): ?>
                                            <div style="margin-top: 2px;">
                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star" style="color: <?php echo $i <= $booking['rating'] ? '#FFC107' : '#e0e0e0'; ?>; font-size: 0.7rem;"></i>
                                                <?php endfor; ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <em style="color: #999;">Not assigned</em>
                                    <?php endif; ?>
                                </td>
                                <td style="color: #666;">
                                    <div style="display: flex; flex-direction: column; gap: 4px;">
                                        <div>
                                            <i class="fas fa-map-marker-alt" style="color: #4CAF50; margin-right: 6px;"></i>
                                            <span style="font-size: 0.85rem;"><?php echo $booking['pickup']; ?></span>
                                        </div>
                                        <div>
                                            <i class="fas fa-flag-checkered" style="color: #F44336; margin-right: 6px;"></i>
                                            <span style="font-size: 0.85rem;"><?php echo $booking['dropoff']; ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-weight: 700; color: #1a2332;">
                                    <?php echo $booking['fare'] ? '₱' . number_format($booking['fare'], 2) : '<em style="color: #999;">TBD</em>'; ?>
                                </td>
                                <td>
                                    <span style="background: <?php echo $status['bg']; ?>; color: <?php echo $status['color']; ?>; padding: 6px 14px; border-radius: 50px; font-weight: 600; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fas fa-<?php echo $status['icon']; ?>"></i>
                                        <?php echo $status['text']; ?>
                                    </span>
                                </td>
                                <td style="color: #666;">
                                    <i class="far fa-clock me-1"></i><?php echo $booking['date']; ?>
                                </td>
                                <td style="text-align: center;">
                                    <button class="action-btn view-details-btn" title="View Details" style="border-color: #4CAF50;" data-booking-id="<?php echo $booking['booking_id']; ?>">
                                        <i class="fas fa-eye" style="color: #4CAF50;"></i>
                                    </button>
                                    <?php if ($booking['status'] == 'completed' && $booking['rating']): ?>
                                    <button class="action-btn" title="View Rating" style="border-color: #FFC107;">
                                        <i class="fas fa-star" style="color: #FFC107;"></i>
                                    </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mt-4 justify-content-center">
        <div class="col-md-3">
            <a href="book-ride.php" style="text-decoration: none;">
                <div style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); border-radius: 16px; padding: 20px; color: white; cursor: pointer; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <i class="fas fa-plus-circle" style="font-size: 32px; margin-bottom: 12px;"></i>
                    <h6 style="margin: 0; font-weight: 700;">Book New Ride</h6>
                    <small style="opacity: 0.9;">Create new booking</small>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="my-bookings.php" style="text-decoration: none;">
                <div style="background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%); border-radius: 16px; padding: 20px; color: white; cursor: pointer; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <i class="fas fa-list" style="font-size: 32px; margin-bottom: 12px;"></i>
                    <h6 style="margin: 0; font-weight: 700;">My Bookings</h6>
                    <small style="opacity: 0.9;">View all bookings</small>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="history.php" style="text-decoration: none;">
                <div style="background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%); border-radius: 16px; padding: 20px; color: white; cursor: pointer; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <i class="fas fa-history" style="font-size: 32px; margin-bottom: 12px;"></i>
                    <h6 style="margin: 0; font-weight: 700;">Ride History</h6>
                    <small style="opacity: 0.9;">Past rides</small>
                </div>
            </a>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Add smooth animations on page load
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.stat-card, .table-container');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});

// View booking details
document.querySelectorAll('.view-details-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const bookingId = this.getAttribute('data-booking-id');

        // Show loading
        Swal.fire({
            title: 'Loading booking details...',
            text: 'Please wait',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        // Fetch booking details via AJAX
        fetch('controller/get_booking_details.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'booking_id=' + bookingId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const booking = data.booking;
                const statusInfo = {
                    'pending': {color: '#FFC107', bg: 'rgba(255, 193, 7, 0.1)', icon: 'clock', text: 'Pending'},
                    'accepted': {color: '#2196F3', bg: 'rgba(33, 150, 243, 0.1)', icon: 'check', text: 'Accepted'},
                    'ongoing': {color: '#9C27B0', bg: 'rgba(156, 39, 176, 0.1)', icon: 'route', text: 'Ongoing'},
                    'completed': {color: '#4CAF50', bg: 'rgba(76, 175, 80, 0.1)', icon: 'check-circle', text: 'Completed'},
                    'cancelled': {color: '#F44336', bg: 'rgba(244, 67, 54, 0.1)', icon: 'times-circle', text: 'Cancelled'}
                };
                const status = statusInfo[booking.status] || statusInfo['pending'];

                const passengerInfo = {
                    'regular': {icon: 'user', color: '#2196F3', label: 'Regular'},
                    'student': {icon: 'graduation-cap', color: '#FF9800', label: 'Student'},
                    'pwd': {icon: 'wheelchair', color: '#9C27B0', label: 'PWD'},
                    'senior': {icon: 'user-clock', color: '#4CAF50', label: 'Senior'}
                };
                const passenger = passengerInfo[booking.passenger_type] || passengerInfo['regular'];

                let html = `
                    <div class="booking-details-modal">
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4 class="mb-0" style="color: #1a2332;">Booking #${booking.booking_id}</h4>
                                    <span style="background: ${status.bg}; color: ${status.color}; padding: 6px 14px; border-radius: 50px; font-weight: 600; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fas fa-${status.icon}"></i>
                                        ${status.text}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div style="background: #f8f9fa; padding: 16px; border-radius: 12px;">
                                    <h6 style="color: #1a2332; margin-bottom: 12px; font-weight: 700;">
                                        <i class="fas fa-user me-2" style="color: #4CAF50;"></i>Passenger Information
                                    </h6>
                                    <p style="margin: 0 0 8px 0; color: #666;"><strong>Name:</strong> ${booking.commuter_name || 'N/A'}</p>
                                    <p style="margin: 0 0 8px 0; color: #666;"><strong>Type:</strong>
                                        <span style="background: rgba(${passenger.color == '#2196F3' ? '33, 150, 243' : passenger.color == '#FF9800' ? '255, 152, 0' : passenger.color == '#9C27B0' ? '156, 39, 176' : '76, 175, 80'}, 0.1); color: ${passenger.color}; padding: 4px 12px; border-radius: 50px; font-weight: 600; font-size: 0.7rem; display: inline-flex; align-items: center; gap: 6px;">
                                            <i class="fas fa-${passenger.icon}"></i>
                                            ${passenger.label}
                                        </span>
                                    </p>
                                    <p style="margin: 0; color: #666;"><strong>Payment:</strong> ${booking.payment_method ? booking.payment_method.charAt(0).toUpperCase() + booking.payment_method.slice(1) : 'N/A'}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div style="background: #f8f9fa; padding: 16px; border-radius: 12px;">
                                    <h6 style="color: #1a2332; margin-bottom: 12px; font-weight: 700;">
                                        <i class="fas fa-motorcycle me-2" style="color: #2196F3;"></i>Driver Information
                                    </h6>
                                    <p style="margin: 0 0 8px 0; color: #666;"><strong>Name:</strong> ${booking.driver_name || 'Not assigned'}</p>
                                    <p style="margin: 0 0 8px 0; color: #666;"><strong>Vehicle:</strong> ${booking.vehicle_type || 'N/A'}</p>
                                    <p style="margin: 0; color: #666;"><strong>Plate:</strong> ${booking.plate_number || 'N/A'}</p>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12">
                                <div style="background: #f8f9fa; padding: 16px; border-radius: 12px;">
                                    <h6 style="color: #1a2332; margin-bottom: 12px; font-weight: 700;">
                                        <i class="fas fa-route me-2" style="color: #FFC107;"></i>Route Information
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div style="display: flex; align-items: start; gap: 8px;">
                                                <i class="fas fa-map-marker-alt" style="color: #4CAF50; margin-top: 4px;"></i>
                                                <div>
                                                    <small style="color: #666; display: block; font-size: 0.75rem;">Pickup Location</small>
                                                    <strong style="color: #1a2332;">${booking.pickup_location}</strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div style="display: flex; align-items: start; gap: 8px;">
                                                <i class="fas fa-flag-checkered" style="color: #F44336; margin-top: 4px;"></i>
                                                <div>
                                                    <small style="color: #666; display: block; font-size: 0.75rem;">Drop-off Location</small>
                                                    <strong style="color: #1a2332;">${booking.dropoff_location}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12">
                                <div style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); padding: 20px; border-radius: 12px; color: white;">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <h5 style="margin: 0 0 8px 0; font-weight: 700;">Fare Amount</h5>
                                            <p style="margin: 0; opacity: 0.9;">Total cost for this ride</p>
                                        </div>
                                        <div class="col-md-6 text-md-end">
                                            <h2 style="margin: 0; font-weight: 700; font-size: 2rem;">₱${booking.fare ? parseFloat(booking.fare).toFixed(2) : '0.00'}</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div style="background: #f8f9fa; padding: 16px; border-radius: 12px;">
                                    <h6 style="color: #1a2332; margin-bottom: 12px; font-weight: 700;">
                                        <i class="fas fa-calendar-alt me-2" style="color: #9C27B0;"></i>Booking Timeline
                                    </h6>
                                    <div class="timeline">
                                        <div class="timeline-item">
                                            <div class="timeline-marker" style="background: #4CAF50;"></div>
                                            <div class="timeline-content">
                                                <strong>Booking Created</strong><br>
                                                <small style="color: #666;">${new Date(booking.created_at).toLocaleString()}</small>
                                            </div>
                                        </div>`;

                if (booking.accepted_at) {
                    html += `
                                        <div class="timeline-item">
                                            <div class="timeline-marker" style="background: #2196F3;"></div>
                                            <div class="timeline-content">
                                                <strong>Booking Accepted</strong><br>
                                                <small style="color: #666;">${new Date(booking.accepted_at).toLocaleString()}</small>
                                            </div>
                                        </div>`;
                }

                if (booking.started_at) {
                    html += `
                                        <div class="timeline-item">
                                            <div class="timeline-marker" style="background: #9C27B0;"></div>
                                            <div class="timeline-content">
                                                <strong>Ride Started</strong><br>
                                                <small style="color: #666;">${new Date(booking.started_at).toLocaleString()}</small>
                                            </div>
                                        </div>`;
                }

                if (booking.completed_at) {
                    html += `
                                        <div class="timeline-item">
                                            <div class="timeline-marker" style="background: #4CAF50;"></div>
                                            <div class="timeline-content">
                                                <strong>Ride Completed</strong><br>
                                                <small style="color: #666;">${new Date(booking.completed_at).toLocaleString()}</small>
                                            </div>
                                        </div>`;
                }

                html += `
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <style>
                    .booking-details-modal .timeline {
                        position: relative;
                        padding-left: 30px;
                    }
                    .booking-details-modal .timeline::before {
                        content: '';
                        position: absolute;
                        left: 15px;
                        top: 0;
                        bottom: 0;
                        width: 2px;
                        background: #e0e0e0;
                    }
                    .booking-details-modal .timeline-item {
                        position: relative;
                        margin-bottom: 20px;
                    }
                    .booking-details-modal .timeline-item:last-child {
                        margin-bottom: 0;
                    }
                    .booking-details-modal .timeline-marker {
                        position: absolute;
                        left: -22px;
                        top: 0;
                        width: 14px;
                        height: 14px;
                        border-radius: 50%;
                        border: 3px solid white;
                        box-shadow: 0 0 0 2px #e0e0e0;
                    }
                    .booking-details-modal .timeline-content {
                        background: white;
                        padding: 12px;
                        border-radius: 8px;
                        border: 1px solid #e0e0e0;
                    }
                    </style>`;

                Swal.fire({
                    title: 'Booking Details',
                    html: html,
                    width: '800px',
                    showConfirmButton: true,
                    confirmButtonColor: '#4CAF50',
                    confirmButtonText: 'Close'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'Failed to load booking details.'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred while loading booking details.'
            });
        });
    });
});
</script>
</body>
</html
<?php
include 'include/header.php';
include '../admin/controller/function.php';

$BookingClass = new BookingClass($conn);

// Fetch pending bookings (unassigned to any driver)
$allPending = $BookingClass->getBookingsByStatus('pending');
$pendingRequests = array_filter($allPending, function($req) {
    return $req['driver_id'] == null;
});

$pendingBookings = count($pendingRequests);

// Static data for driver dashboard (can be updated with real data later)
$totalRides = 0;
$completedToday = 0;
$totalEarnings = 0;
$todayEarnings = 0;
$averageRating = 0;

// Recent completed rides (static data for now)
$recentRides = [

];
?>

<main class="container-fluid">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; border-radius: 16px; color: white; box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h2 class="mb-2" style="font-weight: 700; font-size: 2rem;">
                            <i class="fas fa-motorcycle me-2"></i>Driver Dashboard
                        </h2>
                        <p class="mb-0" style="opacity: 0.95; font-size: 1rem;">
                            Welcome back, <strong><?php echo htmlspecialchars($userName); ?></strong>! Ready for your next ride?
                        </p>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <button class="btn btn-light btn-lg" style="border-radius: 50px; padding: 12px 30px; font-weight: 600;">
                            <i class="fas fa-toggle-on me-2"></i>Go Online
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- driv stat Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="stat-icon">
                    <i class="fas fa-road"></i>
                </div>
                <div class="stat-info">
                    <h6>Total Rides</h6>
                    <h3><?php echo $totalRides; ?></h3>
                    <small style="opacity: 0.9;">All time rides</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h6>Today's Rides</h6>
                    <h3><?php echo $completedToday; ?></h3>
                    <small style="opacity: 0.9;">Completed today</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card" style="background: linear-gradient(135deg, #FFC107 0%, #FF9800 100%);">
                <div class="stat-icon">
                    <i class="fas fa-peso-sign"></i>
                </div>
                <div class="stat-info">
                    <h6>Total Earnings</h6>
                    <h3>₱<?php echo number_format($totalEarnings, 2); ?></h3>
                    <small style="opacity: 0.9;">All time earnings</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="stat-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="stat-info">
                    <h6>Today's Earnings</h6>
                    <h3>₱<?php echo number_format($todayEarnings, 2); ?></h3>
                    <small style="opacity: 0.9;">Earned today</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Q Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); text-align: center;">
                <div style="width: 80px; height: 80px; background: rgba(255, 193, 7, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <i class="fas fa-clock" style="font-size: 36px; color: #FFC107;"></i>
                </div>
                <h3 style="margin: 0 0 8px 0; font-weight: 700; color: #1a2332;"><?php echo $pendingBookings; ?></h3>
                <p style="margin: 0; color: #666; font-weight: 500;">Pending Requests</p>
            </div>
        </div>
        
        <div class="col-md-4">
            <div style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); text-align: center; margin-bottom: 25px;">
                <div style="width: 80px; height: 80px; background: rgba(255, 152, 0, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <i class="fas fa-star" style="font-size: 36px; color: #FF9800;"></i>
                </div>
                <h3 style="margin: 0 0 8px 0; font-weight: 700; color: #1a2332;"><?php echo $averageRating; ?></h3>
                <p style="margin: 0; color: #666; font-weight: 500;">Average Rating</p>
            </div>
        </div>

    <!-- Pending Ride Requests -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="table-container">
                <div class="table-header">
                    <div>
                        <h3 class="table-title">
                            <i class="fas fa-bell me-2" style="color: #FFC107;"></i>Pending Ride Requests
                        </h3>
                        <p class="table-stats" style="margin: 0;">New booking requests waiting for your response</p>
                    </div>
                </div>
                
                <div class="row g-3 p-3">
                    <?php if (empty($pendingRequests)): ?>
                        <div class="col-12">
                            <div style="text-align: center; padding: 3rem 1rem; color: #999;">
                                <i class="fas fa-bell-slash" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                                <h5>No Pending Requests</h5>
                                <p>All ride requests have been assigned to drivers.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($pendingRequests as $request):
                            if (!is_array($request) || empty($request)) continue;
                            $passengerInfo = [
                                'regular' => ['icon' => 'user', 'color' => '#2196F3', 'label' => 'Regular'],
                                'student' => ['icon' => 'graduation-cap', 'color' => '#FF9800', 'label' => 'Student'],
                                'pwd' => ['icon' => 'wheelchair', 'color' => '#9C27B0', 'label' => 'PWD'],
                                'senior' => ['icon' => 'user-clock', 'color' => '#4CAF50', 'label' => 'Senior']
                            ];
                            $passengerType = isset($request['passenger_type']) && isset($passengerInfo[$request['passenger_type']]) ? $request['passenger_type'] : 'regular';
                            $passenger = $passengerInfo[$passengerType];
                        ?>
                        <div class="col-lg-4 col-md-6">
                            <div style="background: white; border: 2px solid #e0e0e0; border-radius: 16px; padding: 20px; transition: all 0.3s;" onmouseover="this.style.borderColor='#667eea'; this.style.boxShadow='0 4px 12px rgba(102,126,234,0.2)'" onmouseout="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none'">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                                    <div style="flex: 1;">
                                        <h5 style="margin: 0 0 4px 0; font-weight: 700; color: #1a2332;">
                                            <i class="fas fa-user-circle me-2" style="color: #667eea;"></i>
                                            <?php echo isset($request['commuter_name']) ? htmlspecialchars($request['commuter_name']) : 'Unknown'; ?>
                                        </h5>
                                        <small style="color: #999;">
                                            <i class="far fa-clock me-1"></i><?php echo isset($request['created_at']) ? date('M d, H:i', strtotime($request['created_at'])) : 'N/A'; ?>
                                        </small>
                                    </div>
                                    <span style="background: rgba(<?php echo $passenger['color'] == '#2196F3' ? '33, 150, 243' : ($passenger['color'] == '#FF9800' ? '255, 152, 0' : ($passenger['color'] == '#9C27B0' ? '156, 39, 176' : '76, 175, 80')); ?>, 0.1); color: <?php echo $passenger['color']; ?>; padding: 4px 12px; border-radius: 50px; font-size: 0.7rem; font-weight: 600;">
                                        <i class="fas fa-<?php echo $passenger['icon']; ?> me-1"></i>
                                        <?php echo $passenger['label']; ?>
                                    </span>
                                </div>

                                <div style="background: #f8f9fa; padding: 12px; border-radius: 8px; margin-bottom: 12px;">
                                    <div style="display: flex; align-items: start; gap: 8px; margin-bottom: 8px;">
                                        <i class="fas fa-map-marker-alt" style="color: #4CAF50; margin-top: 4px;"></i>
                                        <div>
                                            <small style="color: #666; display: block; font-size: 0.75rem;">Pickup</small>
                                            <strong style="color: #1a2332; font-size: 0.9rem;"><?php echo isset($request['pickup_location']) ? htmlspecialchars($request['pickup_location']) : 'N/A'; ?></strong>
                                        </div>
                                    </div>
                                    <div style="display: flex; align-items: start; gap: 8px;">
                                        <i class="fas fa-flag-checkered" style="color: #F44336; margin-top: 4px;"></i>
                                        <div>
                                            <small style="color: #666; display: block; font-size: 0.75rem;">Dropoff</small>
                                            <strong style="color: #1a2332; font-size: 0.9rem;"><?php echo isset($request['dropoff_location']) ? htmlspecialchars($request['dropoff_location']) : 'N/A'; ?></strong>
                                        </div>
                                    </div>
                                </div>

                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                                    <div>
                                        <small style="color: #666; display: block;">Booking ID</small>
                                        <strong style="color: #1a2332;">#<?php echo isset($request['booking_id']) ? htmlspecialchars($request['booking_id']) : 'N/A'; ?></strong>
                                    </div>
                                    <div style="text-align: right;">
                                        <small style="color: #666; display: block;">Fare</small>
                                        <h4 style="margin: 0; color: #4CAF50; font-weight: 700;">₱<?php echo isset($request['fare']) ? number_format($request['fare'], 2) : '0.00'; ?></h4>
                                    </div>
                                </div>

                                <div style="display: flex; gap: 8px;">
                                    <button class="btn btn-add flex-fill accept-btn" style="border-radius: 8px; padding: 10px;" data-booking-id="<?php echo isset($request['booking_id']) ? htmlspecialchars($request['booking_id']) : ''; ?>">
                                        <i class="fas fa-check me-1"></i>Accept
                                    </button>
                                    <button class="btn reject-btn" style="background: #f44336; color: white; border: none; border-radius: 8px; padding: 10px 16px; font-weight: 600;" data-booking-id="<?php echo isset($request['booking_id']) ? htmlspecialchars($request['booking_id']) : ''; ?>">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Completed Rides -->
    <div class="row">
        <div class="col-12">
            <div class="table-container">
                <div class="table-header">
                    <div>
                        <h3 class="table-title">
                            <i class="fas fa-history me-2" style="color: #4CAF50;"></i>Recent Completed Rides
                        </h3>
                        <p class="table-stats" style="margin: 0;">Your latest completed trips</p>
                    </div>
                    <a href="ride-history.php" class="btn btn-view">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>PASSENGER</th>
                                <th>ROUTE</th>
                                <th>FARE</th>
                                <th>RATING</th>
                                <th>TIME</th>
                                <th style="text-align: center;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentRides as $ride): ?>
                            <tr>
                                <td style="font-weight: 700; color: #667eea;">#<?php echo $ride['booking_id']; ?></td>
                                <td>
                                    <strong style="color: #1a2332;"><?php echo $ride['commuter_name']; ?></strong>
                                </td>
                                <td style="color: #666;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span><?php echo $ride['pickup']; ?></span>
                                        <i class="fas fa-arrow-right" style="color: #999; font-size: 0.7rem;"></i>
                                        <span><?php echo $ride['dropoff']; ?></span>
                                    </div>
                                </td>
                                <td style="font-weight: 700; color: #4CAF50;">₱<?php echo number_format($ride['fare'], 2); ?></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 4px;">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star" style="color: <?php echo $i <= $ride['rating'] ? '#FFC107' : '#e0e0e0'; ?>; font-size: 0.85rem;"></i>
                                        <?php endfor; ?>
                                        <span style="margin-left: 4px; color: #666; font-weight: 600;"><?php echo $ride['rating']; ?>.0</span>
                                    </div>
                                </td>
                                <td style="color: #666;">
                                    <i class="far fa-clock me-1"></i><?php echo $ride['time']; ?>
                                </td>
                                <td style="text-align: center;">
                                    <button class="action-btn" title="View Details" style="border-color: #667eea;">
                                        <i class="fas fa-eye" style="color: #667eea;"></i>
                                    </button>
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
    <div class="row g-4 mb-4 justify-content-center">
        <div class="col-md-3">
            <div style="background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%); border-radius: 16px; padding: 20px; color: white; cursor: pointer; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="fas fa-history" style="font-size: 32px; margin-bottom: 12px;"></i>
                <h6 style="margin: 0; font-weight: 700;">Ride History</h6>
                <small style="opacity: 0.9;">View all trips</small>
            </div>
        </div>

        <div class="col-md-3">
            <div style="background: linear-gradient(135deg, #9C27B0 0%, #7B1FA2 100%); border-radius: 16px; padding: 20px; color: white; cursor: pointer; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="fas fa-cog" style="font-size: 32px; margin-bottom: 12px;"></i>
                <h6 style="margin: 0; font-weight: 700;">Settings</h6>
                <small style="opacity: 0.9;">Manage account</small>
            </div>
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

// Accept ride request
document.querySelectorAll('.accept-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const bookingId = this.getAttribute('data-booking-id');
        Swal.fire({
            title: 'Accept Ride Request?',
            text: 'Are you sure you want to accept this booking?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4CAF50',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, accept it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Accepting booking...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Send AJAX request to accept booking
                fetch('../admin/model/bookings/update_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'booking_id=' + bookingId + '&status=accepted&driver_id=' + <?php echo $userId; ?>
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Booking Accepted!',
                            text: 'The passenger has been notified.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Failed to accept booking.'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred while accepting the booking.'
                    });
                });
            }
        });
    });
});

// Reject ride request
document.querySelectorAll('.reject-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const bookingId = this.getAttribute('data-booking-id');
        Swal.fire({
            title: 'Reject Ride Request?',
            text: 'Are you sure you want to reject this booking?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f44336',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, reject it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Rejecting booking...',
                    text: 'Please wait',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Send AJAX request to reject booking
                fetch('../admin/model/bookings/update_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'booking_id=' + bookingId + '&status=rejected'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Booking Rejected!',
                            text: 'The booking has been rejected.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'Failed to reject booking.'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred while rejecting the booking.'
                    });
                });
            }
        });
    });
});
</script>
</body>
</html>
<?php
include 'include/header.php';
include '../admin/controller/function.php';

$BookingClass = new BookingClass($conn);

// Get driver's accepted bookings
$acceptedBookings = $BookingClass->getBookingsByDriver($userId);

// Filter by status if requested
$statusFilter = $_GET['status'] ?? 'all';
$filteredBookings = [];

if ($statusFilter === 'all') {
    $filteredBookings = $acceptedBookings;
} else {
    foreach ($acceptedBookings as $booking) {
        if ($booking['status'] === $statusFilter) {
            $filteredBookings[] = $booking;
        }
    }
}

// Status counts
$statusCounts = [
    'accepted' => 0,
    'ongoing' => 0,
    'completed' => 0,
    'cancelled' => 0
];

foreach ($acceptedBookings as $booking) {
    if (isset($statusCounts[$booking['status']])) {
        $statusCounts[$booking['status']]++;
    }
}
?>

<main class="container-fluid">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; border-radius: 16px; color: white; box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h2 class="mb-2" style="font-weight: 700; font-size: 2rem;">
                            <i class="fas fa-list-check me-2"></i>My Bookings
                        </h2>
                        <p class="mb-0" style="opacity: 0.95; font-size: 1rem;">
                            Manage your accepted ride requests and track their progress.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Filter Tabs -->
    <div class="row mb-4">
        <div class="col-12">
            <div style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.05);">
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <button class="filter-tab <?php echo $statusFilter === 'all' ? 'active' : ''; ?>" data-filter="all">
                        <i class="fas fa-th-large me-2"></i>All Bookings
                        <span class="badge ms-2"><?php echo count($acceptedBookings); ?></span>
                    </button>
                    <button class="filter-tab <?php echo $statusFilter === 'accepted' ? 'active' : ''; ?>" data-filter="accepted">
                        <i class="fas fa-clock me-2"></i>Accepted
                        <span class="badge ms-2"><?php echo $statusCounts['accepted']; ?></span>
                    </button>
                    <button class="filter-tab <?php echo $statusFilter === 'ongoing' ? 'active' : ''; ?>" data-filter="ongoing">
                        <i class="fas fa-route me-2"></i>Ongoing
                        <span class="badge ms-2"><?php echo $statusCounts['ongoing']; ?></span>
                    </button>
                    <button class="filter-tab <?php echo $statusFilter === 'completed' ? 'active' : ''; ?>" data-filter="completed">
                        <i class="fas fa-check-circle me-2"></i>Completed
                        <span class="badge ms-2"><?php echo $statusCounts['completed']; ?></span>
                    </button>
                    <button class="filter-tab <?php echo $statusFilter === 'cancelled' ? 'active' : ''; ?>" data-filter="cancelled">
                        <i class="fas fa-times-circle me-2"></i>Cancelled
                        <span class="badge ms-2"><?php echo $statusCounts['cancelled']; ?></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bookings List -->
    <div class="row">
        <div class="col-12">
            <div class="table-container">
                <div class="table-header">
                    <div>
                        <h3 class="table-title">
                            <i class="fas fa-taxi me-2" style="color: #667eea;"></i>
                            <?php
                            $statusTitles = [
                                'all' => 'All My Bookings',
                                'accepted' => 'Accepted Bookings',
                                'ongoing' => 'Ongoing Rides',
                                'completed' => 'Completed Rides',
                                'cancelled' => 'Cancelled Bookings'
                            ];
                            echo $statusTitles[$statusFilter] ?? 'My Bookings';
                            ?>
                        </h3>
                        <p class="table-stats" style="margin: 0;">
                            <?php echo count($filteredBookings); ?> booking<?php echo count($filteredBookings) !== 1 ? 's' : ''; ?> found
                        </p>
                    </div>
                </div>

                <?php if (empty($filteredBookings)): ?>
                    <div style="text-align: center; padding: 3rem 1rem; color: #999;">
                        <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                        <h5>No Bookings Found</h5>
                        <p>You don't have any <?php echo $statusFilter !== 'all' ? strtolower($statusTitles[$statusFilter]) : 'bookings'; ?> yet.</p>
                    </div>
                <?php else: ?>
                    <div class="row g-3 p-3">
                        <?php foreach ($filteredBookings as $booking):
                            $statusInfo = [
                                'accepted' => ['bg' => '#FFF3CD', 'color' => '#856404', 'icon' => 'clock'],
                                'ongoing' => ['bg' => '#D1ECF1', 'color' => '#0C5460', 'icon' => 'route'],
                                'completed' => ['bg' => '#D4EDDA', 'color' => '#155724', 'icon' => 'check-circle'],
                                'cancelled' => ['bg' => '#F8D7DA', 'color' => '#721C24', 'icon' => 'times-circle']
                            ];
                            $status = $statusInfo[$booking['status']] ?? $statusInfo['accepted'];
                        ?>
                        <div class="col-lg-6 col-xl-4">
                            <div style="background: white; border-radius: 16px; padding: 20px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.05)'">
                                <!-- Header -->
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                                    <div>
                                        <h5 style="margin: 0 0 4px 0; font-weight: 700; color: #1a2332;">
                                            <i class="fas fa-user-circle me-2" style="color: #667eea;"></i>
                                            <?php echo htmlspecialchars($booking['commuter_name']); ?>
                                        </h5>
                                        <small style="color: #999;">
                                            <i class="far fa-clock me-1"></i><?php echo date('M d, H:i', strtotime($booking['created_at'])); ?>
                                        </small>
                                    </div>
                                    <span style="background: <?php echo $status['bg']; ?>; color: <?php echo $status['color']; ?>; padding: 6px 14px; border-radius: 50px; font-weight: 600; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fas fa-<?php echo $status['icon']; ?>"></i>
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </div>

                                <!-- Route -->
                                <div style="background: #f8f9fa; padding: 12px; border-radius: 8px; margin-bottom: 12px;">
                                    <div style="display: flex; align-items: start; gap: 8px; margin-bottom: 8px;">
                                        <i class="fas fa-map-marker-alt" style="color: #4CAF50; margin-top: 4px;"></i>
                                        <div>
                                            <small style="color: #666; display: block; font-size: 0.75rem;">Pickup</small>
                                            <strong style="color: #1a2332; font-size: 0.9rem;"><?php echo htmlspecialchars($booking['pickup_location']); ?></strong>
                                        </div>
                                    </div>
                                    <div style="display: flex; align-items: start; gap: 8px;">
                                        <i class="fas fa-flag-checkered" style="color: #F44336; margin-top: 4px;"></i>
                                        <div>
                                            <small style="color: #666; display: block; font-size: 0.75rem;">Dropoff</small>
                                            <strong style="color: #1a2332; font-size: 0.9rem;"><?php echo htmlspecialchars($booking['dropoff_location']); ?></strong>
                                        </div>
                                    </div>
                                </div>

                                <!-- Details -->
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                                    <div>
                                        <small style="color: #666; display: block;">Booking ID</small>
                                        <strong style="color: #1a2332;">#<?php echo $booking['booking_id']; ?></strong>
                                    </div>
                                    <div style="text-align: right;">
                                        <small style="color: #666; display: block;">Fare</small>
                                        <h4 style="margin: 0; color: #4CAF50; font-weight: 700;">₱<?php echo number_format($booking['fare'], 2); ?></h4>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div style="display: flex; gap: 8px;">
                                    <?php if ($booking['status'] === 'accepted'): ?>
                                        <button class="btn btn-add flex-fill start-ride-btn" style="border-radius: 8px; padding: 10px;" data-booking-id="<?php echo $booking['booking_id']; ?>">
                                            <i class="fas fa-play me-1"></i>Start Ride
                                        </button>
                                        <button class="btn cancel-booking-btn" style="background: #f44336; color: white; border: none; border-radius: 8px; padding: 10px 16px; font-weight: 600;" data-booking-id="<?php echo $booking['booking_id']; ?>">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    <?php elseif ($booking['status'] === 'ongoing'): ?>
                                        <button class="btn btn-success flex-fill complete-ride-btn" style="border-radius: 8px; padding: 10px;" data-booking-id="<?php echo $booking['booking_id']; ?>">
                                            <i class="fas fa-check me-1"></i>Complete Ride
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-outline-primary flex-fill view-details-btn" style="border-radius: 8px; padding: 10px;" data-booking-id="<?php echo $booking['booking_id']; ?>">
                                            <i class="fas fa-eye me-1"></i>View Details
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<style>
.filter-tab {
    padding: 12px 24px;
    border: 2px solid #e0e0e0;
    background: white;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.3s;
    font-weight: 600;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-tab:hover {
    border-color: #667eea;
    background: rgba(102, 126, 234, 0.05);
}

.filter-tab.active {
    border-color: #667eea;
    background: #667eea;
    color: white;
}

.filter-tab .badge {
    background: rgba(255, 255, 255, 0.2);
    color: inherit;
    font-size: 0.75rem;
    padding: 2px 8px;
    border-radius: 50px;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Filter tabs functionality
document.querySelectorAll('.filter-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        const filter = this.getAttribute('data-filter');
        window.location.href = `my-bookings.php?status=${filter}`;
    });
});

// Start ride functionality
document.querySelectorAll('.start-ride-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const bookingId = this.getAttribute('data-booking-id');
        Swal.fire({
            title: 'Start Ride?',
            text: 'Confirm that you have picked up the passenger and are starting the ride.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4CAF50',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, start ride!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                updateBookingStatus(bookingId, 'ongoing', 'Starting ride...');
            }
        });
    });
});

// Complete ride functionality
document.querySelectorAll('.complete-ride-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const bookingId = this.getAttribute('data-booking-id');
        Swal.fire({
            title: 'Complete Ride?',
            text: 'Confirm that the ride has been completed successfully.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4CAF50',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, complete ride!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                updateBookingStatus(bookingId, 'completed', 'Completing ride...');
            }
        });
    });
});

// Cancel booking functionality
document.querySelectorAll('.cancel-booking-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const bookingId = this.getAttribute('data-booking-id');
        Swal.fire({
            title: 'Cancel Booking?',
            text: 'Are you sure you want to cancel this booking?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f44336',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, cancel it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                updateBookingStatus(bookingId, 'cancelled', 'Cancelling booking...');
            }
        });
    });
});

// View details functionality
document.querySelectorAll('.view-details-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const bookingId = this.getAttribute('data-booking-id');
        // For now, just show an alert. You can implement a modal or redirect to details page
        Swal.fire({
            title: 'Booking Details',
            text: `Details for booking #${bookingId}`,
            icon: 'info',
            confirmButtonText: 'OK'
        });
    });
});

// Helper function to update booking status
function updateBookingStatus(bookingId, status, loadingText) {
    Swal.fire({
        title: loadingText,
        text: 'Please wait',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    fetch('../admin/model/bookings/update_status.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `booking_id=${bookingId}&status=${status}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: `Booking status updated to ${status}.`,
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message || 'Failed to update booking status.'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'An error occurred while updating the booking.'
        });
    });
}
</script>

</body>
</html>

<?php 
include 'include/header.php'; 

// Initialize classes
$UserClass = new UserClass($conn);
$BookingClass = new BookingClass($conn);

// Get statistics
$totalUsers = count($UserClass->getAllUsers());
$totalDrivers = count($UserClass->getUsersByType('driver'));
$totalCommuters = count($UserClass->getUsersByType('commuter'));
$totalBookings = $BookingClass->getTotalBookings();
$pendingBookings = $BookingClass->getBookingsByStatusCount('pending');
$completedBookings = $BookingClass->getBookingsByStatusCount('completed');
$ongoingBookings = $BookingClass->getBookingsByStatusCount('ongoing');
$cancelledBookings = $BookingClass->getBookingsByStatusCount('cancelled');

// Get recent bookings
$recentBookings = array_slice($BookingClass->getAllBookings(), 0, 8);
?>

<main class="container-fluid">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); padding: 30px; border-radius: 16px; color: white; box-shadow: 0 4px 20px rgba(76, 175, 80, 0.3);">
                <h2 class="mb-2" style="font-weight: 700; font-size: 2rem;">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard Overview
                </h2>
                <p class="mb-0" style="opacity: 0.95; font-size: 1rem;">
                    Welcome back, <strong><?php echo htmlspecialchars($userName); ?></strong>! Here's what's happening today.
                </p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid mb-4">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h6>Total Users</h6>
                <h3><?php echo $totalUsers; ?></h3>
                <small style="opacity: 0.8;">Registered users</small>
            </div>
        </div>
        
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="stat-icon">
                <i class="fas fa-car"></i>
            </div>
            <div class="stat-info">
                <h6>Drivers</h6>
                <h3><?php echo $totalDrivers; ?></h3>
                <small style="opacity: 0.8;">Active drivers</small>
            </div>
        </div>
        
        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="stat-icon">
                <i class="fas fa-user"></i>
            </div>
            <div class="stat-info">
                <h6>Commuters</h6>
                <h3><?php echo $totalCommuters; ?></h3>
                <small style="opacity: 0.8;">Regular passengers</small>
            </div>
        </div>
        
        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h6>Total Bookings</h6>
                <h3><?php echo $totalBookings; ?></h3>
                <small style="opacity: 0.8;">All time</small>
            </div>
        </div>
    </div>

    <!-- Booking Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.05)'">
                <div style="width: 60px; height: 60px; background: rgba(255, 193, 7, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <i class="fas fa-clock" style="font-size: 28px; color: #FFC107;"></i>
                </div>
                <h3 style="margin: 0 0 8px 0; font-weight: 700; color: #1a2332;"><?php echo $pendingBookings; ?></h3>
                <p style="margin: 0; color: #666; font-size: 0.9rem; font-weight: 500;">Pending Bookings</p>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.05)'">
                <div style="width: 60px; height: 60px; background: rgba(33, 150, 243, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <i class="fas fa-route" style="font-size: 28px; color: #2196F3;"></i>
                </div>
                <h3 style="margin: 0 0 8px 0; font-weight: 700; color: #1a2332;"><?php echo $ongoingBookings; ?></h3>
                <p style="margin: 0; color: #666; font-size: 0.9rem; font-weight: 500;">Ongoing Rides</p>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.05)'">
                <div style="width: 60px; height: 60px; background: rgba(76, 175, 80, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <i class="fas fa-check-circle" style="font-size: 28px; color: #4CAF50;"></i>
                </div>
                <h3 style="margin: 0 0 8px 0; font-weight: 700; color: #1a2332;"><?php echo $completedBookings; ?></h3>
                <p style="margin: 0; color: #666; font-size: 0.9rem; font-weight: 500;">Completed Bookings</p>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,0.05); text-align: center; transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.05)'">
                <div style="width: 60px; height: 60px; background: rgba(244, 67, 54, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <i class="fas fa-times-circle" style="font-size: 28px; color: #F44336;"></i>
                </div>
                <h3 style="margin: 0 0 8px 0; font-weight: 700; color: #1a2332;"><?php echo $cancelledBookings; ?></h3>
                <p style="margin: 0; color: #666; font-size: 0.9rem; font-weight: 500;">Cancelled Bookings</p>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="row">
        <div class="col-12">
            <div class="table-container">
                <div class="table-header">
                    <div>
                        <h3 class="table-title">
                            <i class="fas fa-list me-2" style="color: #4CAF50;"></i>Recent Bookings
                        </h3>
                        <p class="table-stats" style="margin: 0;">Latest booking activities</p>
                    </div>
                    <a href="bookings.php" class="btn btn-view">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                
                <?php if (count($recentBookings) > 0): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>COMMUTER</th>
                                <th>DRIVER</th>
                                <th>PICKUP LOCATION</th>
                                <th>DROPOFF LOCATION</th>
                                <th>FARE</th>
                                <th>STATUS</th>
                                <th>DATE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentBookings as $booking): 
                                $statusInfo = [
                                    'pending' => ['color' => '#FFC107', 'bg' => 'rgba(255, 193, 7, 0.1)', 'icon' => 'clock'],
                                    'accepted' => ['color' => '#2196F3', 'bg' => 'rgba(33, 150, 243, 0.1)', 'icon' => 'check'],
                                    'ongoing' => ['color' => '#9C27B0', 'bg' => 'rgba(156, 39, 176, 0.1)', 'icon' => 'route'],
                                    'completed' => ['color' => '#4CAF50', 'bg' => 'rgba(76, 175, 80, 0.1)', 'icon' => 'check-circle'],
                                    'cancelled' => ['color' => '#F44336', 'bg' => 'rgba(244, 67, 54, 0.1)', 'icon' => 'times-circle'],
                                    'rejected' => ['color' => '#9E9E9E', 'bg' => 'rgba(158, 158, 158, 0.1)', 'icon' => 'ban']
                                ];
                                $status = $statusInfo[$booking['status']] ?? $statusInfo['pending'];
                            ?>
                            <tr>
                                <td style="font-weight: 700; color: #4CAF50;">#<?php echo $booking['booking_id']; ?></td>
                                <td>
                                    <strong style="color: #1a2332;"><?php echo htmlspecialchars($booking['commuter_name']); ?></strong>
                                </td>
                                <td style="color: #666;">
                                    <?php echo $booking['driver_name'] ? htmlspecialchars($booking['driver_name']) : '<em style="color: #999;">Not assigned</em>'; ?>
                                </td>
                                <td style="color: #666;">
                                    <i class="fas fa-map-marker-alt" style="color: #4CAF50; margin-right: 6px;"></i>
                                    <?php echo htmlspecialchars($booking['pickup_location']); ?>
                                </td>
                                <td style="color: #666;">
                                    <i class="fas fa-flag-checkered" style="color: #F44336; margin-right: 6px;"></i>
                                    <?php echo htmlspecialchars($booking['dropoff_location']); ?>
                                </td>
                                <td style="font-weight: 700; color: #1a2332;">
                                    <?php echo $booking['fare'] ? '₱' . number_format($booking['fare'], 2) : '<em style="color: #999;">TBD</em>'; ?>
                                </td>
                                <td>
                                    <span style="background: <?php echo $status['bg']; ?>; color: <?php echo $status['color']; ?>; padding: 6px 14px; border-radius: 50px; font-weight: 600; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fas fa-<?php echo $status['icon']; ?>"></i>
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </td>
                                <td style="color: #666; white-space: nowrap;">
                                    <i class="far fa-calendar" style="margin-right: 6px; color: #999;"></i>
                                    <?php echo date('M d, Y', strtotime($booking['created_at'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="no-results" style="padding: 60px 20px;">
                    <i class="fas fa-inbox" style="font-size: 4rem; color: #e0e0e0; margin-bottom: 20px;"></i>
                    <h5 style="color: #666; margin-bottom: 8px;">No Bookings Yet</h5>
                    <p style="color: #999; margin: 0;">Bookings will appear here once users start making reservations.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="row g-4 mt-4">
        <div class="col-md-4">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 16px; padding: 24px; color: white; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3); transition: transform 0.3s; cursor: pointer;" onclick="window.location.href='users.php'" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-users" style="font-size: 24px;"></i>
                    </div>
                    <div>
                        <h5 style="margin: 0 0 4px 0; font-weight: 700;">Manage Users</h5>
                        <p style="margin: 0; opacity: 0.9; font-size: 0.85rem;">View and manage all users</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 16px; padding: 24px; color: white; box-shadow: 0 4px 12px rgba(240, 147, 251, 0.3); transition: transform 0.3s; cursor: pointer;" onclick="window.location.href='drivers.php'" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-car" style="font-size: 24px;"></i>
                    </div>
                    <div>
                        <h5 style="margin: 0 0 4px 0; font-weight: 700;">Manage Drivers</h5>
                        <p style="margin: 0; opacity: 0.9; font-size: 0.85rem;">View driver information</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 16px; padding: 24px; color: white; box-shadow: 0 4px 12px rgba(79, 172, 254, 0.3); transition: transform 0.3s; cursor: pointer;" onclick="window.location.href='bookings.php'" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-calendar-check" style="font-size: 24px;"></i>
                    </div>
                    <div>
                        <h5 style="margin: 0 0 4px 0; font-weight: 700;">View Bookings</h5>
                        <p style="margin: 0; opacity: 0.9; font-size: 0.85rem;">Manage all bookings</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
</script>
</body>
</html>
<?php 
include 'include/header.php'; 

// Get fare rates
$BookingClass = new BookingClass($conn);
$fareRates = $BookingClass->getAllFareRates();
?>
<main class="container-fluid">
    <!-- Stats Section -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h6>Total Bookings</h6>
                <h3 id="totalBookings">0</h3>
            </div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #FFC107 0%, #FF9800 100%);">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h6>Pending</h6>
                <h3 id="totalPending">0</h3>
            </div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #9C27B0 0%, #673AB7 100%);">
            <div class="stat-icon">
                <i class="fas fa-route"></i>
            </div>
            <div class="stat-info">
                <h6>Ongoing</h6>
                <h3 id="totalOngoing">0</h3>
            </div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h6>Completed</h6>
                <h3 id="totalCompleted">0</h3>
            </div>
        </div>
    </div>

    <!-- Fare Rates Info Card -->
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 16px; padding: 20px; margin-bottom: 20px; color: white;">
        <h5 style="margin: 0 0 12px 0; font-weight: 700;">
            <i class="fas fa-tags me-2"></i>Fare Rates
        </h5>
        <div class="row g-3">
            <?php foreach ($fareRates as $rate): ?>
            <div class="col-lg-3 col-md-6">
                <div style="background: rgba(255,255,255,0.15); border-radius: 12px; padding: 12px; backdrop-filter: blur(10px);">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-<?php 
                                echo $rate['passenger_type'] == 'student' ? 'graduation-cap' : 
                                    ($rate['passenger_type'] == 'pwd' ? 'wheelchair' : 
                                    ($rate['passenger_type'] == 'senior' ? 'user-clock' : 'user')); 
                            ?>"></i>
                        </div>
                        <div>
                            <p style="margin: 0; font-size: 0.75rem; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;"><?php echo ucfirst($rate['passenger_type']); ?></p>
                            <h4 style="margin: 0; font-weight: 700;">₱<?php echo number_format($rate['base_fare'], 2); ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Search and Actions -->
    <div class="search-bar">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 col-md-12">
                <div class="main-search">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Search by commuter, driver, or location..." id="searchInput">
                    <button class="search-clear" id="clearSearch">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="d-flex gap-2 justify-content-lg-end flex-wrap">
                    <button class="btn btn-sort" id="sortBtn">
                        <i class="fas fa-sort me-1"></i>Sort by Date
                    </button>
                    <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addBookingModal">
                        <i class="fas fa-plus me-1"></i>New Booking
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;">
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="filter-tab active" data-filter="all">
            <i class="fas fa-th-large"></i>All Bookings
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="filter-tab" data-filter="pending">
            <i class="fas fa-clock"></i>Pending
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="filter-tab" data-filter="ongoing">
            <i class="fas fa-route"></i>Ongoing
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="filter-tab" data-filter="completed">
            <i class="fas fa-check-circle"></i>Completed
        </button>
        <div style="width: 2px; background: #e0e0e0; margin: 0 5px;"></div>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="passenger-filter" data-type="regular">
            <i class="fas fa-user"></i>Regular
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="passenger-filter" data-type="student">
            <i class="fas fa-graduation-cap"></i>Student
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="passenger-filter" data-type="pwd">
            <i class="fas fa-wheelchair"></i>PWD
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="passenger-filter" data-type="senior">
            <i class="fas fa-user-clock"></i>Senior
        </button>
    </div>

    <!-- Bookings Table -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>COMMUTER</th>
                        <th>DRIVER</th>
                        <th>PICKUP</th>
                        <th>DROPOFF</th>
                        <th>PASSENGER TYPE</th>
                        <th>COMMUTERS</th>
                        <th>FARE</th>
                        <th>STATUS</th>
                        <th>DATE</th>
                        <th style="text-align: center;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="bookingsContainer">
                    <!-- Bookings will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div class="text-center py-4" id="loadingSpinner">
        <div class="spinner-border" style="color: #4CAF50;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</main>

<!-- Add Booking Modal -->
<div class="modal fade" id="addBookingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); color: #fff; border-radius: 16px 16px 0 0; border: none;">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Create New Booking</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="model/bookings/add_booking.php">
                <div class="modal-body" style="padding: 24px;">
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Commuter *</label>
                        <select class="form-control" name="commuter_id" required style="border-radius: 8px; padding: 10px 12px;">
                            <option value="">Select Commuter</option>
                            <?php
                            $UserClass = new UserClass($conn);
                            $commuters = $UserClass->getUsersByType('commuter');
                            foreach ($commuters as $commuter):
                                if ($commuter['status'] == 'active'):
                            ?>
                            <option value="<?php echo $commuter['user_id']; ?>">
                                <?php echo $commuter['first_name'] . ' ' . $commuter['last_name']; ?>
                            </option>
                            <?php endif; endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Pickup Location *</label>
                        <input type="text" class="form-control" name="pickup_location" required style="border-radius: 8px; padding: 10px 12px;" placeholder="e.g., SM City Taguig">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Dropoff Location *</label>
                        <input type="text" class="form-control" name="dropoff_location" required style="border-radius: 8px; padding: 10px 12px;" placeholder="e.g., BGC High Street">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Passenger Type *</label>
                        <select class="form-control" name="passenger_type" id="passenger_type_select" required style="border-radius: 8px; padding: 10px 12px;">
                            <?php foreach ($fareRates as $rate): ?>
                            <option value="<?php echo $rate['passenger_type']; ?>" data-fare="<?php echo $rate['base_fare']; ?>">
                                <?php echo ucfirst($rate['passenger_type']); ?> - ₱<?php echo number_format($rate['base_fare'], 2); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Payment Method *</label>
                        <select class="form-control" name="payment_method" required style="border-radius: 8px; padding: 10px 12px;">
                            <option value="cash">Cash</option>
                            <option value="gcash">GCash</option>
                            <option value="card">Card</option>
                        </select>
                    </div>
                    <div style="background: rgba(76, 175, 80, 0.1); border-left: 4px solid #4CAF50; padding: 12px; border-radius: 8px;">
                        <p style="margin: 0; color: #1a2332; font-size: 0.9rem;">
                            <strong>Estimated Fare:</strong> <span id="estimated_fare" style="font-size: 1.2rem; color: #4CAF50; font-weight: 700;">₱50.00</span>
                        </p>
                    </div>
                </div>
                <div class="modal-footer" style="border: none; padding: 16px 24px;">
                    <button type="button" class="btn" style="background: #6c757d; color: white; padding: 10px 24px; border-radius: 8px; font-weight: 600;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit" class="btn btn-add">
                        <i class="fas fa-check me-1"></i>Create Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); color: #fff; border-radius: 16px 16px 0 0; border: none;">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Update Booking Status</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="model/bookings/update_status.php">
                <div class="modal-body" style="padding: 24px;">
                    <input type="hidden" name="booking_id" id="status_booking_id">
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Status</label>
                        <select class="form-control" name="status" id="status_value" required style="border-radius: 8px; padding: 10px 12px;">
                            <option value="pending">Pending</option>
                            <option value="accepted">Accepted</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="border: none; padding: 16px 24px;">
                    <button type="button" class="btn" style="background: #6c757d; color: white; padding: 10px 24px; border-radius: 8px; font-weight: 600;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit" class="btn btn-add">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.filter-tab, .passenger-filter {
    background: white !important;
    border: 2px solid #e0e0e0 !important;
    color: #333 !important;
}
.filter-tab:hover, .passenger-filter:hover {
    border-color: #4CAF50 !important;
    color: #4CAF50 !important;
    background: rgba(76, 175, 80, 0.05) !important;
}
.filter-tab.active {
    background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%) !important;
    color: white !important;
    border-color: transparent !important;
}
.passenger-filter.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    border-color: transparent !important;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let allBookings = [];
let currentFilter = 'all';
let currentPassengerType = null;

// Update estimated fare when passenger type changes
$('#passenger_type_select').on('change', function() {
    const fare = $(this).find(':selected').data('fare');
    $('#estimated_fare').text('₱' + parseFloat(fare).toFixed(2));
});

$(document).ready(function() {
    loadBookings();
    
    <?php if(isset($_SESSION['alert']) && isset($_SESSION['text'])): ?>
        Swal.fire({
            icon: '<?php echo $_SESSION['alert'] === 'success' ? 'success' : 'error'; ?>',
            title: '<?php echo $_SESSION['alert'] === 'success' ? 'Success!' : 'Error!'; ?>',
            text: '<?php echo addslashes($_SESSION['text']); ?>',
            timer: 3000,
            showConfirmButton: true,
            confirmButtonColor: '#4CAF50'
        });
        <?php 
        unset($_SESSION['alert']);
        unset($_SESSION['text']);
        ?>
    <?php endif; ?>
});

function loadBookings() {
    $('#loadingSpinner').show();
    
    $.ajax({
        url: 'model/bookings/get_all_bookings.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            $('#loadingSpinner').hide();
            allBookings = response;
            displayBookings(allBookings);
            updateStats();
        },
        error: function() {
            $('#loadingSpinner').hide();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load bookings',
                confirmButtonColor: '#4CAF50'
            });
        }
    });
}

function displayBookings(bookings) {
    if (bookings.length === 0) {
        $('#bookingsContainer').html('<tr><td colspan="11" class="text-center" style="padding: 40px; color: #999;">No bookings found</td></tr>');
        return;
    }
    
    let html = '';
    const statusInfo = {
        'pending': {color: '#FFC107', bg: 'rgba(255, 193, 7, 0.1)', icon: 'clock'},
        'accepted': {color: '#2196F3', bg: 'rgba(33, 150, 243, 0.1)', icon: 'check'},
        'ongoing': {color: '#9C27B0', bg: 'rgba(156, 39, 176, 0.1)', icon: 'route'},
        'completed': {color: '#4CAF50', bg: 'rgba(76, 175, 80, 0.1)', icon: 'check-circle'},
        'cancelled': {color: '#F44336', bg: 'rgba(244, 67, 54, 0.1)', icon: 'times-circle'},
        'rejected': {color: '#9E9E9E', bg: 'rgba(158, 158, 158, 0.1)', icon: 'ban'}
    };
    
    const passengerInfo = {
        'regular': {icon: 'user', color: '#2196F3'},
        'student': {icon: 'graduation-cap', color: '#FF9800'},
        'pwd': {icon: 'wheelchair', color: '#9C27B0'},
        'senior': {icon: 'user-clock', color: '#4CAF50'}
    };
    
    bookings.forEach(function(booking) {
        const status = statusInfo[booking.status] || statusInfo['pending'];
        const passenger = passengerInfo[booking.passenger_type || 'regular'];
        
        html += `
            <tr>
                <td style="font-weight: 700; color: #4CAF50;">#${booking.booking_id}</td>
                <td><strong style="color: #1a2332;">${booking.commuter_name}</strong></td>
                <td style="color: #666;">${booking.driver_name || '<em style="color: #999;">Not assigned</em>'}</td>
                <td style="color: #666;">
                    <i class="fas fa-map-marker-alt" style="color: #4CAF50; margin-right: 6px;"></i>
                    ${booking.pickup_location}
                </td>
                <td style="color: #666;">
                    <i class="fas fa-flag-checkered" style="color: #F44336; margin-right: 6px;"></i>
                    ${booking.dropoff_location}
                </td>
                <td>
                    <span style="background: rgba(${passenger.color == '#2196F3' ? '33, 150, 243' : passenger.color == '#FF9800' ? '255, 152, 0' : passenger.color == '#9C27B0' ? '156, 39, 176' : '76, 175, 80'}, 0.1); color: ${passenger.color}; padding: 6px 14px; border-radius: 50px; font-weight: 600; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fas fa-${passenger.icon}"></i>
                        ${(booking.passenger_type || 'regular').charAt(0).toUpperCase() + (booking.passenger_type || 'regular').slice(1)}
                    </span>
                </td>
                <td style="font-weight: 700; color: #1a2332;">${booking.num_commuters || 1}</td>
                <td style="font-weight: 700; color: #1a2332;">${booking.fare ? '₱' + parseFloat(booking.fare).toFixed(2) : '<em style="color: #999;">TBD</em>'}</td>
                <td>
                    <span style="background: ${status.bg}; color: ${status.color}; padding: 6px 14px; border-radius: 50px; font-weight: 600; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fas fa-${status.icon}"></i>
                        ${booking.status.charAt(0).toUpperCase() + booking.status.slice(1)}
                    </span>
                </td>
                <td style="color: #666; white-space: nowrap;">
                    <i class="far fa-calendar" style="margin-right: 6px; color: #999;"></i>
                    ${new Date(booking.created_at).toLocaleDateString()}
                </td>
                <td style="text-align: center;">
                    <button class="action-btn edit" onclick="updateStatus(${booking.booking_id}, '${booking.status}')" title="Update Status">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="action-btn delete" onclick="deleteBooking(${booking.booking_id})" title="Delete Booking">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    $('#bookingsContainer').html(html);
}

function updateStats() {
    $('#totalBookings').text(allBookings.length);
    $('#totalPending').text(allBookings.filter(b => b.status === 'pending').length);
    $('#totalOngoing').text(allBookings.filter(b => b.status === 'ongoing').length);
    $('#totalCompleted').text(allBookings.filter(b => b.status === 'completed').length);
}

$('.filter-tab').on('click', function() {
    $('.filter-tab').removeClass('active');
    $(this).addClass('active');
    currentFilter = $(this).data('filter');
    currentPassengerType = null;
    $('.passenger-filter').removeClass('active');
    
    const filtered = currentFilter === 'all' ? allBookings : allBookings.filter(b => b.status === currentFilter);
    displayBookings(filtered);
});

$('.passenger-filter').on('click', function() {
    $('.passenger-filter').removeClass('active');
    $(this).addClass('active');
    currentPassengerType = $(this).data('type');
    
    let filtered = currentFilter === 'all' ? allBookings : allBookings.filter(b => b.status === currentFilter);
    filtered = filtered.filter(b => (b.passenger_type || 'regular') === currentPassengerType);
    displayBookings(filtered);
});

$('#searchInput').on('keyup', function() {
    const val = $(this).val().toLowerCase();
    let filtered = currentFilter === 'all' ? allBookings : allBookings.filter(b => b.status === currentFilter);
    
    if (currentPassengerType) {
        filtered = filtered.filter(b => (b.passenger_type || 'regular') === currentPassengerType);
    }
    
    if (val) {
        filtered = filtered.filter(b => 
            b.commuter_name.toLowerCase().includes(val) ||
            (b.driver_name && b.driver_name.toLowerCase().includes(val)) ||
            b.pickup_location.toLowerCase().includes(val) ||
            b.dropoff_location.toLowerCase().includes(val)
        );
    }
    
    displayBookings(filtered);
});

function updateStatus(bookingId, currentStatus) {
    $('#status_booking_id').val(bookingId);
    $('#status_value').val(currentStatus);
    $('#statusModal').modal('show');
}

function deleteBooking(bookingId) {
    Swal.fire({
        title: 'Delete Booking?',
        text: 'This action cannot be undone',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash"></i> Yes, delete!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('model/bookings/del_booking.php', {
                booking_id: bookingId,
                submit: 1
            }, function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: 'Booking has been deleted',
                    timer: 2000,
                    showConfirmButton: false
                });
                loadBookings();
            });
        }
    });
}
</script>
</body>
</html>
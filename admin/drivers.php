<?php 
include 'include/header.php'; 

// Get driver statistics
$UserClass = new UserClass($conn);
$DriverInfoClass = new DriverInfoClass($conn);

$allDriverUsers = $UserClass->getUsersByType('driver');
$allDriverInfo = $DriverInfoClass->getAllDrivers();

$totalDrivers = count($allDriverUsers);
$activeDrivers = count(array_filter($allDriverUsers, function($d) { return $d['status'] == 'active'; }));
$availableDrivers = count(array_filter($allDriverInfo, function($d) { return $d['availability'] == 'available'; }));
$busyDrivers = count(array_filter($allDriverInfo, function($d) { return $d['availability'] == 'busy'; }));
?>
<main class="container-fluid">
    <!-- Stats Section -->
    <div class="stats-grid">
        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="stat-icon">
                <i class="fas fa-car"></i>
            </div>
            <div class="stat-info">
                <h6>Total Drivers</h6>
                <h3 id="totalDrivers"><?php echo $totalDrivers; ?></h3>
            </div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h6>Active</h6>
                <h3 id="activeDrivers"><?php echo $activeDrivers; ?></h3>
            </div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);">
            <div class="stat-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-info">
                <h6>Available</h6>
                <h3 id="availableDrivers"><?php echo $availableDrivers; ?></h3>
            </div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);">
            <div class="stat-icon">
                <i class="fas fa-car-side"></i>
            </div>
            <div class="stat-info">
                <h6>Busy</h6>
                <h3 id="busyDrivers"><?php echo $busyDrivers; ?></h3>
            </div>
        </div>
    </div>

    <!-- Search and Actions -->
    <div class="search-bar">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 col-md-12">
                <div class="main-search">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Search drivers by name, license, or vehicle..." id="searchInput">
                    <button class="search-clear" id="clearSearch">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="d-flex gap-2 justify-content-lg-end flex-wrap">
                    <button class="btn btn-sort" id="sortBtn">
                        <i class="fas fa-sort me-1"></i>Sort by: Default
                    </button>
                    <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addDriverModal">
                        <i class="fas fa-plus me-1"></i>Add Driver
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;">
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="filter-tab active" data-filter="all">
            <i class="fas fa-th-large"></i>All Drivers
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="filter-tab" data-filter="active">
            <i class="fas fa-check-circle"></i>Active
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="filter-tab" data-filter="inactive">
            <i class="fas fa-times-circle"></i>Inactive
        </button>
        <div style="width: 2px; background: #e0e0e0; margin: 0 5px;"></div>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="availability-filter" data-availability="available">
            <i class="fas fa-user-check"></i>Available
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="availability-filter" data-availability="busy">
            <i class="fas fa-car-side"></i>Busy
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="availability-filter" data-availability="offline">
            <i class="fas fa-power-off"></i>Offline
        </button>
    </div>

    <!-- Drivers Grid -->
    <div class="row g-4" id="driversContainer">
        <!-- Drivers will be loaded here -->
    </div>

    <!-- Loading Spinner -->
    <div class="text-center py-4" id="loadingSpinner">
        <div class="spinner-border" style="color: #4CAF50;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- No Results -->
    <div class="no-results" id="noResults" style="display:none">
        <i class="fas fa-car"></i>
        <h5>No drivers found</h5>
        <p>Try adjusting your search criteria</p>
    </div>
</main>

<!-- Add Driver Modal -->
<div class="modal fade" id="addDriverModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; border-radius: 16px 16px 0 0; border: none;">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Add New Driver</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="model/drivers/add_driver.php">
                <div class="modal-body" style="padding: 24px;">
                    <h6 style="color: #667eea; font-weight: 700; margin-bottom: 16px;">
                        <i class="fas fa-user me-2"></i>Personal Information
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">First Name *</label>
                            <input type="text" class="form-control" name="firstName" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Last Name *</label>
                            <input type="text" class="form-control" name="lastName" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Email *</label>
                            <input type="email" class="form-control" name="email" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Phone *</label>
                            <input type="text" class="form-control" name="phone" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Username *</label>
                            <input type="text" class="form-control" name="username" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Password *</label>
                            <input type="password" class="form-control" name="password" required minlength="6" style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                    </div>

                    <hr style="margin: 24px 0;">

                    <h6 style="color: #667eea; font-weight: 700; margin-bottom: 16px;">
                        <i class="fas fa-car me-2"></i>Vehicle Information
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">License Number *</label>
                            <input type="text" class="form-control" name="license_number" required style="border-radius: 8px; padding: 10px 12px;" placeholder="e.g., D01-12-345678">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Vehicle Type *</label>
                            <select class="form-control" name="vehicle_type" required style="border-radius: 8px; padding: 10px 12px;">
                                <option value="">Select Type</option>
                                <option value="Tricycle">Tricycle</option>
                                <option value="Car">Car</option>
                                <option value="Van">Van</option>
                                <option value="Motorcycle">Motorcycle</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Plate Number *</label>
                            <input type="text" class="form-control" name="plate_number" required style="border-radius: 8px; padding: 10px 12px;" placeholder="e.g., ABC 1234">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Vehicle Model *</label>
                            <input type="text" class="form-control" name="vehicle_model" required style="border-radius: 8px; padding: 10px 12px;" placeholder="e.g., Honda TMX">
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border: none; padding: 16px 24px;">
                    <button type="button" class="btn" style="background: #6c757d; color: white; padding: 10px 24px; border-radius: 8px; font-weight: 600;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit" class="btn btn-add">
                        <i class="fas fa-save me-1"></i>Save Driver
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Driver Details Modal -->
<div class="modal fade" id="viewDriverModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; border-radius: 16px 16px 0 0; border: none;">
                <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i>Driver Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="driverDetailsContent" style="padding: 24px;">
                <!-- Driver details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<style>
.filter-tab, .availability-filter {
    background: white !important;
    border: 2px solid #e0e0e0 !important;
    color: #333 !important;
}
.filter-tab:hover, .availability-filter:hover {
    border-color: #667eea !important;
    color: #667eea !important;
    background: rgba(102, 126, 234, 0.05) !important;
}
.filter-tab.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    border-color: transparent !important;
}
.availability-filter.active {
    background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%) !important;
    color: white !important;
    border-color: transparent !important;
}

.driver-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}

.driver-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}

.driver-card-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
}

.driver-avatar {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 28px;
    font-weight: 700;
    flex-shrink: 0;
}

.driver-info h5 {
    margin: 0 0 4px 0;
    font-weight: 700;
    color: #1a2332;
    font-size: 1.1rem;
}

.driver-info p {
    margin: 0;
    color: #666;
    font-size: 0.85rem;
}

.availability-badge {
    position: absolute;
    top: 16px;
    right: 16px;
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
}

.vehicle-info {
    background: rgba(102, 126, 234, 0.05);
    border-left: 4px solid #667eea;
    padding: 16px;
    border-radius: 8px;
    margin-bottom: 16px;
}

.vehicle-info h6 {
    margin: 0 0 12px 0;
    color: #667eea;
    font-weight: 700;
    font-size: 0.9rem;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid rgba(102, 126, 234, 0.1);
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    color: #666;
    font-size: 0.85rem;
}

.info-value {
    color: #1a2332;
    font-weight: 600;
    font-size: 0.85rem;
}

.driver-actions {
    display: flex;
    gap: 8px;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let allDrivers = [];
let currentFilter = 'all';
let currentAvailability = null;

$(document).ready(function() {
    loadDrivers();
    
    <?php if(isset($_SESSION['alert']) && isset($_SESSION['text'])): ?>
        Swal.fire({
            icon: '<?php echo $_SESSION['alert'] === 'success' ? 'success' : 'error'; ?>',
            title: '<?php echo $_SESSION['alert'] === 'success' ? 'Success!' : 'Error!'; ?>',
            text: '<?php echo addslashes($_SESSION['text']); ?>',
            timer: 3000,
            showConfirmButton: true,
            confirmButtonColor: '#667eea'
        });
        <?php 
        unset($_SESSION['alert']);
        unset($_SESSION['text']);
        ?>
    <?php endif; ?>
});

function loadDrivers() {
    $('#loadingSpinner').show();
    $('#driversContainer').hide();
    
    $.ajax({
        url: 'model/drivers/get_all_drivers.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            $('#loadingSpinner').hide();
            $('#driversContainer').show();
            allDrivers = response;
            displayDrivers(allDrivers);
        },
        error: function() {
            $('#loadingSpinner').hide();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load drivers',
                confirmButtonColor: '#667eea'
            });
        }
    });
}

function displayDrivers(drivers) {
    if (drivers.length === 0) {
        $('#driversContainer').html('');
        $('#noResults').show();
        return;
    }
    
    $('#noResults').hide();
    let html = '';
    
    const availabilityInfo = {
        'available': {color: '#4CAF50', bg: 'rgba(76, 175, 80, 0.1)', icon: 'user-check', text: 'Available'},
        'busy': {color: '#FF9800', bg: 'rgba(255, 152, 0, 0.1)', icon: 'car-side', text: 'Busy'},
        'offline': {color: '#9E9E9E', bg: 'rgba(158, 158, 158, 0.1)', icon: 'power-off', text: 'Offline'}
    };
    
    drivers.forEach(function(driver) {
        const availability = availabilityInfo[driver.availability || 'offline'];
        const initials = (driver.driver_name || 'D').split(' ').map(n => n[0]).join('').substring(0, 2);
        const statusBadge = driver.status === 'active' ? 
            '<span class="badge-active" style="font-size: 0.7rem;">Active</span>' : 
            '<span class="badge-inactive" style="font-size: 0.7rem;">Inactive</span>';
        
        html += `
            <div class="col-lg-4 col-md-6">
                <div class="driver-card">
                    <div class="availability-badge" style="background: ${availability.bg}; color: ${availability.color};">
                        <i class="fas fa-${availability.icon}"></i>
                        ${availability.text}
                    </div>
                    
                    <div class="driver-card-header">
                        <div class="driver-avatar">${initials}</div>
                        <div class="driver-info">
                            <h5>${driver.driver_name || 'N/A'}</h5>
                            <p><i class="fas fa-envelope me-1"></i>${driver.email || 'N/A'}</p>
                            <p><i class="fas fa-phone me-1"></i>${driver.phone || 'N/A'}</p>
                            <div style="margin-top: 4px;">${statusBadge}</div>
                        </div>
                    </div>
                    
                    <div class="vehicle-info">
                        <h6><i class="fas fa-car me-2"></i>Vehicle Information</h6>
                        <div class="info-row">
                            <span class="info-label">Type:</span>
                            <span class="info-value">${driver.vehicle_type || 'N/A'}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Model:</span>
                            <span class="info-value">${driver.vehicle_model || 'N/A'}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Plate:</span>
                            <span class="info-value">${driver.plate_number || 'N/A'}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">License:</span>
                            <span class="info-value">${driver.license_number || 'N/A'}</span>
                        </div>
                    </div>
                    
                    <div class="driver-actions">
                        <button class="action-btn" onclick="viewDriver(${driver.user_id})" title="View Details" style="border-color: #667eea;">
                            <i class="fas fa-eye" style="color: #667eea;"></i>
                        </button>
                        <button class="action-btn edit" onclick="editDriver(${driver.user_id})" title="Edit Driver">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn" onclick="updateAvailability(${driver.user_id}, '${driver.availability || 'offline'}')" title="Update Availability" style="border-color: #4CAF50;">
                            <i class="fas fa-toggle-on" style="color: #4CAF50;"></i>
                        </button>
                        <button class="action-btn delete" onclick="deleteDriver(${driver.user_id}, '${driver.driver_name}')" title="Delete Driver">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    
    $('#driversContainer').html(html);
}

$('.filter-tab').on('click', function() {
    $('.filter-tab').removeClass('active');
    $(this).addClass('active');
    currentFilter = $(this).data('filter');
    currentAvailability = null;
    $('.availability-filter').removeClass('active');
    
    let filtered = allDrivers;
    if (currentFilter !== 'all') {
        filtered = filtered.filter(d => d.status === currentFilter);
    }
    displayDrivers(filtered);
});

$('.availability-filter').on('click', function() {
    $('.availability-filter').removeClass('active');
    $(this).addClass('active');
    currentAvailability = $(this).data('availability');
    
    let filtered = allDrivers;
    if (currentFilter !== 'all') {
        filtered = filtered.filter(d => d.status === currentFilter);
    }
    filtered = filtered.filter(d => (d.availability || 'offline') === currentAvailability);
    displayDrivers(filtered);
});

$('#searchInput').on('keyup', function() {
    const val = $(this).val().toLowerCase();
    let filtered = allDrivers;
    
    if (currentFilter !== 'all') {
        filtered = filtered.filter(d => d.status === currentFilter);
    }
    if (currentAvailability) {
        filtered = filtered.filter(d => (d.availability || 'offline') === currentAvailability);
    }
    
    if (val) {
        filtered = filtered.filter(d => 
            (d.driver_name && d.driver_name.toLowerCase().includes(val)) ||
            (d.license_number && d.license_number.toLowerCase().includes(val)) ||
            (d.vehicle_model && d.vehicle_model.toLowerCase().includes(val)) ||
            (d.plate_number && d.plate_number.toLowerCase().includes(val))
        );
    }
    
    displayDrivers(filtered);
});

function viewDriver(userId) {
    $.ajax({
        url: 'model/drivers/get_driver.php',
        method: 'GET',
        data: { user_id: userId },
        dataType: 'json',
        success: function(driver) {
            const availability = {
                'available': {color: '#4CAF50', icon: 'user-check', text: 'Available'},
                'busy': {color: '#FF9800', icon: 'car-side', text: 'Busy'},
                'offline': {color: '#9E9E9E', icon: 'power-off', text: 'Offline'}
            }[driver.availability || 'offline'];
            
            const html = `
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label style="color: #666; font-size: 0.85rem; display: block; margin-bottom: 4px;">Full Name</label>
                        <strong style="color: #1a2332; font-size: 1rem;">${driver.driver_name || 'N/A'}</strong>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label style="color: #666; font-size: 0.85rem; display: block; margin-bottom: 4px;">Email</label>
                        <strong style="color: #1a2332; font-size: 1rem;">${driver.email || 'N/A'}</strong>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label style="color: #666; font-size: 0.85rem; display: block; margin-bottom: 4px;">Phone</label>
                        <strong style="color: #1a2332; font-size: 1rem;">${driver.phone || 'N/A'}</strong>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label style="color: #666; font-size: 0.85rem; display: block; margin-bottom: 4px;">Status</label>
                        ${driver.status === 'active' ? '<span class="badge-active">Active</span>' : '<span class="badge-inactive">Inactive</span>'}
                    </div>
                    <div class="col-md-6 mb-3">
                        <label style="color: #666; font-size: 0.85rem; display: block; margin-bottom: 4px;">Availability</label>
                        <span style="background: rgba(${availability.color == '#4CAF50' ? '76, 175, 80' : availability.color == '#FF9800' ? '255, 152, 0' : '158, 158, 158'}, 0.1); color: ${availability.color}; padding: 6px 14px; border-radius: 50px; font-weight: 600; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fas fa-${availability.icon}"></i>${availability.text}
                        </span>
                    </div>
                    <div class="col-12"><hr></div>
                    <div class="col-md-6 mb-3">
                        <label style="color: #666; font-size: 0.85rem; display: block; margin-bottom: 4px;">License Number</label>
                        <strong style="color: #1a2332; font-size: 1rem;">${driver.license_number || 'N/A'}</strong>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label style="color: #666; font-size: 0.85rem; display: block; margin-bottom: 4px;">Vehicle Type</label>
                        <strong style="color: #1a2332; font-size: 1rem;">${driver.vehicle_type || 'N/A'}</strong>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label style="color: #666; font-size: 0.85rem; display: block; margin-bottom: 4px;">Plate Number</label>
                        <strong style="color: #1a2332; font-size: 1rem;">${driver.plate_number || 'N/A'}</strong>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label style="color: #666; font-size: 0.85rem; display: block; margin-bottom: 4px;">Vehicle Model</label>
                        <strong style="color: #1a2332; font-size: 1rem;">${driver.vehicle_model || 'N/A'}</strong>
                    </div>
                </div>
            `;
            
            $('#driverDetailsContent').html(html);
            $('#viewDriverModal').modal('show');
        }
    });
}

function updateAvailability(userId, currentAvailability) {
    Swal.fire({
        title: 'Update Availability',
        html: `
            <select id="availability-select" class="form-control" style="padding: 10px; border-radius: 8px;">
                <option value="available" ${currentAvailability === 'available' ? 'selected' : ''}>Available</option>
                <option value="busy" ${currentAvailability === 'busy' ? 'selected' : ''}>Busy</option>
                <option value="offline" ${currentAvailability === 'offline' ? 'selected' : ''}>Offline</option>
            </select>
        `,
        showCancelButton: true,
        confirmButtonColor: '#4CAF50',
        confirmButtonText: 'Update',
        preConfirm: () => {
            return $('#availability-select').val();
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('model/drivers/update_availability.php', {
                user_id: userId,
                availability: result.value,
                submit: 1
            }, function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: 'Availability updated successfully',
                    timer: 2000,
                    showConfirmButton: false
                });
                loadDrivers();
            });
        }
    });
}

function deleteDriver(userId, driverName) {
    Swal.fire({
        title: 'Delete Driver?',
        html: `Are you sure you want to delete <strong>${driverName}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, delete!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('model/drivers/del_driver.php', {
                user_id: userId,
                submit: 1
            }, function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    timer: 2000,
                    showConfirmButton: false
                });
                loadDrivers();
            });
        }
    });
}
</script>
</body>
</html>
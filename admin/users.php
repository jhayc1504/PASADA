<?php 
include 'include/header.php'; 
?>
<main class="container-fluid">
    <!-- Stats Section -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h6>Total Users</h6>
                <h3 id="totalUsers">0</h3>
            </div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="stat-icon">
                <i class="fas fa-car"></i>
            </div>
            <div class="stat-info">
                <h6>Drivers</h6>
                <h3 id="totalDrivers">0</h3>
            </div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="stat-icon">
                <i class="fas fa-user"></i>
            </div>
            <div class="stat-info">
                <h6>Commuters</h6>
                <h3 id="totalCommuters">0</h3>
            </div>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <div class="stat-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="stat-info">
                <h6>Admins</h6>
                <h3 id="totalAdmins">0</h3>
            </div>
        </div>
    </div>

    <!-- Search and Actions -->
    <div class="search-bar">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6 col-md-12">
                <div class="main-search">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Search users by name, email, or username..." id="searchInput">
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
                    <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fas fa-plus me-1"></i>Add User
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;">
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="filter-tab active" data-filter="all">
            <i class="fas fa-th-large"></i>All Users
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="filter-tab" data-filter="driver">
            <i class="fas fa-car"></i>Drivers
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="filter-tab" data-filter="commuter">
            <i class="fas fa-user"></i>Commuters
        </button>
        <button style="padding: 10px 20px; border: 2px solid #e0e0e0; background: white; border-radius: 50px; cursor: pointer; transition: all 0.3s; font-weight: 600; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;" class="filter-tab" data-filter="admin">
            <i class="fas fa-user-shield"></i>Admins
        </button>
    </div>

    <!-- Users Table -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table" id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NAME</th>
                        <th>EMAIL</th>
                        <th>PHONE</th>
                        <th>USERNAME</th>
                        <th>TYPE</th>
                        <th>STATUS</th>
                        <th style="text-align: center;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="usersContainer">
                    <!-- Users will be loaded here via AJAX -->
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

    <!-- No Results -->
    <div class="no-results" id="noResults" style="display:none">
        <i class="fas fa-search"></i>
        <h5>No users found</h5>
        <p>Try adjusting your search criteria</p>
    </div>
</main>

<!-- Add User Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); color: #fff; border-radius: 16px 16px 0 0; border: none;">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Add New User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="addUserForm" method="POST" action="model/users/add_user.php">
                <div class="modal-body" style="padding: 24px;">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">First Name *</label>
                            <input type="text" class="form-control" name="firstName" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Last Name *</label>
                            <input type="text" class="form-control" name="lastName" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Email *</label>
                            <input type="email" class="form-control" name="email" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                        <div class="col-md-12 mb-3">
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
                        <div class="col-md-12 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">User Type *</label>
                            <select class="form-control" name="user_type" required style="border-radius: 8px; padding: 10px 12px;">
                                <option value="">Select Type</option>
                                <option value="admin">Admin</option>
                                <option value="driver">Driver</option>
                                <option value="commuter">Commuter</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border: none; padding: 16px 24px;">
                    <button type="button" class="btn" style="background: #6c757d; color: white; padding: 10px 24px; border-radius: 8px; font-weight: 600;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit" class="btn btn-add">
                        <i class="fas fa-save me-1"></i> Save User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); color: #fff; border-radius: 16px 16px 0 0; border: none;">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editUserForm" method="POST" action="model/users/edit_user.php">
                <div class="modal-body" style="padding: 24px;">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">First Name *</label>
                            <input type="text" class="form-control" name="firstName" id="edit_firstName" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Last Name *</label>
                            <input type="text" class="form-control" name="lastName" id="edit_lastName" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Email *</label>
                            <input type="email" class="form-control" name="email" id="edit_email" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Phone *</label>
                            <input type="text" class="form-control" name="phone" id="edit_phone" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Username *</label>
                            <input type="text" class="form-control" name="username" id="edit_username" required style="border-radius: 8px; padding: 10px 12px;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border: none; padding: 16px 24px;">
                    <button type="button" class="btn" style="background: #6c757d; color: white; padding: 10px 24px; border-radius: 8px; font-weight: 600;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit" class="btn btn-add">
                        <i class="fas fa-save me-1"></i> Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Status Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); color: #fff; border-radius: 16px 16px 0 0; border: none;">
                <h5 class="modal-title"><i class="fas fa-toggle-on me-2"></i>Change Status</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="model/users/edit_user_status.php">
                <div class="modal-body" style="padding: 24px;">
                    <input type="hidden" name="user_id" id="status_user_id">
                    <label class="form-label" style="font-weight: 600; color: #1a2332; font-size: 0.85rem;">Status</label>
                    <select class="form-control" name="status" id="status_value" required style="border-radius: 8px; padding: 10px 12px;">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="modal-footer" style="border: none; padding: 16px 24px;">
                    <button type="button" class="btn" style="background: #6c757d; color: white; padding: 10px 20px; border-radius: 8px; font-weight: 600;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit" class="btn btn-add">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.filter-tab {
    background: white !important;
    border: 2px solid #e0e0e0 !important;
    color: #333 !important;
}
.filter-tab:hover {
    border-color: #4CAF50 !important;
    color: #4CAF50 !important;
    background: rgba(76, 175, 80, 0.05) !important;
}
.filter-tab.active {
    background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%) !important;
    color: white !important;
    border-color: transparent !important;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let allUsers = [];
let currentFilter = 'all';

$(document).ready(function() {
    loadUsers();
    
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

function loadUsers() {
    $('#loadingSpinner').show();
    $('#usersTable').hide();
    
    $.ajax({
        url: 'model/users/get_all_users.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            $('#loadingSpinner').hide();
            $('#usersTable').show();
            
            if (response.error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.error,
                    confirmButtonColor: '#4CAF50'
                });
                return;
            }
            
            allUsers = response;
            displayUsers(allUsers);
            updateStats();
        },
        error: function(xhr, status, error) {
            $('#loadingSpinner').hide();
            console.error('Error loading users:', error);
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Error loading users. Please refresh the page.',
                confirmButtonColor: '#4CAF50'
            });
        }
    });
}

function displayUsers(users) {
    if (users.length === 0) {
        $('#usersContainer').html('<tr><td colspan="8" class="text-center" style="padding: 40px; color: #999;">No users found</td></tr>');
        $('#noResults').show();
        return;
    }
    
    $('#noResults').hide();
    let html = '';
    
    users.forEach(function(user) {
        const statusBadge = user.status === 'active' ? 
            '<span class="badge-active">Active</span>' : 
            '<span class="badge-inactive">Inactive</span>';
        
        let typeBadge = '';
        let typeIcon = '';
        if (user.user_type === 'admin') {
            typeBadge = '<span style="background: #2196F3; color: white; padding: 6px 16px; border-radius: 50px; font-weight: 600; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 6px;"><i class="fas fa-user-shield"></i> Admin</span>';
        } else if (user.user_type === 'driver') {
            typeBadge = '<span style="background: #00BCD4; color: white; padding: 6px 16px; border-radius: 50px; font-weight: 600; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 6px;"><i class="fas fa-car"></i> Driver</span>';
        } else {
            typeBadge = '<span style="background: #9E9E9E; color: white; padding: 6px 16px; border-radius: 50px; font-weight: 600; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 6px;"><i class="fas fa-user"></i> Commuter</span>';
        }
        
        html += `
            <tr>
                <td style="font-weight: 700; color: #1a2332;">${user.user_id}</td>
                <td><strong style="color: #1a2332;">${user.first_name} ${user.last_name}</strong></td>
                <td style="color: #666;">${user.email}</td>
                <td style="color: #666;">${user.phone}</td>
                <td style="color: #666; font-weight: 500;">${user.username}</td>
                <td>${typeBadge}</td>
                <td>${statusBadge}</td>
                <td style="text-align: center;">
                    <button class="action-btn edit" onclick="editUser(${user.user_id})" title="Edit User">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="action-btn" onclick="changeStatus(${user.user_id}, '${user.status}')" title="Change Status" style="border-color: #2196F3;">
                        <i class="fas fa-toggle-on" style="color: #2196F3;"></i>
                    </button>
                    ${user.user_type !== 'admin' ? `
                    <button class="action-btn delete" onclick="deleteUser(${user.user_id}, '${user.first_name} ${user.last_name}')" title="Delete User">
                        <i class="fas fa-trash"></i>
                    </button>
                    ` : ''}
                </td>
            </tr>
        `;
    });
    
    $('#usersContainer').html(html);
}

function updateStats() {
    const total = allUsers.length;
    const drivers = allUsers.filter(u => u.user_type === 'driver').length;
    const commuters = allUsers.filter(u => u.user_type === 'commuter').length;
    const admins = allUsers.filter(u => u.user_type === 'admin').length;
    
    $('#totalUsers').text(total);
    $('#totalDrivers').text(drivers);
    $('#totalCommuters').text(commuters);
    $('#totalAdmins').text(admins);
}

$('.filter-tab').on('click', function() {
    $('.filter-tab').removeClass('active');
    $(this).addClass('active');
    
    currentFilter = $(this).data('filter');
    
    if (currentFilter === 'all') {
        displayUsers(allUsers);
    } else {
        const filtered = allUsers.filter(u => u.user_type === currentFilter);
        displayUsers(filtered);
    }
});

$('#searchInput').on('keyup', function() {
    const val = $(this).val().toLowerCase().trim();
    
    if (val.length > 0) {
        $('#clearSearch').addClass('show');
    } else {
        $('#clearSearch').removeClass('show');
    }
    
    let filtered = allUsers;
    
    if (currentFilter !== 'all') {
        filtered = filtered.filter(u => u.user_type === currentFilter);
    }
    
    if (val.length > 0) {
        filtered = filtered.filter(u => 
            (u.first_name && u.first_name.toLowerCase().includes(val)) ||
            (u.last_name && u.last_name.toLowerCase().includes(val)) ||
            (u.email && u.email.toLowerCase().includes(val)) ||
            (u.username && u.username.toLowerCase().includes(val))
        );
    }
    
    displayUsers(filtered);
});

$('#clearSearch').on('click', function() {
    $('#searchInput').val('');
    $(this).removeClass('show');
    
    if (currentFilter === 'all') {
        displayUsers(allUsers);
    } else {
        const filtered = allUsers.filter(u => u.user_type === currentFilter);
        displayUsers(filtered);
    }
    $('#searchInput').focus();
});

function editUser(userId) {
    $.ajax({
        url: 'model/users/get_user.php',
        method: 'GET',
        data: { user_id: userId },
        dataType: 'json',
        success: function(user) {
            if (user.error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: user.error,
                    confirmButtonColor: '#4CAF50'
                });
                return;
            }
            
            $('#edit_user_id').val(user.user_id);
            $('#edit_firstName').val(user.first_name);
            $('#edit_lastName').val(user.last_name);
            $('#edit_email').val(user.email);
            $('#edit_phone').val(user.phone);
            $('#edit_username').val(user.username);
            $('#editModal').modal('show');
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Error loading user data. Please try again.',
                confirmButtonColor: '#4CAF50'
            });
        }
    });
}

function changeStatus(userId, currentStatus) {
    $('#status_user_id').val(userId);
    $('#status_value').val(currentStatus);
    $('#statusModal').modal('show');
}

function deleteUser(userId, userName) {
    Swal.fire({
        title: 'Delete User?',
        html: `Are you sure you want to delete <strong>${userName}</strong>?<br><small class="text-muted">This action cannot be undone.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-trash"></i> Yes, delete!',
        cancelButtonText: '<i class="fas fa-times"></i> Cancel',
        reverseButtons: true,
        showLoaderOnConfirm: true,
        preConfirm: () => {
            return $.ajax({
                url: 'model/users/del_user.php',
                method: 'POST',
                data: {
                    user_id: userId,
                    submit: 1
                }
            }).catch(error => {
                Swal.showValidationMessage(`Request failed: ${error}`);
            });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: `${userName} has been deleted successfully.`,
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                loadUsers();
            });
        }
    });
}
</script>
</body>
</html>
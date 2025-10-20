<?php
include 'include/header.php';

// Initialize database connection and classes
$conn = new mysqli('localhost', 'root', '', 'pasada_db');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$bookingClass = new BookingClass($conn);

// Get commuter ID from session
$commuter_id = $_SESSION['user_id'] ?? 1; // Default to 1 for testing

// Handle form submission
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pickup_location = trim($_POST['pickup_location'] ?? '');
    $dropoff_location = trim($_POST['dropoff_location'] ?? '');
    $passenger_type = $_POST['passenger_type'] ?? 'regular';
    $num_commuters = (int)($_POST['num_commuters'] ?? 1);
    $payment_method = $_POST['payment_method'] ?? 'cash';

    // Basic validation
    if (empty($pickup_location) || empty($dropoff_location)) {
        $message = 'Please fill in all required fields.';
        $messageType = 'error';
    } elseif ($num_commuters < 1 || $num_commuters > 6) {
        $message = 'Number of commuters must be between 1 and 6.';
        $messageType = 'error';
    } else {
        // Create booking
        $result = $bookingClass->createBooking($commuter_id, $pickup_location, $dropoff_location, $passenger_type, $num_commuters, $payment_method);

        if ($result) {
            $message = 'Booking created successfully! You will be notified when a driver accepts your ride.';
            $messageType = 'success';
        } else {
            $message = 'Failed to create booking. Please try again.';
            $messageType = 'error';
        }
    }
}

// Get fare rates for display
$fareRates = $bookingClass->getAllFareRates();
?>

<main class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); padding: 30px; border-radius: 16px; color: white; box-shadow: 0 4px 20px rgba(76, 175, 80, 0.3);">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h2 class="mb-2" style="font-weight: 700; font-size: 2rem;">
                            <i class="fas fa-motorcycle me-2"></i>Book a Ride
                        </h2>
                        <p class="mb-0" style="opacity: 0.95; font-size: 1rem;">
                            Fill in the details below to book your ride
                        </p>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <a href="dashboard.php" class="btn btn-light" style="border-radius: 50px; padding: 12px 30px; font-weight: 600;">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <?php if ($message): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- Booking Form -->
        <div class="col-lg-8">
            <div class="card shadow-sm" style="border: none; border-radius: 16px;">
                <div class="card-body p-4">
                    <h4 class="card-title mb-4" style="color: #1a2332; font-weight: 700;">
                        <i class="fas fa-map-marked-alt me-2" style="color: #4CAF50;"></i>Ride Details
                    </h4>

                    <form method="POST" action="">
                        <!-- Pickup Location -->
                        <div class="mb-4">
                            <label for="pickup_location" class="form-label fw-bold" style="color: #1a2332;">
                                <i class="fas fa-map-marker-alt me-2" style="color: #4CAF50;"></i>Pickup Location *
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #f8f9fa; border-color: #e0e0e0;">
                                    <i class="fas fa-search-location" style="color: #4CAF50;"></i>
                                </span>
                                <input type="text" class="form-control form-control-lg" id="pickup_location" name="pickup_location"
                                       placeholder="Enter pickup location (e.g., SM Laoag, Capitol)" required
                                       style="border-radius: 0 8px 8px 0; border-left: none;">
                            </div>
                        </div>

                        <!-- Dropoff Location -->
                        <div class="mb-4">
                            <label for="dropoff_location" class="form-label fw-bold" style="color: #1a2332;">
                                <i class="fas fa-flag-checkered me-2" style="color: #F44336;"></i>Drop-off Location *
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #f8f9fa; border-color: #e0e0e0;">
                                    <i class="fas fa-search-location" style="color: #F44336;"></i>
                                </span>
                                <input type="text" class="form-control form-control-lg" id="dropoff_location" name="dropoff_location"
                                       placeholder="Enter drop-off location (e.g., CIT, INNHS)" required
                                       style="border-radius: 0 8px 8px 0; border-left: none;">
                            </div>
                        </div>

                        <!-- Number of Commuters -->
                        <div class="mb-4">
                            <label for="num_commuters" class="form-label fw-bold" style="color: #1a2332;">
                                <i class="fas fa-user-friends me-2" style="color: #FF9800;"></i>Number of Commuters *
                            </label>
                            <select class="form-select form-select-lg" id="num_commuters" name="num_commuters" required onchange="updateFareDisplay()">
                                <option value="1" selected>1 Commuter</option>
                                <option value="2">2 Commuters</option>
                                <option value="3">3 Commuters</option>
                                <option value="4">4 Commuters</option>
                            </select>
                        </div>

                        <!-- Passenger Type -->
                        <div class="mb-4">
                            <label for="passenger_type" class="form-label fw-bold" style="color: #1a2332;">
                                <i class="fas fa-users me-2" style="color: #2196F3;"></i>Passenger Type
                            </label>
                            <select class="form-select form-select-lg" id="passenger_type" name="passenger_type" onchange="updateFareDisplay()">
                                <option value="regular" selected>Regular Passenger</option>
                                <option value="student">Student (with ID)</option>
                                <option value="pwd">Person with Disability</option>
                                <option value="senior">Senior Citizen</option>
                            </select>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-4">
                            <label for="payment_method" class="form-label fw-bold" style="color: #1a2332;">
                                <i class="fas fa-credit-card me-2" style="color: #FFC107;"></i>Payment Method
                            </label>
                            <select class="form-select form-select-lg" id="payment_method" name="payment_method">
                                <option value="cash" selected>Cash</option>
                                <option value="gcash">GCash</option>
                                <option value="maya">Maya</option>
                                <option value="card">Credit/Debit Card</option>
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg" style="border-radius: 50px; padding: 16px; font-weight: 700; font-size: 1.1rem;">
                                <i class="fas fa-taxi me-2"></i>Book My Ride
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Fare Information Sidebar -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4" style="border: none; border-radius: 16px;">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3" style="color: #1a2332; font-weight: 700;">
                        <i class="fas fa-calculator me-2" style="color: #4CAF50;"></i>Fare Calculator
                    </h5>

                    <div id="fare-display" class="text-center p-3" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); color: white; border-radius: 12px;">
                        <div style="font-size: 2rem; font-weight: 700; margin-bottom: 4px;">0.00</div>
                        <small style="opacity: 0.9;">Estimated fare</small>
                    </div>

                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Final fare may vary based on distance, traffic, and driver availability.
                        </small>
                    </div>
                </div>
            </div>

            <!-- Fare Rates -->
            <div class="card shadow-sm" style="border: none; border-radius: 16px;">
                <div class="card-body p-4">
                    <h6 class="card-title mb-3" style="color: #1a2332; font-weight: 700;">
                        <i class="fas fa-tags me-2" style="color: #FFC107;"></i>Fare Rates
                    </h6>

                    <div class="fare-rates">
                        <?php foreach ($fareRates as $rate): ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span style="font-weight: 500; color: #666;"><?php echo ucfirst($rate['passenger_type']); ?></span>
                            <span style="font-weight: 700; color: #1a2332;">₱<?php echo number_format($rate['base_fare'], 2); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-3 p-3" style="background: #f8f9fa; border-radius: 8px;">
                        <small class="text-muted">
                            <strong>Note:</strong> Additional charges may apply for long distances, waiting time, or special requests.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Fare rates data for JavaScript
const fareRates = <?php echo json_encode(array_column($fareRates, 'base_fare', 'passenger_type')); ?>;

// Update fare display based on passenger type and number of commuters
function updateFareDisplay() {
    const passengerType = document.getElementById('passenger_type').value;
    const numCommuters = parseInt(document.getElementById('num_commuters').value) || 1;
    const baseFare = fareRates[passengerType] || 20.00;
    const totalFare = baseFare * numCommuters;
    document.getElementById('fare-display').innerHTML = `
        <div style="font-size: 2rem; font-weight: 700; margin-bottom: 4px;">₱${totalFare.toFixed(2)}</div>
        <small style="opacity: 0.9;">Estimated fare</small>
    `;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateFareDisplay();

    // Add smooth animations
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Success message handling
    <?php if ($messageType === 'success'): ?>
    Swal.fire({
        title: 'Booking Created!',
        text: '<?php echo $message; ?>',
        icon: 'success',
        confirmButtonColor: '#4CAF50',
        confirmButtonText: 'OK'
    }).then(() => {
        // Redirect to dashboard after success
        window.location.href = 'dashboard.php';
    });
    <?php endif; ?>

    // Error message handling
    <?php if ($messageType === 'error'): ?>
    Swal.fire({
        title: 'Booking Failed',
        text: '<?php echo $message; ?>',
        icon: 'error',
        confirmButtonColor: '#F44336',
        confirmButtonText: 'Try Again'
    });
    <?php endif; ?>
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const pickup = document.getElementById('pickup_location').value.trim();
    const dropoff = document.getElementById('dropoff_location').value.trim();

    if (!pickup || !dropoff) {
        e.preventDefault();
        Swal.fire({
            title: 'Missing Information',
            text: 'Please fill in both pickup and drop-off locations.',
            icon: 'warning',
            confirmButtonColor: '#FFC107'
        });
        return false;
    }

    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Booking...';
    submitBtn.disabled = true;

    // Re-enable after 3 seconds (in case of slow response)
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 3000);
});
</script>
</body>
</html>

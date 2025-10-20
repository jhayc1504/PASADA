<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up as Driver - PASADA</title>
    <link rel="stylesheet" href="assets/css/signup.css">
    <link rel="stylesheet" href="assets/libs/css/bootstrap.min.css">
    <script src="assets/plugins/jquery/jquery.min.js"></script>
</head>
<body>
    <div class="container">
        <div class="left-section">
            <div class="left-content">
                <div class="back-arrow" onclick="window.location.href='index.php'">&larr; Back to Login</div>
                <div class="logo">
                    <div class="logo-text">
                        <span class="logo-go">PASADA</span>
                    </div>
                </div>
                <h1 class="form-title">Sign Up as Driver</h1>
                <p class="form-subtitle">Join PASADA and start earning</p>

                <div class="progress-bar">
                    <div class="progress-dot active"></div>
                    <div class="progress-dot"></div>
                    <div class="progress-dot"></div>
                </div>

                <form id="driverSignupForm">
                    <div class="form-step active" id="step1">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="firstName">First Name</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" class="form-control" id="firstName" name="firstName" placeholder="Enter your first name" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="lastName">Last Name</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Enter your last name" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Email</label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="phone">Contact Number</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-phone input-icon"></i>
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="09XXXXXXXXX" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="username">Username</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-user-circle input-icon"></i>
                                    <input type="text" class="form-control" id="username" name="username" placeholder="Choose a username" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Create a password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <button type="button" class="btn-next" onclick="nextStep(1)">Next</button>
                    </div>

                    <div class="form-step" id="step2">
                        <div class="form-group">
                            <label class="form-label" for="country">Country</label>
                            <div class="input-wrapper">
                                <i class="fas fa-globe input-icon"></i>
                                <input type="text" class="form-control" id="country" name="country" value="Philippines" readonly>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="province">Province</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-map-marker-alt input-icon"></i>
                                    <input type="text" class="form-control" id="province" name="province" placeholder="Enter your province" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="city">City</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-city input-icon"></i>
                                    <input type="text" class="form-control" id="city" name="city" placeholder="Enter your city" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="barangay">Barangay (Optional)</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-home input-icon"></i>
                                    <input type="text" class="form-control" id="barangay" name="barangay" placeholder="Enter your barangay">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="street">Street (Optional)</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-road input-icon"></i>
                                    <input type="text" class="form-control" id="street" name="street" placeholder="Enter your street">
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn-next" onclick="prevStep(2)">Previous</button>
                        <button type="button" class="btn-next" onclick="nextStep(2)">Next</button>
                    </div>

                    <div class="form-step" id="step3">
                        <div class="form-group">
                            <label class="form-label" for="licenseNumber">License Number</label>
                            <div class="input-wrapper">
                                <i class="fas fa-id-card input-icon"></i>
                                <input type="text" class="form-control" id="licenseNumber" name="licenseNumber" placeholder="e.g., D01-12-345678" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="vehicleType">Vehicle Type</label>
                            <div class="input-wrapper">
                                <i class="fas fa-car input-icon"></i>
                                <select class="form-control" id="vehicleType" name="vehicleType" required>
                                    <option value="">Select Vehicle Type</option>
                                    <option value="tricycle">Tricycle</option>
                                    <option value="motorcycle">Motorcycle</option>
                                    <option value="car">Car</option>
                                    <option value="van">Van</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="plateNumber">Plate Number</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-hashtag input-icon"></i>
                                    <input type="text" class="form-control" id="plateNumber" name="plateNumber" placeholder="e.g., ABC-123" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="vehicleModel">Vehicle Model</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-car-side input-icon"></i>
                                    <input type="text" class="form-control" id="vehicleModel" name="vehicleModel" placeholder="e.g., Toyota Vios" required>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn-next" onclick="prevStep(3)">Previous</button>
                        <button type="submit" class="btn-signup">Sign Up</button>
                    </div>
                </form>

                <div id="message"></div>
                <div class="login-link">
                    Already have an account? <a href="index.php">Login here</a>
                </div>
            </div>
        </div>
        <div class="right-section">
            <div class="pet-images">
                <img src="assets/images/user/LOGO1.png" alt="PASADA Logo" class="pet-image">
            </div>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling.querySelector('i');
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function nextStep(currentStep) {
            document.getElementById('step' + currentStep).classList.remove('active');
            document.getElementById('step' + (currentStep + 1)).classList.add('active');
            updateProgress(currentStep + 1);
        }

        function prevStep(currentStep) {
            document.getElementById('step' + currentStep).classList.remove('active');
            document.getElementById('step' + (currentStep - 1)).classList.add('active');
            updateProgress(currentStep - 1);
        }

        function updateProgress(step) {
            const dots = document.querySelectorAll('.progress-dot');
            dots.forEach((dot, index) => {
                if (index < step) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        }

        $(document).ready(function() {
            $('#driverSignupForm').on('submit', function(e) {
                e.preventDefault();

                var formData = {
                    firstName: $('#firstName').val(),
                    lastName: $('#lastName').val(),
                    email: $('#email').val(),
                    contactNumber: $('#phone').val(),
                    phone: $('#phone').val(),
                    username: $('#username').val(),
                    password: $('#password').val(),
                    country: $('#country').val(),
                    province: $('#province').val(),
                    city: $('#city').val(),
                    barangay: $('#barangay').val(),
                    street: $('#street').val(),
                    licenseNumber: $('#licenseNumber').val(),
                    vehicleType: $('#vehicleType').val(),
                    plateNumber: $('#plateNumber').val(),
                    vehicleModel: $('#vehicleModel').val(),
                    user_type: 'driver'
                };

                $.ajax({
                    url: 'model/signup.php',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(formData),
                    success: function(response) {
                        if (response.success) {
                            $('#message').html('<div class="alert alert-success">' + response.message + '</div>');
                            setTimeout(function() {
                                window.location.href = 'index.php';
                            }, 2000);
                        } else {
                            $('#message').html('<div class="alert alert-danger">' + response.message + '</div>');
                        }
                    },
                    error: function() {
                        $('#message').html('<div class="alert alert-danger">An error occurred. Please try again.</div>');
                    }
                });
            });
        });
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>

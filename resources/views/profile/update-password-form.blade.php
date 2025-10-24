<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Password - Bootstrap</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .password-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(120deg, #4e54c8, #8f94fb);
            color: white;
            font-weight: 600;
            border-bottom: none;
            padding: 1.2rem 1.5rem;
        }
        .card-body {
            padding: 2rem;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #495057;
        }
        .input-group {
            margin-bottom: 1.5rem;
        }
        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            border: 1px solid #ced4da;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #4e54c8;
            box-shadow: 0 0 0 0.25rem rgba(78, 84, 200, 0.25);
        }
        .input-group-text {
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
            border-right: none;
            border-radius: 0.5rem 0 0 0.5rem;
        }
        .password-toggle {
            cursor: pointer;
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
            border-left: none;
            border-radius: 0 0.5rem 0.5rem 0;
        }
        .btn-primary {
            background: linear-gradient(120deg, #4e54c8, #8f94fb);
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            border-radius: 0.5rem;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(78, 84, 200, 0.3);
        }
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
            border-radius: 0.5rem;
            padding: 0.75rem 1.25rem;
            display: inline-flex;
            align-items: center;
        }
        .password-strength {
            height: 5px;
            margin-top: 0.5rem;
            border-radius: 5px;
            background-color: #e9ecef;
        }
        .password-strength-bar {
            height: 100%;
            border-radius: 5px;
            width: 0;
            transition: width 0.3s;
        }
        .password-requirements {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 0.5rem;
        }
        .requirement {
            margin-bottom: 0.25rem;
        }
        .requirement.met {
            color: #198754;
        }
        .requirement.unmet {
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card password-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-shield-lock me-2"></i>Update Password
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Success Message -->
                        <div class="alert alert-success d-none" id="successMessage">
                            <i class="bi bi-check-circle-fill me-2"></i>Saved.
                        </div>

                        <!-- Current Password -->
                        <div class="mb-4">
                            <label for="current_password" class="form-label">Current Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-key"></i>
                                </span>
                                <input type="password" class="form-control" id="current_password" 
                                       placeholder="Enter your current password" autocomplete="current-password">
                                <span class="input-group-text password-toggle" onclick="togglePassword('current_password')">
                                    <i class="bi bi-eye"></i>
                                </span>
                            </div>
                            <div class="invalid-feedback" id="current_password_error"></div>
                        </div>

                        <!-- New Password -->
                        <div class="mb-4">
                            <label for="password" class="form-label">New Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" class="form-control" id="password" 
                                       placeholder="Create a new password" autocomplete="new-password"
                                       oninput="checkPasswordStrength()">
                                <span class="input-group-text password-toggle" onclick="togglePassword('password')">
                                    <i class="bi bi-eye"></i>
                                </span>
                            </div>
                            <div class="password-strength">
                                <div class="password-strength-bar" id="passwordStrengthBar"></div>
                            </div>
                            <div class="password-requirements">
                                <div class="requirement unmet" id="lengthReq">
                                    <i class="bi bi-circle me-1"></i>At least 8 characters
                                </div>
                                <div class="requirement unmet" id="upperReq">
                                    <i class="bi bi-circle me-1"></i>One uppercase letter
                                </div>
                                <div class="requirement unmet" id="lowerReq">
                                    <i class="bi bi-circle me-1"></i>One lowercase letter
                                </div>
                                <div class="requirement unmet" id="numberReq">
                                    <i class="bi bi-circle me-1"></i>One number
                                </div>
                            </div>
                            <div class="invalid-feedback" id="password_error"></div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input type="password" class="form-control" id="password_confirmation" 
                                       placeholder="Confirm your new password" autocomplete="new-password"
                                       oninput="checkPasswordMatch()">
                                <span class="input-group-text password-toggle" onclick="togglePassword('password_confirmation')">
                                    <i class="bi bi-eye"></i>
                                </span>
                            </div>
                            <div class="invalid-feedback" id="password_confirmation_error"></div>
                            <div class="valid-feedback d-none" id="passwordMatchSuccess">Passwords match!</div>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex justify-content-end align-items-center mt-4">
                            <div class="me-3" id="actionMessage"></div>
                            <button type="button" class="btn btn-primary" onclick="submitForm()">
                                <i class="bi bi-check-lg me-1"></i>Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <script>
        // Toggle password visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const toggleIcon = input.parentElement.querySelector('.password-toggle i');
            
            if (input.type === 'password') {
                input.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }

        // Check password strength
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBar = document.getElementById('passwordStrengthBar');
            let strength = 0;
            
            // Check password requirements
            const hasMinLength = password.length >= 8;
            const hasUpperCase = /[A-Z]/.test(password);
            const hasLowerCase = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            
            // Update requirement indicators
            document.getElementById('lengthReq').className = hasMinLength ? 
                'requirement met' : 'requirement unmet';
            document.getElementById('lengthReq').innerHTML = hasMinLength ? 
                '<i class="bi bi-check-circle-fill me-1"></i>At least 8 characters' : 
                '<i class="bi bi-circle me-1"></i>At least 8 characters';
                
            document.getElementById('upperReq').className = hasUpperCase ? 
                'requirement met' : 'requirement unmet';
            document.getElementById('upperReq').innerHTML = hasUpperCase ? 
                '<i class="bi bi-check-circle-fill me-1"></i>One uppercase letter' : 
                '<i class="bi bi-circle me-1"></i>One uppercase letter';
                
            document.getElementById('lowerReq').className = hasLowerCase ? 
                'requirement met' : 'requirement unmet';
            document.getElementById('lowerReq').innerHTML = hasLowerCase ? 
                '<i class="bi bi-check-circle-fill me-1"></i>One lowercase letter' : 
                '<i class="bi bi-circle me-1"></i>One lowercase letter';
                
            document.getElementById('numberReq').className = hasNumber ? 
                'requirement met' : 'requirement unmet';
            document.getElementById('numberReq').innerHTML = hasNumber ? 
                '<i class="bi bi-check-circle-fill me-1"></i>One number' : 
                '<i class="bi bi-circle me-1"></i>One number';
            
            // Calculate strength
            if (hasMinLength) strength += 25;
            if (hasUpperCase) strength += 25;
            if (hasLowerCase) strength += 25;
            if (hasNumber) strength += 25;
            
            // Update strength bar
            strengthBar.style.width = strength + '%';
            
            // Set color based on strength
            if (strength < 50) {
                strengthBar.style.backgroundColor = '#dc3545'; // Red
            } else if (strength < 100) {
                strengthBar.style.backgroundColor = '#ffc107'; // Yellow
            } else {
                strengthBar.style.backgroundColor = '#198754'; // Green
            }
        }

        // Check if passwords match
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const matchSuccess = document.getElementById('passwordMatchSuccess');
            
            if (confirmPassword.length > 0) {
                if (password === confirmPassword) {
                    matchSuccess.classList.remove('d-none');
                    document.getElementById('password_confirmation').classList.remove('is-invalid');
                    document.getElementById('password_confirmation').classList.add('is-valid');
                } else {
                    matchSuccess.classList.add('d-none');
                    document.getElementById('password_confirmation').classList.add('is-invalid');
                    document.getElementById('password_confirmation').classList.remove('is-valid');
                }
            } else {
                matchSuccess.classList.add('d-none');
                document.getElementById('password_confirmation').classList.remove('is-invalid');
                document.getElementById('password_confirmation').classList.remove('is-valid');
            }
        }

        // Submit form
        function submitForm() {
            const currentPassword = document.getElementById('current_password').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            let isValid = true;
            
            // Reset error messages
            document.getElementById('current_password_error').textContent = '';
            document.getElementById('password_error').textContent = '';
            document.getElementById('password_confirmation_error').textContent = '';
            document.getElementById('current_password').classList.remove('is-invalid');
            document.getElementById('password').classList.remove('is-invalid');
            document.getElementById('password_confirmation').classList.remove('is-invalid');
            
            // Validate current password
            if (!currentPassword) {
                document.getElementById('current_password_error').textContent = 'Current password is required.';
                document.getElementById('current_password').classList.add('is-invalid');
                isValid = false;
            }
            
            // Validate new password
            if (!password) {
                document.getElementById('password_error').textContent = 'New password is required.';
                document.getElementById('password').classList.add('is-invalid');
                isValid = false;
            } else if (password.length < 8) {
                document.getElementById('password_error').textContent = 'Password must be at least 8 characters.';
                document.getElementById('password').classList.add('is-invalid');
                isValid = false;
            }
            
            // Validate password confirmation
            if (!confirmPassword) {
                document.getElementById('password_confirmation_error').textContent = 'Please confirm your password.';
                document.getElementById('password_confirmation').classList.add('is-invalid');
                isValid = false;
            } else if (password !== confirmPassword) {
                document.getElementById('password_confirmation_error').textContent = 'Passwords do not match.';
                document.getElementById('password_confirmation').classList.add('is-invalid');
                isValid = false;
            }
            
            // If form is valid, show success message
            if (isValid) {
                const successMessage = document.getElementById('successMessage');
                successMessage.classList.remove('d-none');
                
                // Simulate saving
                setTimeout(() => {
                    successMessage.classList.add('d-none');
                }, 3000);
                
                // Reset form
                document.getElementById('current_password').value = '';
                document.getElementById('password').value = '';
                document.getElementById('password_confirmation').value = '';
                document.getElementById('passwordStrengthBar').style.width = '0';
                
                // Reset requirement indicators
                const requirements = document.querySelectorAll('.requirement');
                requirements.forEach(req => {
                    req.className = 'requirement unmet';
                    req.innerHTML = req.innerHTML.replace('check-circle-fill', 'circle');
                });
            }
        }
    </script>
</body>
</html>
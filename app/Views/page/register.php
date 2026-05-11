<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - SNOBA HRIS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 500px;
        }

        .register-card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 2rem;
        }

        .logo h1 {
            color: #333;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .logo p {
            color: #666;
            font-size: 0.9rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .form-label.required::after {
            content: " *";
            color: #dc3545;
        }

        .input-group {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 15px 45px 15px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-control:focus {
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .btn-register {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .divider {
            margin: 25px 0;
            position: relative;
            text-align: center;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e1e5e9;
        }

        .divider span {
            background: white;
            padding: 0 15px;
            color: #666;
            font-size: 0.9rem;
        }

        .footer-links {
            margin-top: 25px;
            text-align: center;
        }

        .footer-links a {
            color: #667eea;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            padding: 5px;
        }

        .terms {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .terms-content {
            max-height: 150px;
            overflow-y: auto;
            padding: 10px;
            background: white;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 0.8rem;
            color: #666;
            line-height: 1.4;
        }

        .form-check {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 15px;
        }

        .form-check-input {
            margin-top: 3px;
        }

        .form-check-label {
            font-size: 0.85rem;
            color: #333;
            line-height: 1.4;
        }

        .form-check-label a {
            color: #667eea;
            text-decoration: none;
        }

        .form-check-label a:hover {
            text-decoration: underline;
        }

        .loading {
            display: none;
        }

        .loading.active {
            display: inline-block;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .company-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .company-info h4 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .register-card {
                padding: 30px 20px;
            }
        }

        .package-select {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }

        .package-option {
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .package-option:hover {
            border-color: #667eea;
        }

        .package-option.selected {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.05);
        }

        .package-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .package-price {
            color: #667eea;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .package-period {
            color: #666;
            font-size: 0.8rem;
        }
    </style>
</head>

<body>
    <div class="register-container">
        <div class="register-card">
            <!-- Logo & Header -->
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h1>Daftar SNOBA HRIS</h1>
                <p>Buat akun baru untuk mengelola SDM perusahaan Anda</p>
            </div>

            <!-- Error/Success Messages -->
            <div class="alert alert-error" id="errorMessage" style="display: none;">
                <i class="fas fa-exclamation-circle"></i>
                <span id="errorText">Terjadi kesalahan. Silakan coba lagi.</span>
            </div>

            <div class="alert alert-success" id="successMessage" style="display: none;">
                <i class="fas fa-check-circle"></i>
                <span id="successText">Pendaftaran berhasil! Mengarahkan...</span>
            </div>

            <!-- Registration Form -->
            <form id="registerForm">
                <!-- Personal Information -->
                <h3 style="color: #333; margin-bottom: 20px; font-size: 1.2rem;">Informasi Pribadi</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label required">Nama Depan</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="firstName" name="firstName" placeholder="Nama depan" required>
                            <div class="input-icon">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label required">Nama Belakang</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Nama belakang" required>
                            <div class="input-icon">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label required">Email</label>
                    <div class="input-group">
                        <input type="email" class="form-control" id="email" name="email" placeholder="email@perusahaan.com" required>
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label required">Telepon</label>
                    <div class="input-group">
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="+62 812-3456-7890" required>
                        <div class="input-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                    </div>
                </div>

                <!-- Company Information -->
                <h3 style="color: #333; margin: 30px 0 20px 0; font-size: 1.2rem;">Informasi Perusahaan</h3>

                <div class="form-group">
                    <label class="form-label required">Nama Perusahaan</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="company" name="company" placeholder="PT. Contoh Indonesia" required>
                        <div class="input-icon">
                            <i class="fas fa-building"></i>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label required">Jabatan</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="position" name="position" placeholder="HR Manager" required>
                        <div class="input-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                    </div>
                </div>

                <h3 style="color: #333; margin: 30px 0 20px 0; font-size: 1.2rem;">Keamanan Akun</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label required">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 8 karakter" required>
                            <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                <i class="fas fa-eye" id="passwordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label required">Konfirmasi Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Ulangi password" required>
                            <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                                <i class="fas fa-eye" id="confirmPasswordIcon"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Terms & Conditions -->
                <div class="terms">
                    <h4>Syarat & Ketentuan</h4>
                    <div class="terms-content">
                        <p>Dengan mendaftar akun SNOBA HRIS, Anda menyetujui:</p>
                        <ul style="margin: 10px 0 10px 20px;">
                            <li>Menyediakan informasi yang akurat dan valid</li>
                            <li>Menjaga kerahasiaan data login Anda</li>
                            <li>Menggunakan sistem sesuai dengan peraturan yang berlaku</li>
                            <li>Bertanggung jawab atas semua aktivitas yang terjadi di akun Anda</li>
                            <li>Menyetujui pemrosesan data sesuai dengan kebijakan privasi kami</li>
                        </ul>
                        <p>Kami berhak menangguhkan akun yang melanggar ketentuan penggunaan.</p>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="agreeTerms" name="agreeTerms" required>
                        <label class="form-check-label" for="agreeTerms">
                            Saya menyetujui <a href="#terms">Syarat & Ketentuan</a> dan
                            <a href="#privacy">Kebijakan Privasi</a> SNOBA HRIS
                        </label>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="newsletter" name="newsletter">
                        <label class="form-check-label" for="newsletter">
                            Saya ingin menerima informasi dan penawaran terbaru via email
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-register" id="registerButton">
                    <i class="fas fa-user-plus"></i>
                    <span>Daftar Sekarang</span>
                    <i class="fas fa-spinner loading" id="loadingIcon"></i>
                </button>
            </form>

            <!-- Footer Links -->
            <div class="footer-links">
                <p>Sudah punya akun? <a href="login">Login di sini</a></p>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const passwordIcon = document.getElementById(fieldId + 'Icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                passwordIcon.className = 'fas fa-eye';
            }
        }

        // Package selection
        document.querySelectorAll('.package-option').forEach(option => {
            option.addEventListener('click', function() {
                // Remove selected class from all options
                document.querySelectorAll('.package-option').forEach(opt => {
                    opt.classList.remove('selected');
                });

                // Add selected class to clicked option
                this.classList.add('selected');

                // Update hidden input value
                document.getElementById('selectedPackage').value = this.getAttribute('data-package');
            });
        });

        // Form validation and submission
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const registerButton = document.getElementById('registerButton');
            const loadingIcon = document.getElementById('loadingIcon');
            const errorMessage = document.getElementById('errorMessage');
            const successMessage = document.getElementById('successMessage');

            // Basic validation
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const selectedPackage = document.getElementById('selectedPackage').value;

            if (password !== confirmPassword) {
                showError('Password dan konfirmasi password tidak cocok');
                return;
            }

            if (password.length < 8) {
                showError('Password harus minimal 8 karakter');
                return;
            }

            if (!selectedPackage) {
                showError('Silakan pilih paket berlangganan');
                return;
            }

            // Show loading state
            registerButton.disabled = true;
            loadingIcon.classList.add('active');
            errorMessage.style.display = 'none';

            // Simulate API call (replace with actual backend call)
            setTimeout(() => {
                // Simulate successful registration
                successMessage.style.display = 'block';
                successMessage.textContent = 'Pendaftaran berhasil! Mengarahkan ke halaman login...';

                // Simulate redirect
                setTimeout(() => {
                    alert('Pendaftaran berhasil! Backend akan diintegrasikan nanti.');
                    // window.location.href = 'login.php';
                }, 2000);

            }, 2000);
        });

        function showError(message) {
            const errorMessage = document.getElementById('errorMessage');
            const errorText = document.getElementById('errorText');

            errorText.textContent = message;
            errorMessage.style.display = 'block';

            // Scroll to error message
            errorMessage.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        // Auto-select package based on employee count
        document.getElementById('employeeCount').addEventListener('change', function() {
            const employeeCount = this.value;
            let recommendedPackage = 'dasar';

            if (employeeCount === '51-200') {
                recommendedPackage = 'profesional';
            } else if (employeeCount === '201-500' || employeeCount === '500+') {
                recommendedPackage = 'enterprise';
            }

            // Auto-select the recommended package
            const packageOption = document.querySelector(`.package-option[data-package="${recommendedPackage}"]`);
            if (packageOption) {
                packageOption.click();
            }
        });

        // Real-time password strength check
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthIndicator = document.getElementById('passwordStrength');

            if (!strengthIndicator) {
                // Create strength indicator if it doesn't exist
                const strengthDiv = document.createElement('div');
                strengthDiv.id = 'passwordStrength';
                strengthDiv.style.marginTop = '5px';
                strengthDiv.style.fontSize = '0.8rem';
                this.parentNode.appendChild(strengthDiv);
            }

            const strength = checkPasswordStrength(password);
            const strengthElement = document.getElementById('passwordStrength');

            if (strengthElement) {
                strengthElement.textContent = strength.text;
                strengthElement.style.color = strength.color;
            }
        });

        function checkPasswordStrength(password) {
            let strength = 0;

            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;

            switch (strength) {
                case 0:
                case 1:
                    return {
                        text: 'Password lemah', color: '#dc3545'
                    };
                case 2:
                    return {
                        text: 'Password cukup', color: '#fd7e14'
                    };
                case 3:
                    return {
                        text: 'Password kuat', color: '#20c997'
                    };
                case 4:
                    return {
                        text: 'Password sangat kuat', color: '#198754'
                    };
                default:
                    return {
                        text: '', color: '#666'
                    };
            }
        }
    </script>
</body>

</html>
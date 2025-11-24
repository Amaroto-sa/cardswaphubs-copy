<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CardSwapHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
            --dark: #0f172a;
            --light: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(124, 58, 237, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(236, 72, 153, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(124, 58, 237, 0.05) 0%, transparent 50%);
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .gradient-text {
            background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
        }

        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .glow {
            box-shadow: 0 0 20px rgba(124, 58, 237, 0.5);
        }

        .shine-effect {
            position: relative;
            overflow: hidden;
        }

        .shine-effect::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .shine-effect:hover::before {
            left: 100%;
        }

        .floating {
            animation: floating 6s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translate(0, 0px); }
            50% { transform: translate(0, -15px); }
            100% { transform: translate(0, 0px); }
        }

        .input-focus:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
        }

        .password-strength {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="p-4">
    <!-- Floating background elements -->
    <div class="absolute -top-10 -left-10 w-64 h-40 bg-white/5 rounded-2xl transform rotate-6 floating" style="animation-delay: 0s;"></div>
    <div class="absolute -bottom-10 -right-10 w-64 h-40 bg-purple-500/10 rounded-2xl transform -rotate-6 floating" style="animation-delay: 1s;"></div>
    
    <!-- Main register container -->
    <div class="glass-effect rounded-2xl shadow-2xl overflow-hidden w-full max-w-md z-10 card-hover">
        <!-- Header section with gradient -->
        <div class="gradient-bg text-white p-8 text-center">
            <div class="flex justify-center items-center mb-4">
                <div class="w-12 h-12 rounded-lg bg-white/20 flex items-center justify-center text-white font-bold text-xl mr-3">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <span class="text-3xl font-black">CardSwap<span class="text-purple-200">Hub</span></span>
            </div>
            <h1 class="text-2xl font-bold">Join CardSwapHub</h1>
            <p class="text-purple-100 mt-2">Create your account to start trading</p>
        </div>
        
        <!-- Form section -->
        <div class="bg-white p-8">
            <form id="registerForm" class="space-y-6">
                <!-- Messages -->
                <div id="errorMessage" class="hidden bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm"></div>
                <div id="successMessage" class="hidden bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm"></div>
                
                <!-- Name fields -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-2" for="first_name">
                            <i class="fas fa-user text-purple-500 mr-2"></i>First Name
                        </label>
                        <div class="relative">
                            <input type="text" id="first_name" name="first_name" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-300"
                                placeholder="John">
                        </div>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-2" for="last_name">
                            Last Name
                        </label>
                        <div class="relative">
                            <input type="text" id="last_name" name="last_name" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-300"
                                placeholder="Doe">
                        </div>
                    </div>
                </div>
                
                <!-- Email field -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="email">
                        <i class="fas fa-envelope text-purple-500 mr-2"></i>Email Address
                    </label>
                    <div class="relative">
                        <input type="email" id="email" name="email" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-300 pl-10"
                            placeholder="Enter your email">
                        <div class="absolute left-3 top-3.5 text-gray-400">
                            <i class="fas fa-at"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Password field -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="password">
                        <i class="fas fa-lock text-purple-500 mr-2"></i>Password
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required minlength="8"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-300 pl-10"
                            placeholder="Create a password">
                        <div class="absolute left-3 top-3.5 text-gray-400">
                            <i class="fas fa-key"></i>
                        </div>
                    </div>
                    <div class="mt-2">
                        <div class="flex space-x-1 mb-1">
                            <div id="strength-1" class="password-strength flex-1 bg-gray-200"></div>
                            <div id="strength-2" class="password-strength flex-1 bg-gray-200"></div>
                            <div id="strength-3" class="password-strength flex-1 bg-gray-200"></div>
                            <div id="strength-4" class="password-strength flex-1 bg-gray-200"></div>
                        </div>
                        <p class="text-xs text-gray-500">Minimum 8 characters with uppercase, lowercase, number, and symbol</p>
                    </div>
                </div>
                
                <!-- Confirm Password field -->
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="confirm_password">
                        <i class="fas fa-lock text-purple-500 mr-2"></i>Confirm Password
                    </label>
                    <div class="relative">
                        <input type="password" id="confirm_password" name="confirm_password" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-300 pl-10"
                            placeholder="Confirm your password">
                        <div class="absolute left-3 top-3.5 text-gray-400">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div id="passwordMatch" class="hidden text-xs text-green-600 mt-1">
                        <i class="fas fa-check mr-1"></i> Passwords match
                    </div>
                    <div id="passwordMismatch" class="hidden text-xs text-red-600 mt-1">
                        <i class="fas fa-times mr-1"></i> Passwords do not match
                    </div>
                </div>
                
                <!-- Referral Code field -->
                <?php if (isset($_GET['ref'])): ?>
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-2" for="referral_code">
                            <i class="fas fa-user-friends text-purple-500 mr-2"></i>Referral Code
                        </label>
                        <div class="relative">
                            <input type="text" id="referral_code" name="referral_code" value="<?php echo htmlspecialchars($_GET['ref']); ?>" readonly
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 pl-10">
                            <div class="absolute left-3 top-3.5 text-gray-400">
                                <i class="fas fa-gift"></i>
                            </div>
                        </div>
                        <p class="text-xs text-green-600 mt-1">
                            <i class="fas fa-badge-check mr-1"></i> Referral code applied
                        </p>
                    </div>
                <?php else: ?>
                    <div>
                        <label class="block text-gray-700 text-sm font-semibold mb-2" for="referral_code">
                            <i class="fas fa-user-friends text-purple-500 mr-2"></i>Referral Code (Optional)
                        </label>
                        <div class="relative">
                            <input type="text" id="referral_code" name="referral_code"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-300 pl-10"
                                placeholder="Enter referral code if you have one">
                            <div class="absolute left-3 top-3.5 text-gray-400">
                                <i class="fas fa-gift"></i>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Submit button -->
                <button type="submit" class="w-full gradient-bg text-white py-3 px-4 rounded-lg font-semibold transition-all duration-300 transform hover:scale-[1.02] glow shine-effect">
                    <i class="fas fa-user-plus mr-2"></i> Create Account
                </button>
            </form>
            
            <!-- Footer -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                <p class="text-gray-600 text-sm">
                    Already have an account? 
                    <a href="login.php" class="text-purple-600 hover:text-purple-800 font-semibold transition-colors">
                        Sign in here
                    </a>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Security badges -->
    <div class="absolute bottom-6 left-0 right-0 flex justify-center space-x-6 text-white/70 text-sm">
        <div class="flex items-center">
            <i class="fas fa-shield-alt text-green-400 mr-2"></i>
            <span>Bank-Level Security</span>
        </div>
        <div class="flex items-center">
            <i class="fas fa-lock text-green-400 mr-2"></i>
            <span>Encrypted Connection</span>
        </div>
    </div>

    <script>
        // Your original registration script - completely unchanged
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                document.getElementById('errorMessage').textContent = 'Passwords do not match';
                document.getElementById('errorMessage').classList.remove('hidden');
                return;
            }
            
            const formData = {
                first_name: document.getElementById('first_name').value,
                last_name: document.getElementById('last_name').value,
                email: document.getElementById('email').value,
                password: password,
                referral_code: document.getElementById('referral_code')?.value || ''
            };
            
            const errorDiv = document.getElementById('errorMessage');
            const successDiv = document.getElementById('successMessage');
            
            errorDiv.classList.add('hidden');
            successDiv.classList.add('hidden');
            
            try {
                const response = await fetch('/cardswaphubs/api/auth/register.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });
                
                const data = await response.json();
                
                if (data.success) {
                    successDiv.textContent = data.message;
                    successDiv.classList.remove('hidden');
                    setTimeout(() => {
                        window.location.href = '/cardswaphubs/login.php';
                    }, 2000);
                } else {
                    errorDiv.textContent = data.message;
                    errorDiv.classList.remove('hidden');
                }
            } catch (error) {
                errorDiv.textContent = 'An error occurred. Please try again.';
                errorDiv.classList.remove('hidden');
            }
        });

        // Enhanced password validation UI
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBars = [
                document.getElementById('strength-1'),
                document.getElementById('strength-2'),
                document.getElementById('strength-3'),
                document.getElementById('strength-4')
            ];
            
            // Reset bars
            strengthBars.forEach(bar => {
                bar.className = 'password-strength flex-1 bg-gray-200';
            });
            
            // Calculate strength
            let strength = 0;
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            // Update bars
            for (let i = 0; i < strength; i++) {
                if (strength === 1) {
                    strengthBars[i].classList.add('bg-red-500');
                } else if (strength === 2) {
                    strengthBars[i].classList.add('bg-orange-500');
                } else if (strength === 3) {
                    strengthBars[i].classList.add('bg-yellow-500');
                } else if (strength === 4) {
                    strengthBars[i].classList.add('bg-green-500');
                }
            }
        });

        // Password match validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            const matchDiv = document.getElementById('passwordMatch');
            const mismatchDiv = document.getElementById('passwordMismatch');
            
            if (confirmPassword === '') {
                matchDiv.classList.add('hidden');
                mismatchDiv.classList.add('hidden');
                return;
            }
            
            if (password === confirmPassword) {
                matchDiv.classList.remove('hidden');
                mismatchDiv.classList.add('hidden');
            } else {
                matchDiv.classList.add('hidden');
                mismatchDiv.classList.remove('hidden');
            }
        });

        // Add subtle animations to form elements
        document.addEventListener('DOMContentLoaded', () => {
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('focus', () => {
                    input.parentElement.classList.add('ring-2', 'ring-purple-200');
                });
                input.addEventListener('blur', () => {
                    input.parentElement.classList.remove('ring-2', 'ring-purple-200');
                });
            });
        });
    </script>
</body>
</html>
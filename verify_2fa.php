<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Redirect if user is already logged in
if ($auth->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

// Redirect if not in 2FA process
if (!$auth->isAwaitingTwoFA()) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';
$resent = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['resend_code'])) {
        if ($auth->resend2FA()) {
            $success = "A new verification code has been sent to your email address.";
            $resent = true;
        } else {
            $error = "Failed to resend verification code. Please try again.";
        }
    } else {
        $code = $_POST['code'] ?? '';

        if (empty($code)) {
            $error = "Please enter the verification code.";
        } elseif (strlen($code) != 6 || !is_numeric($code)) {
            $error = "Please enter a valid 6-digit verification code.";
        } else {
            if ($auth->verify2FA($code)) {
                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid or expired verification code. Please try again or request a new code.";
            }
        }
    }
}

$userEmail = $_SESSION['temp_user_email'] ?? '';
$userName = $_SESSION['temp_user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication - NEXT GEN MMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        .digit-input {
            width: 50px;
            height: 50px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            margin: 0 5px;
        }
        .digit-input:focus {
            border-color: #dc2626;
            outline: none;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }
        .pulse {
            animation: pulse 2s infinite;
        }
    </style>
</head>
<body class="font-poppins bg-gradient-to-br from-red-500 to-blue-600 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="p-8">
            <div class="text-center mb-8">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 bg-red-500 rounded-xl flex items-center justify-center text-white text-2xl">
                        🛡️
                    </div>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Enter the verification code sent to your email</h2>
              
            </div>

           

            <!-- Error message -->
            <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <!-- Success message -->
            <?php if ($success): ?>
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo htmlspecialchars($success); ?>
            </div>
            <?php endif; ?>

            <!-- Verification form -->
            <form method="POST" action="" id="verifyForm">
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3 text-center">
                            Enter 6-digit verification code
                        </label>
                        <div class="flex justify-center">
                            <input type="text" 
                                   name="code" 
                                   id="codeInput"
                                   class="w-48 h-12 text-center text-2xl font-bold border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 tracking-widest"
                                   placeholder="000000"
                                   maxlength="6"
                                   pattern="[0-9]{6}"
                                   required
                                   autocomplete="off">
                        </div>
                        
                    </div>
                    
                    <button type="submit" 
                            name="verify_code"
                            class="w-full bg-red-500 text-white py-3 px-4 rounded-lg font-semibold hover:bg-red-600 transition-colors focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        <i class="fas fa-shield-alt mr-2"></i>
                        Verify & Login
                    </button>
                </div>
            </form>
            
            <!-- Resend code section -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="text-center">
                    <p class="text-gray-600 mb-4">Didn't receive the code?</p>
                    <form method="POST" action="" style="display: inline;">
                        <button type="submit" 
                                name="resend_code"
                                class="text-red-500 font-semibold hover:text-red-600 transition-colors text-sm">
                            <i class="fas fa-redo mr-1"></i>
                            Resend Code
                        </button>
                    </form>
                </div>
            </div>

            <!-- Back to login -->
            <div class="mt-6 text-center">
                <a href="login.php" class="text-gray-500 font-medium hover:text-gray-700 transition-colors text-sm">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back to Login
                </a>
            </div>

           

    <script>
        // Auto-focus on code input
        document.getElementById('codeInput').focus();
        
        // Auto-submit form when 6 digits are entered
        document.getElementById('codeInput').addEventListener('input', function(e) {
            const value = e.target.value.replace(/\D/g, ''); // Remove non-digits
            e.target.value = value;
            
            if (value.length === 6) {
                // Small delay to show the complete code before submitting
                setTimeout(function() {
                    document.getElementById('verifyForm').submit();
                }, 100);
            }
        });
        
        // Only allow numbers
        document.getElementById('codeInput').addEventListener('keypress', function(e) {
            if (!/\d/.test(e.key) && !['Backspace', 'Delete', 'Tab', 'Escape', 'Enter'].includes(e.key)) {
                e.preventDefault();
            }
        });

        // Auto-dismiss success message after resend
        <?php if ($resent): ?>
        setTimeout(function() {
            const successDiv = document.querySelector('.bg-green-50');
            if (successDiv) {
                successDiv.style.transition = 'opacity 0.5s';
                successDiv.style.opacity = '0';
                setTimeout(function() {
                    successDiv.remove();
                }, 500);
            }
        }, 3000);
        <?php endif; ?>
    </script>
</body>
</html>
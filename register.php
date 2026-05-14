<?php
// patient/register.php
include('../config.php');
session_start();
$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    $age = intval($_POST['age']);
    $gender = $_POST['gender'];
    $contact = $_POST['contact'];

    // check existing
    $stmt = $conn->prepare("SELECT id FROM patients WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows>0){
        $message = "Email already registered.";
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $ins = $conn->prepare("INSERT INTO patients (name,email,password,age,gender,contact) VALUES (?,?,?,?,?,?)");
        $ins->bind_param("sssiss",$name,$email,$hash,$age,$gender,$contact);
        if($ins->execute()){
            $message = "Registration successful. <a href='login.php'>Login</a>";
        } else {
            $message = "Error: " . $conn->error;
        }
        $ins->close();
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration | MediTrack Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #2563eb;
            --primary-dark: #1e40af;
            --primary-light: #dbeafe;
            --secondary-teal: #0d9488;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --white: #ffffff;
            --bg-light: #f8fafc;
            --border-light: #e2e8f0;
            --success: #10b981;
            --error: #ef4444;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: var(--white);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            width: 100%;
            max-width: 480px;
            padding: 40px;
            border: 1px solid var(--border-light);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .logo-icon {
            font-size: 2.2rem;
            color: var(--primary-blue);
        }

        .logo-text h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .logo-text p {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-top: 2px;
        }

        h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .subtitle {
            color: var(--text-light);
            text-align: center;
            margin-bottom: 30px;
        }

        .notice {
            background: var(--primary-light);
            color: var(--primary-dark);
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-blue);
            font-size: 0.9rem;
        }

        .notice.success {
            background: #d1fae5;
            color: #065f46;
            border-left-color: var(--success);
        }

        .notice.error {
            background: #fee2e2;
            color: #991b1b;
            border-left-color: var(--error);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .field {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--border-light);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--white);
        }

        .field:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .field.small {
            width: calc(50% - 8px);
        }

        .row {
            display: flex;
            gap: 16px;
        }

        select.field {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: var(--primary-blue);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: var(--text-light);
        }

        .footer a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
        }

        .input-icon .field {
            padding-left: 45px;
        }

        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
        }

        @media (max-width: 480px) {
            .container {
                padding: 30px 20px;
            }
            
            .row {
                flex-direction: column;
                gap: 0;
            }
            
            .field.small {
                width: 100%;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-heartbeat logo-icon"></i>
                <div class="logo-text">
                    <h1>MediTrack Pro</h1>
                    <p>Patient Registration</p>
                </div>
            </div>
        </div>

        <?php if(isset($message) && $message): ?>
            <div class="notice <?php echo strpos(strtolower($message), 'success') !== false ? 'success' : ''; ?>">
                <i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group input-icon">
                <i class="fas fa-user"></i>
                <input class="field" name="name" placeholder="Full Name" required>
            </div>

            <div class="form-group input-icon">
                <i class="fas fa-envelope"></i>
                <input class="field" name="email" type="email" placeholder="Email Address" required>
            </div>

            <div class="form-group input-icon">
                <i class="fas fa-lock"></i>
                <input class="field" id="password" name="password" type="password" placeholder="Password" required>
                <button type="button" class="password-toggle" onclick="togglePassword()">
                    <i class="fas fa-eye"></i>
                </button>
            </div>

            <div class="form-group row">
                <div class="input-icon" style="flex: 1;">
                    <i class="fas fa-calendar-alt"></i>
                    <input class="field small" name="age" type="number" placeholder="Age" min="1" max="120" required>
                </div>
                <div class="input-icon" style="flex: 1;">
                    <i class="fas fa-venus-mars"></i>
                    <select class="field small" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                        <option value="prefer_not_to_say">Prefer not to say</option>
                    </select>
                </div>
            </div>

            <div class="form-group input-icon">
                <i class="fas fa-phone"></i>
                <input class="field" name="contact" placeholder="Contact Number" pattern="[0-9+\-\s()]{10,}" title="Please enter a valid phone number">
            </div>

            <button class="btn" type="submit">
                <i class="fas fa-user-plus"></i>
                Create Account
            </button>
        </form>

        <div class="footer">
            <p>Already have an account? <a href="login.php">Sign in here</a></p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle i');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.className = 'fas fa-eye-slash';
            } else {
                passwordField.type = 'password';
                toggleIcon.className = 'fas fa-eye';
            }
        }

        // Add real-time validation
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const ageField = form.querySelector('input[name="age"]');
                    if (ageField.value < 1 || ageField.value > 120) {
                        e.preventDefault();
                        alert('Please enter a valid age between 1 and 120.');
                        ageField.focus();
                    }
                });
            });
        });
    </script>
</body>
</html>
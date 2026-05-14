<?php
// patient/login.php
include('../config.php');
session_start();
$msg = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $stmt = $conn->prepare("SELECT id,password,name FROM patients WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->bind_result($id,$hash,$name);
    if($stmt->fetch()){
        if(password_verify($pass,$hash)){
            $_SESSION['patient_id'] = $id;
            $_SESSION['patient_name'] = $name;
            header("Location: dashboard.php");
            exit;
        } else $msg = "Invalid credentials.";
    } else $msg = "No account found.";
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Patient Login | MediTrack Pro</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Additional styles to enhance professionalism without changing core structure */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            border: 1px solid #e2e8f0;
            max-width: 400px;
            width: 100%;
        }
        
        h2 {
            text-align: center;
            color: #1e293b;
            font-weight: 600;
            margin-bottom: 30px;
            font-size: 1.8rem;
        }
        
        .notice {
            background: #dbeafe;
            color: #1e40af;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #2563eb;
            font-size: 0.9rem;
        }
        
        .field {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        
        .field:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .btn {
            width: 100%;
            padding: 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        
        .btn:hover {
            background: #1e40af;
            transform: translateY(-1px);
        }
        
        p {
            text-align: center;
            color: #64748b;
        }
        
        a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }
        
        a:hover {
            text-decoration: underline;
        }
        
        /* Logo styling */
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo i {
            font-size: 2.5rem;
            color: #2563eb;
            margin-bottom: 10px;
        }
        
        .logo-text {
            font-size: 1.2rem;
            color: #1e293b;
            font-weight: 600;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="logo">
        <i class="fas fa-heartbeat"></i>
        <div class="logo-text">MediTrack Pro</div>
    </div>

    <h2>Patient Login</h2>
    <?php if($msg) echo "<p class='notice'>$msg</p>"; ?>
    <form method="post">
        <input class="field" name="email" type="email" placeholder="Email" required>
        <input class="field" name="password" type="password" placeholder="Password" required>
        <button class="btn" type="submit">Login</button>
    </form>
    <p>New? <a href="register.php">Register here</a></p>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fields = document.querySelectorAll('.field');
        fields.forEach(field => {
            field.addEventListener('focus', function() {
                this.style.backgroundColor = '#f8fafc';
            });
            field.addEventListener('blur', function() {
                this.style.backgroundColor = '';
            });
        });
    });
</script>
</body>
</html>
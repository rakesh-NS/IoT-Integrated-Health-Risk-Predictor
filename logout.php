<?php
// Start and destroy session before output
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logging Out | MediTrack Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #2563eb;
            --primary-dark: #1e40af;
            --text-dark: #1e293b;
            --text-light: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .logout-container {
            text-align: center;
            background: white;
            border-radius: 20px;
            padding: 60px 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            max-width: 500px;
            width: 100%;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo {
            margin-bottom: 30px;
        }

        .logo i {
            font-size: 3rem;
            color: var(--primary-blue);
            margin-bottom: 15px;
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); color: var(--primary-blue); }
            50% { transform: scale(1.15); color: var(--primary-dark); }
        }

        .logo h1 {
            font-size: 1.5rem;
            color: var(--text-dark);
            font-weight: 600;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid #e2e8f0;
            border-top: 4px solid var(--primary-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 30px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .message {
            font-size: 1.2rem;
            color: var(--text-dark);
            margin-bottom: 10px;
            font-weight: 500;
        }

        .sub-message {
            color: var(--text-light);
            margin-bottom: 30px;
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary-blue);
            border-radius: 3px;
            animation: progress 2s ease-in-out;
        }

        @keyframes progress {
            0% { width: 0%; }
            100% { width: 100%; }
        }

        .redirect-message {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logo">
            <i class="fas fa-heartbeat"></i>
            <h1>MediTrack Pro</h1>
        </div>
        
        <div class="spinner"></div>
        
        <div class="message">Logging you out securely...</div>
        <div class="sub-message">Please wait while we clear your session</div>
        
        <div class="progress-bar">
            <div class="progress-fill"></div>
        </div>
        
        <div class="redirect-message">You will be redirected shortly...</div>
    </div>

    <script>
        // Simulate secure logout process
        setTimeout(() => {
            document.querySelector('.message').textContent = '✅ Session cleared successfully';
            document.querySelector('.sub-message').textContent = 'Redirecting to login page...';
        }, 1800);

        // Redirect after animation
        setTimeout(() => {
            window.location.href = "login.php";
        }, 3000);
    </script>
</body>
</html>

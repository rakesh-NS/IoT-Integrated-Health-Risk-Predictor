<?php
session_start();
include("../config.php");

// Check if patient logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];

// Fetch all doctors for dropdown
$doctorQuery = $conn->query("SELECT id, name FROM doctors ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $reason = $_POST['reason'];

    $stmt = $conn->prepare("INSERT INTO appointments (doctor_id, patient_id, date, time, reason) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $doctor_id, $patient_id, $date, $time, $reason);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Appointment booked successfully!'); window.location='appointments.php';</script>";
        exit;
    } else {
        echo "<script>alert('❌ Error while booking appointment. Try again.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Appointment | MediTrack Pro</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --primary: #0056b3;
    --primary-dark: #003d82;
    --primary-light: #e8f0fe;
    --secondary: #4a6572;
    --light: #f8f9fa;
    --dark: #212529;
    --success: #28a745;
    --border: #dee2e6;
    --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f0f4f8, #e2e8f0);
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--dark);
    line-height: 1.6;
}

.container {
    width: 90%;
    max-width: 520px;
    background: #fff;
    border-radius: 16px;
    box-shadow: var(--shadow);
    padding: 40px;
    position: relative;
    overflow: hidden;
}

.container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, var(--primary), var(--success));
}

.header {
    display: flex;
    align-items: center;
    margin-bottom: 30px;
}

.header i {
    font-size: 24px;
    color: var(--primary);
    margin-right: 12px;
}

h2 {
    color: var(--primary-dark);
    font-weight: 600;
    font-size: 24px;
    margin: 0;
}

.form-group {
    margin-bottom: 24px;
    position: relative;
}

label {
    font-weight: 500;
    color: var(--secondary);
    margin-bottom: 8px;
    display: block;
    font-size: 14px;
}

.input-with-icon {
    position: relative;
}

.input-with-icon i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--secondary);
    font-size: 16px;
    z-index: 1;
}

select, input, textarea {
    width: 100%;
    padding: 14px 14px 14px 42px;
    border-radius: 8px;
    border: 1px solid var(--border);
    font-size: 15px;
    transition: all 0.3s;
    background-color: #fff;
    color: var(--dark);
    font-family: 'Inter', sans-serif;
}

.input-with-icon input, .input-with-icon select {
    padding-left: 42px;
}

input:focus, select:focus, textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1);
    outline: none;
}

textarea {
    resize: vertical;
    min-height: 100px;
    padding-left: 14px;
}

button {
    width: 100%;
    background: var(--primary);
    color: white;
    font-size: 16px;
    font-weight: 600;
    padding: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 10px;
    font-family: 'Inter', sans-serif;
}

button i {
    margin-right: 8px;
}

button:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.back-link {
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    margin-top: 20px;
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
    font-size: 14px;
}

.back-link i {
    margin-right: 6px;
    font-size: 12px;
}

.back-link:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

.form-footer {
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid var(--border);
    font-size: 13px;
    color: var(--secondary);
    text-align: center;
}

/* Custom select styling */
select {
    appearance: none;
    background-image: url("data:image/svg+xml;charset=US-ASCII,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 4 5'><path fill='%23666' d='M2 0L0 2h4zm0 5L0 3h4z'/></svg>");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 12px;
    padding-right: 40px;
}

/* Loading state for form submission */
button.loading {
    position: relative;
    color: transparent;
}

button.loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    top: 50%;
    left: 50%;
    margin-left: -10px;
    margin-top: -10px;
    border: 2px solid #ffffff;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 0.8s ease infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

@media (max-width: 576px) {
    .container {
        padding: 30px 25px;
    }
    
    h2 {
        font-size: 20px;
    }
    
    .header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .header i {
        margin-right: 0;
        margin-bottom: 5px;
    }
}
</style>
</head>
<body>

<div class="container">
    <div class="header">
        <i class="fas fa-calendar-plus"></i>
        <h2>Book a New Appointment</h2>
    </div>
    
    <form method="POST" id="appointmentForm">
        <div class="form-group">
            <label for="doctor_id">Select Doctor</label>
            <div class="input-with-icon">
                <i class="fas fa-user-md"></i>
                <select id="doctor_id" name="doctor_id" required>
                    <option value="">-- Choose Doctor --</option>
                    <?php while ($doc = $doctorQuery->fetch_assoc()): ?>
                        <option value="<?= $doc['id'] ?>"><?= htmlspecialchars($doc['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="date">Appointment Date</label>
            <div class="input-with-icon">
                <i class="fas fa-calendar-alt"></i>
                <input type="date" id="date" name="date" required min="<?= date('Y-m-d') ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="time">Preferred Time</label>
            <div class="input-with-icon">
                <i class="fas fa-clock"></i>
                <input type="time" id="time" name="time" required>
            </div>
        </div>

        <div class="form-group">
            <label for="reason">Reason for Visit</label>
            <textarea id="reason" name="reason" placeholder="Please describe your symptoms or reason for the appointment..." required></textarea>
        </div>

        <button type="submit" id="submitBtn">
            <i class="fas fa-check-circle"></i> Confirm Appointment
        </button>
    </form>
    
    <a href="dashboard.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
    
    <div class="form-footer">
        Need assistance? Contact our support team at support@meditrackpro.com
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('appointmentForm');
    const submitBtn = document.getElementById('submitBtn');
    
    // Set minimum time based on current time for today's date
    const dateInput = document.getElementById('date');
    const timeInput = document.getElementById('time');
    
    dateInput.addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const today = new Date();
        
        // If selected date is today, set min time to current time
        if (selectedDate.toDateString() === today.toDateString()) {
            const now = new Date();
            const currentHour = now.getHours().toString().padStart(2, '0');
            const currentMinute = now.getMinutes().toString().padStart(2, '0');
            timeInput.min = `${currentHour}:${currentMinute}`;
        } else {
            timeInput.min = '00:00';
        }
    });
    
    // Form submission handler
    form.addEventListener('submit', function(e) {
        // In a real application, you would validate the form here
        // and then show loading state
        
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;
        
        // Simulate form submission
        setTimeout(function() {
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            // In real application, this would be handled by PHP
        }, 2000);
    });
    
    // Add focus effects to form elements
    const formElements = document.querySelectorAll('select, input, textarea');
    formElements.forEach(element => {
        element.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });
        
        element.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
    });
});
</script>

</body>
</html>
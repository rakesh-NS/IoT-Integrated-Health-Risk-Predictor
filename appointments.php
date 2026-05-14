<?php
session_start();
include("../config.php");

// Check if patient is logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];

// Cancel appointment
if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];
    $update = $conn->prepare("UPDATE appointments SET status='Cancelled' WHERE id=? AND patient_id=?");
    $update->bind_param("ii", $cancel_id, $patient_id);
    $update->execute();
    header("Location: appointments.php");
    exit;
}

// Reschedule appointment
if (isset($_POST['reschedule_id'])) {
    $reschedule_id = $_POST['reschedule_id'];
    $new_date = $_POST['new_date'];
    $new_time = $_POST['new_time'];
    $update = $conn->prepare("UPDATE appointments SET date=?, time=?, status='Rescheduled' WHERE id=? AND patient_id=?");
    $update->bind_param("ssii", $new_date, $new_time, $reschedule_id, $patient_id);
    $update->execute();
    header("Location: appointments.php");
    exit;
}

// Fetch appointments
$query = "
    SELECT a.id, d.name AS doctor_name, a.date, a.time, a.reason, a.status, a.created_at
    FROM appointments a
    JOIN doctors d ON a.doctor_id = d.id
    WHERE a.patient_id = ?
    ORDER BY a.date DESC, a.time DESC
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Appointments | MediTrack Pro</title>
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
    --warning: #ffc107;
    --danger: #dc3545;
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
    color: var(--dark);
    line-height: 1.6;
}

.container {
    width: 90%;
    max-width: 1200px;
    margin: 40px auto;
    background: #fff;
    border-radius: 16px;
    box-shadow: var(--shadow);
    padding: 30px;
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
    justify-content: space-between;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.header-content {
    display: flex;
    align-items: center;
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

.appointment-count {
    background: var(--primary-light);
    color: var(--primary-dark);
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 20px;
}

th, td {
    padding: 16px 18px;
    text-align: left;
    border-bottom: 1px solid var(--border);
}

th {
    background: var(--primary);
    color: white;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

tr {
    transition: all 0.3s;
}

tr:not(:last-child) {
    border-bottom: 1px solid var(--border);
}

tr:hover {
    background: var(--primary-light);
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
    text-align: center;
    min-width: 100px;
}

.status-pending {
    background: rgba(255, 193, 7, 0.15);
    color: #856404;
}

.status-approved {
    background: rgba(40, 167, 69, 0.15);
    color: var(--success);
}

.status-completed {
    background: rgba(108, 117, 125, 0.15);
    color: #6c757d;
}

.status-cancelled {
    background: rgba(220, 53, 69, 0.15);
    color: var(--danger);
}

.status-rescheduled {
    background: rgba(13, 110, 253, 0.15);
    color: #0d6efd;
}

.no-data {
    text-align: center;
    padding: 40px 20px;
    color: var(--secondary);
    font-style: italic;
}

.no-data i {
    font-size: 48px;
    margin-bottom: 15px;
    color: var(--border);
}

.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn {
    padding: 8px 14px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    border: none;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-reschedule {
    background: rgba(255, 193, 7, 0.15);
    color: #856404;
}

.btn-reschedule:hover {
    background: rgba(255, 193, 7, 0.3);
    transform: translateY(-1px);
}

.btn-cancel {
    background: rgba(220, 53, 69, 0.15);
    color: var(--danger);
}

.btn-cancel:hover {
    background: rgba(220, 53, 69, 0.3);
    transform: translateY(-1px);
}

.reschedule-form {
    background: var(--light);
    padding: 15px;
    border-radius: 8px;
    margin-top: 10px;
    border-left: 3px solid var(--warning);
}

.form-row {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
    flex-wrap: wrap;
    align-items: flex-end;
}

.form-group {
    flex: 1;
    min-width: 150px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-size: 13px;
    font-weight: 500;
    color: var(--secondary);
}

.form-group input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 14px;
}

.footer {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid var(--border);
    text-align: center;
    color: var(--secondary);
    font-size: 14px;
}

.back-link {
    display: inline-flex;
    align-items: center;
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
    margin-bottom: 10px;
}

.back-link i {
    margin-right: 6px;
    font-size: 12px;
}

.back-link:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

.support-link {
    color: var(--primary);
    text-decoration: none;
}

.support-link:hover {
    text-decoration: underline;
}

@media (max-width: 768px) {
    .container {
        padding: 20px;
    }
    
    .header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    table {
        display: block;
        overflow-x: auto;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .form-row {
        flex-direction: column;
    }
    
    .form-group {
        min-width: 100%;
    }
}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="header-content">
            <i class="fas fa-calendar-alt"></i>
            <h2>My Appointments</h2>
            <div class="appointment-count">
                <?php 
                $appointment_count = $result->num_rows;
                echo $appointment_count . " Appointment" . ($appointment_count != 1 ? "s" : "");
                ?>
            </div>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Time</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Booked On</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                $i = 1;
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$i}</td>
                        <td>{$row['doctor_name']}</td>
                        <td>{$row['date']}</td>
                        <td>{$row['time']}</td>
                        <td>{$row['reason']}</td>
                        <td><span class='status-badge status-".strtolower($row['status'])."'>".htmlspecialchars($row['status'])."</span></td>
                        <td>{$row['created_at']}</td>
                        <td>";

                    if ($row['status'] == 'Pending' || $row['status'] == 'Approved' || $row['status'] == 'Rescheduled') {
                        echo "
                        <div class='action-buttons'>
                            <button class='btn btn-reschedule' onclick='toggleRescheduleForm({$i})'>
                                <i class='fas fa-calendar-alt'></i> Reschedule
                            </button>
                            <a href='appointments.php?cancel_id={$row['id']}' class='btn btn-cancel'>
                                <i class='fas fa-times-circle'></i> Cancel
                            </a>
                        </div>
                        <div class='reschedule-form' id='reschedule-form-{$i}' style='display:none;'>
                            <form method='POST'>
                                <input type='hidden' name='reschedule_id' value='{$row['id']}'>
                                <div class='form-row'>
                                    <div class='form-group'>
                                        <label for='new_date_{$i}'>New Date</label>
                                        <input type='date' id='new_date_{$i}' name='new_date' required min='".date('Y-m-d')."'>
                                    </div>
                                    <div class='form-group'>
                                        <label for='new_time_{$i}'>New Time</label>
                                        <input type='time' id='new_time_{$i}' name='new_time' required>
                                    </div>
                                    <div class='form-group'>
                                        <button type='submit' class='btn' style='background: var(--primary); color: white;'>
                                            <i class='fas fa-check'></i> Confirm
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>";
                    } else {
                        echo "<span style='color: var(--secondary); font-style: italic;'>No actions available</span>";
                    }

                    echo "</td></tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='8' class='no-data'>
                        <i class='far fa-calendar-times'></i><br>
                        No appointments found
                      </td></tr>";
            }
            ?>
        </tbody>
    </table>
    
    <div class="footer">
        <a href="dashboard.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <p>Need assistance? Contact <a href="mailto:support@meditrackpro.com" class="support-link">support@meditrackpro.com</a></p>
    </div>
</div>

<script>
function toggleRescheduleForm(rowId) {
    const form = document.getElementById('reschedule-form-' + rowId);
    if (form.style.display === 'none' || form.style.display === '') {
        form.style.display = 'block';
    } else {
        form.style.display = 'none';
    }
}

// Set minimum date for all date inputs to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.querySelectorAll('input[type="date"]').forEach(input => {
        input.min = today;
    });
    
    // Add hover effects to table rows
    document.querySelectorAll('tr').forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-1px)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>
</body>
</html>
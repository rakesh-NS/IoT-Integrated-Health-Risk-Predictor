<?php
// patient/dashboard.php
include('../config.php');
session_start();
if(!isset($_SESSION['patient_id'])) header("Location: login.php");
$pid = $_SESSION['patient_id'];
$name = $_SESSION['patient_name'] ?? '';
// fetch readings
$stmt = $conn->prepare("SELECT id,symptoms,heart_rate,temperature,oxygen_level,status,created_at FROM readings WHERE patient_id=? ORDER BY created_at DESC LIMIT 10");
$stmt->bind_param("i",$pid);
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Patient Dashboard | MediTrack Pro</title>
    <link rel="stylesheet" href="../style.css">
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
            --warning: #f59e0b;
            --error: #ef4444;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            color: var(--text-dark);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: var(--white);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid var(--border-light);
        }

        .welcome-section h1 {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .welcome-text {
            color: var(--text-light);
            font-size: 1rem;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .btn-primary {
            background: var(--primary-blue);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn-outline {
            border-color: var(--border-light);
            color: var(--text-dark);
            background: var(--white);
        }

        .btn-outline:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            transform: translateY(-2px);
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary-blue);
        }

        .readings-grid {
            display: grid;
            gap: 20px;
        }

        .card {
            background: var(--white);
            border-radius: 12px;
            padding: 24px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-light);
            transition: all 0.3s ease;
            position: relative;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .timestamp {
            color: var(--text-light);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: capitalize;
        }

        .status-normal {
            background: #d1fae5;
            color: #065f46;
        }

        .status-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .status-critical {
            background: #fee2e2;
            color: #991b1b;
        }

        .vitals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .vital-item {
            text-align: center;
            padding: 15px;
            background: var(--bg-light);
            border-radius: 8px;
        }

        .vital-label {
            display: block;
            font-size: 0.8rem;
            color: var(--text-light);
            margin-bottom: 8px;
            text-transform: uppercase;
            font-weight: 500;
        }

        .vital-value {
            display: block;
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .vital-unit {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-left: 2px;
        }

        .card-actions {
            display: flex;
            justify-content: flex-end;
            border-top: 1px solid var(--border-light);
            padding-top: 16px;
        }

        .view-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .view-link:hover {
            color: var(--primary-dark);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 20px;
            color: var(--border-light);
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }

            .header-actions {
                justify-content: center;
            }

            .vitals-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Header Section -->
    <div class="header">
        <div class="welcome-section">
            <h1>Welcome back, <?php echo htmlspecialchars($name); ?>! 👋</h1>
            <p class="welcome-text">Here's your latest health overview</p>
        </div>
        <div class="header-actions">
            <a href="book_appointment.php" class="dash-link">🩺 Book Appointment</a>
            <a class="btn btn-primary" href="add_readings.php">
                <i class="fas fa-plus"></i>
                Add New Readings
            </a>
            <a href="appointments.php" class="dash-link">📅 View My Appointments</a>
            <a class="btn btn-outline" href="logout.php">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </div>

    <!-- Recent Readings Section -->
    <h3 class="section-title">
        <i class="fas fa-heartbeat"></i>
        Your Recent Health Readings
    </h3>

    <div class="readings-grid">
        <?php 
        $hasReadings = false;
        while($row = $res->fetch_assoc()): 
            $hasReadings = true;
            $statusClass = 'status-normal';
            if ($row['status'] === 'warning') $statusClass = 'status-warning';
            if ($row['status'] === 'critical') $statusClass = 'status-critical';
        ?>
            <div class="card">
                <div class="card-header">
                    <div class="timestamp">
                        <i class="far fa-clock"></i>
                        <?php echo date('M j, Y g:i A', strtotime($row['created_at'])); ?>
                    </div>
                    <div class="status-badge <?php echo $statusClass; ?>">
                        <?php echo $row['status']; ?>
                    </div>
                </div>

                <div class="vitals-grid">
                    <div class="vital-item">
                        <span class="vital-label">Heart Rate</span>
                        <span class="vital-value">
                            <?php echo $row['heart_rate']; ?>
                            <span class="vital-unit">bpm</span>
                        </span>
                    </div>
                    <div class="vital-item">
                        <span class="vital-label">Temperature</span>
                        <span class="vital-value">
                            <?php echo $row['temperature']; ?>
                            <span class="vital-unit">°F</span>
                        </span>
                    </div>
                    <div class="vital-item">
                        <span class="vital-label">Oxygen Level</span>
                        <span class="vital-value">
                            <?php echo $row['oxygen_level']; ?>
                            <span class="vital-unit">%</span>
                        </span>
                    </div>
                </div>

                <div class="card-actions">
                    <a class="view-link" href="view_consultation.php?id=<?php echo $row['id']; ?>">
                        <i class="fas fa-arrow-right"></i>
                        View Detailed Report
                    </a>
                </div>
            </div>
        <?php endwhile; 
        
        if (!$hasReadings): ?>
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <h3>No readings yet</h3>
                <p>Start by adding your first health readings to track your wellness journey.</p>
                <a class="btn btn-primary" href="add_readings.php" style="margin-top: 15px;">
                    <i class="fas fa-plus"></i>
                    Add Your First Reading
                </a>
            </div>
        <?php endif; 
        $stmt->close(); 
        ?>
    </div>
</div>
<!-- AI Health Chatbot Widget -->
<div id="ai-chatbot">
    <div id="chat-header">
        <span>AI Health Assistant 🤖</span>
        <button id="chat-toggle"><i class="fas fa-times"></i></button>
    </div>
    <div id="chat-body">
        <div class="bot-message">Hello! How are you feeling today?</div>
    </div>
    <div id="chat-footer">
        <input type="text" id="chat-input" placeholder="Type your message...">
        <button id="chat-send"><i class="fas fa-paper-plane"></i></button>
    </div>
</div>

<style>
#ai-chatbot {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 350px;
    max-height: 500px;
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    font-family: 'Inter', sans-serif;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    z-index: 9999;
}

#chat-header {
    background: linear-gradient(135deg, #2563eb, #0d9488);
    color: #fff;
    padding: 15px 20px;
    font-weight: 600;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

#chat-header button {
    background: transparent;
    border: none;
    color: white;
    cursor: pointer;
    font-size: 1.1rem;
}

#chat-body {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
    background: #f0f9ff;
}

#chat-footer {
    display: flex;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    padding: 10px;
}

#chat-footer input {
    flex: 1;
    padding: 10px 15px;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    outline: none;
    font-size: 0.9rem;
}

#chat-footer button {
    margin-left: 10px;
    background: #2563eb;
    color: #fff;
    border: none;
    padding: 10px 14px;
    border-radius: 12px;
    cursor: pointer;
}

.bot-message, .user-message {
    padding: 12px 15px;
    border-radius: 15px;
    margin-bottom: 10px;
    max-width: 80%;
    word-wrap: break-word;
    font-size: 0.9rem;
    line-height: 1.3;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.3s ease;
}

.bot-message {
    background: #e0f2fe;
    align-self: flex-start;
}

.user-message {
    background: #2563eb;
    color: white;
    align-self: flex-end;
}

#chat-body::-webkit-scrollbar { width: 6px; }
#chat-body::-webkit-scrollbar-thumb { background: #2563eb; border-radius: 3px; }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
    $('#chat-toggle').click(function(){
        $('#ai-chatbot').fadeOut();
    });

    function scrollChat() {
        $('#chat-body').scrollTop($('#chat-body')[0].scrollHeight);
    }

    function addMessage(message, type) {
        let msgDiv = $('<div class="'+type+'">'+message+'</div>');
        $('#chat-body').append(msgDiv);
        setTimeout(() => { msgDiv.css({'opacity': '1', 'transform': 'translateY(0)'}); }, 100);
        scrollChat();
    }

    function sendMessage() {
        var message = $('#chat-input').val().trim();
        if(message === '') return;
        addMessage(message, 'user-message');
        $('#chat-input').val('');
        scrollChat();

        $.post('chatbot.php', {message: message}, function(data){
            let replies = data.reply.split('\n');
            let delay = 0;
            replies.forEach(function(line){
                setTimeout(function(){
                    addMessage(line, 'bot-message');
                }, delay);
                delay += 400; // Delay between lines
            });
        }, 'json').fail(function(){
            addMessage("Error: Could not get response.", 'bot-message');
        });
    }

    $('#chat-send').click(sendMessage);
    $('#chat-input').keypress(function(e){
        if(e.which == 13) { sendMessage(); return false; }
    });
});
</script>

<script>
    // Add subtle animations
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
</body>
</html>
<?php
session_start();
include("../config.php");

// ==========================================================
// 🔐 AUTH CHECK
// ==========================================================
if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit;
}

$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name'] ?? 'Doctor';

// ==========================================================
// 🩺 FETCH PATIENT LIST
// ==========================================================
$patients = mysqli_query($conn, "SELECT id, name FROM patients ORDER BY name ASC");
$active_patient = $_GET['patient_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MediTrack Pro | Doctor Chat Console</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    body {
        margin: 0;
        background: #f0f6ff;
        font-family: "Poppins", sans-serif;
        display: flex;
        height: 100vh;
        overflow: hidden;
    }

    /* Sidebar */
    .sidebar {
        width: 25%;
        background: linear-gradient(180deg, #002b5b, #003366);
        color: white;
        padding: 20px;
        display: flex;
        flex-direction: column;
        border-right: 2px solid #001f44;
    }

    .sidebar h2 {
        text-align: center;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .patient {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 10px;
        transition: background 0.3s;
    }

    .patient:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .patient a {
        color: white;
        text-decoration: none;
        font-weight: 500;
        display: block;
    }

    .patient.active {
        background: #0078ff;
    }

    /* Chat area */
    .chat-area {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: #f8fafc;
        position: relative;
    }

    .chat-header {
        background: white;
        padding: 15px 25px;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .messages {
        flex: 1;
        padding: 20px 25px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .msg {
        padding: 12px 15px;
        border-radius: 10px;
        max-width: 65%;
        word-wrap: break-word;
        position: relative;
        line-height: 1.4;
    }

    .msg.doctor {
        background: #cde3ff;
        align-self: flex-end;
    }

    .msg.patient {
        background: #e4e6eb;
        align-self: flex-start;
    }

    .msg small {
        display: block;
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 4px;
        text-align: right;
    }

    /* Chat form */
    form {
        display: flex;
        padding: 15px 20px;
        background: #fff;
        border-top: 1px solid #e2e8f0;
    }

    input[type=text] {
        flex: 1;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        font-size: 1rem;
        outline: none;
        transition: all 0.2s ease;
    }

    input[type=text]:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
    }

    button {
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 12px 18px;
        margin-left: 10px;
        cursor: pointer;
        font-weight: 500;
        transition: background 0.3s ease;
    }

    button:hover {
        background: #1e40af;
    }

    .no-chat {
        margin: auto;
        text-align: center;
        color: #475569;
        font-size: 1.1rem;
    }

    @media (max-width: 768px) {
        .sidebar { width: 35%; }
        .chat-area { width: 65%; }
        .msg { max-width: 80%; }
    }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>👨‍⚕️ Patients</h2>
    <?php while ($row = mysqli_fetch_assoc($patients)): ?>
        <div class="patient <?= ($row['id'] == $active_patient) ? 'active' : '' ?>">
            <a href="?patient_id=<?= $row['id'] ?>">
                <?= htmlspecialchars($row['name']) ?>
            </a>
        </div>
    <?php endwhile; ?>
</div>

<!-- Chat Area -->
<div class="chat-area">
    <?php if ($active_patient): ?>
        <div class="chat-header">
            Chat with <?= htmlspecialchars(mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM patients WHERE id='$active_patient'"))['name'] ?? "Patient") ?>
            <span style="font-size:0.9rem;color:#64748b;">Doctor: <?= htmlspecialchars($doctor_name) ?></span>
        </div>

        <div class="messages" id="messages"></div>

        <form id="chatForm">
            <input type="text" id="msgInput" placeholder="Type a message..." autocomplete="off" required>
            <button type="submit">Send</button>
        </form>
    <?php else: ?>
        <div class="no-chat">
            🩺 <br><br>
            <strong>Select a patient to start conversation.</strong>
        </div>
    <?php endif; ?>
</div>

<?php if ($active_patient): ?>
<script>
const patientId = <?= json_encode($active_patient) ?>;
const messagesDiv = document.getElementById('messages');

// 🕓 Load messages periodically
function loadMessages() {
    fetch('load_messages.php?patient_id=' + patientId)
        .then(res => res.text())
        .then(data => {
            messagesDiv.innerHTML = data;
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        });
}

setInterval(loadMessages, 2000);
loadMessages();

// 💬 Send message
document.getElementById('chatForm').addEventListener('submit', e => {
    e.preventDefault();
    const msg = document.getElementById('msgInput').value.trim();
    if (!msg) return;
    fetch('send_message.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: new URLSearchParams({patient_id: patientId, message: msg})
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            document.getElementById('msgInput').value = '';
            loadMessages();
        } else {
            alert("❌ " + data.message);
        }
    });
});
</script>
<?php endif; ?>
</body>
</html>

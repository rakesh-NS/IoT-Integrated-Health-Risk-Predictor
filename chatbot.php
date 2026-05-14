<?php
session_start();
include("../config.php");
header('Content-Type: application/json');

$message = strtolower(trim($_POST['message'] ?? ''));

if (!isset($_SESSION['patient_id'])) {
    echo json_encode(["reply" => "⚠️ Please log in to use the AI assistant."]);
    exit;
}

$patient_id = $_SESSION['patient_id'];

// Fetch latest health readings
$result = mysqli_query($conn, "
    SELECT temperature, heart_rate, oxygen_level 
    FROM readings 
    WHERE patient_id='$patient_id' 
    ORDER BY created_at DESC LIMIT 1
");
$reading = mysqli_fetch_assoc($result);

$temperature = $reading['temperature'] ?? 36.8;
$heart_rate = $reading['heart_rate'] ?? 80;
$oxygen_level = $reading['oxygen_level'] ?? 98;

// Analyze health level
$high = 0;
if($temperature > 37.5) $high++;
if($heart_rate > 100) $high++;
if($oxygen_level < 95) $high++;

$status = $high === 3 ? "urgent" : ($high === 2 ? "moderate" : "normal");

$advice = [
    "urgent" => "🚨 *Critical Alert!* Your readings indicate possible fever or stress on the body.\n⚕️ Please consult a doctor immediately, rest, and monitor your vitals every 4 hours.",
    "moderate" => "⚠️ Mild imbalance detected.\n✅ Take adequate rest, stay hydrated, and monitor yourself for any worsening symptoms.",
    "normal" => "✅ Everything looks good! Keep up your healthy routine — balanced diet, exercise, hydration, and good sleep."
];

// --- AI Smart Replies ---
if (preg_match('/hi|hello|hey/', $message)) {
    $reply = "👋 Hello! I’m your AI Health Assistant. How are you feeling today?";
} elseif (preg_match('/fever|temperature|hot/', $message)) {
    $reply = "🌡️ Your temperature is *{$temperature}°C*. " . $advice[$status];
} elseif (preg_match('/heart|pulse/', $message)) {
    $reply = "❤️ Your current heart rate is *{$heart_rate} bpm*. " . $advice[$status];
} elseif (preg_match('/oxygen|breath|spo2/', $message)) {
    $reply = "💨 Your oxygen level is *{$oxygen_level}%*. " . $advice[$status];
} elseif (preg_match('/stress|anxiety|tired/', $message)) {
    $reply = "🧘 I sense some stress. Try breathing slowly and focusing for 2 minutes.\n💡 Tip: 4 seconds inhale → 4 hold → 6 exhale → 2 pause.\n" . $advice[$status];
} elseif (preg_match('/diet|food|eat/', $message)) {
    $reply = "🍎 Diet Tip:\n- Morning: Oats, banana, or boiled eggs\n- Lunch: Rice, dal, and vegetables\n- Dinner: Light & early\n" . $advice[$status];
} elseif (preg_match('/exercise|walk|yoga/', $message)) {
    $reply = "🏃 Exercise Reminder:\n- 20–30 minutes of walking daily\n- Simple stretches or yoga improve blood flow\n" . $advice[$status];
} elseif (preg_match('/bye|thanks|thank you/', $message)) {
    $reply = "👋 Take care! Remember to log new health readings daily. Wishing you good health! 💚";
} else {
    $reply = "💡 Here's a quick health insight:\n" . $advice[$status];
}

echo json_encode(['reply' => nl2br($reply)]);
?>

<?php
session_start();
include("../config.php");

// Ensure the doctor is logged in
if (!isset($_SESSION['doctor_id'])) {
    header("HTTP/1.1 401 Unauthorized");
    echo json_encode(["status" => "error", "message" => "Session expired. Please log in again."]);
    exit;
}

// Accept only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("HTTP/1.1 405 Method Not Allowed");
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
    exit;
}

$doctor_id = $_SESSION['doctor_id'];
$patient_id = $_POST['patient_id'] ?? '';
$message = trim($_POST['message'] ?? '');

// Validate input
if (empty($patient_id) || empty($message)) {
    echo json_encode(["status" => "error", "message" => "Patient or message cannot be empty."]);
    exit;
}

// Escape message
$clean_message = mysqli_real_escape_string($conn, $message);

// Insert into database
$query = "INSERT INTO chat (doctor_id, patient_id, sender, message, sent_at) VALUES (?, ?, 'doctor', ?, NOW())";
$stmt = $conn->prepare($query);
$stmt->bind_param("iis", $doctor_id, $patient_id, $clean_message);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Message sent successfully."]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to send message. Try again later."]);
}

$stmt->close();
$conn->close();
?>

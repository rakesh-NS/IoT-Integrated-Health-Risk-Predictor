<?php
include("../config.php");

// Assume readings already inserted in DB
$temperature = $_POST['temperature'];
$heart_rate = $_POST['heart_rate'];
$oxygen_level = $_POST['oxygen_level'];
$age = $_POST['age'];
$gender = $_POST['gender'];

// Call Python AI script
$command = escapeshellcmd("python ai/stress_ai.py $temperature $heart_rate $oxygen_level $age $gender");
$ai_output = shell_exec($command);
$ai_result = json_decode($ai_output, true);
$ai_advice = $ai_result['advice'] ?? "No advice generated.";

// Update reading row with AI advice
$reading_id = mysqli_insert_id($conn);
mysqli_query($conn, "UPDATE readings SET ai_advice='".mysqli_real_escape_string($conn, $ai_advice)."' WHERE id='$reading_id'");
?>

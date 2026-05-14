<?php
// patient/view_consultation.php
include('../config.php');
session_start();
if(!isset($_SESSION['patient_id'])) header("Location: login.php");
$pid = $_SESSION['patient_id'];
$rid = intval($_GET['id'] ?? 0);

// ensure reading belongs to patient
$stmt = $conn->prepare("SELECT r.*, c.id as consult_id, c.comments, c.urgency, d.name as doctor_name
                        FROM readings r
                        LEFT JOIN consultations c ON c.reading_id=r.id
                        LEFT JOIN doctors d ON d.id=c.doctor_id
                        WHERE r.id=? AND r.patient_id=?");
$stmt->bind_param("ii",$rid,$pid);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if(!$row){
    echo "No record found or access denied."; exit;
}
?>
<!DOCTYPE html><html><head><title>View</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="container">
  <h2>Reading details</h2>
  <p><b>When:</b> <?php echo $row['created_at']; ?></p>
  <p><b>Symptoms:</b> <?php echo nl2br(htmlspecialchars($row['symptoms'])); ?></p>
  <p><b>HR:</b> <?php echo $row['heart_rate']; ?> bpm</p>
  <p><b>Temp:</b> <?php echo $row['temperature']; ?> °F</p>
  <p><b>SpO₂:</b> <?php echo $row['oxygen_level']; ?> %</p>
  <p><b>Status:</b> <?php echo $row['status']; ?></p>
  <?php if($row['ai_advice']): ?>
    <div class="card"><b>AI Advice:</b><br><?php echo nl2br(htmlspecialchars($row['ai_advice'])); ?></div>
  <?php endif; ?>

  <?php if($row['consult_id']): ?>
    <div class="card"><b>Doctor (<?php echo htmlspecialchars($row['doctor_name']); ?>) :</b><br>
      <b>Urgency:</b> <?php echo htmlspecialchars($row['urgency']); ?><br>
      <?php echo nl2br(htmlspecialchars($row['comments'])); ?>
    </div>
  <?php else: ?>
    <p class="notice">No doctor response yet. You may ask AI or wait.</p>
  <?php endif; ?>

  <a class="btn" href="dashboard.php">Back</a>
</div>
</body></html>

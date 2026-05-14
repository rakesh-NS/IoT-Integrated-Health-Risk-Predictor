<?php
session_start();
include("../config.php");
$doctor_id=$_SESSION['doctor_id'];
$pid=$_GET['patient_id'];
$res=mysqli_query($conn,"SELECT * FROM chat WHERE patient_id='$pid' ORDER BY created_at ASC");
while($row=mysqli_fetch_assoc($res)){
    $align=$row['sender']=='doctor'?'right':'left';
    $bg=$row['sender']=='doctor'?'#dbeafe':'#f1f5f9';
    echo "<div style='text-align:$align;margin:5px;'>
            <span style='display:inline-block;background:$bg;padding:8px 12px;border-radius:10px;'>"
            .htmlspecialchars($row['message'])."</span></div>";
}
?>
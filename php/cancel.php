<?php
include 'db.php';
$appointment_id = $_POST['appointment_id'];
$conn->query("UPDATE appointments SET status='cancelled' WHERE id=$appointment_id");
echo "Cancelled successfully.";
?>

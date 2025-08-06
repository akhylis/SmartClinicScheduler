<?php
include 'db.php';

$appointment_id = $_POST['appointment_id'];
$new_date = $_POST['new_date'];
$new_time = $_POST['new_time'];

$old = $conn->query("SELECT appointment_date, appointment_time FROM appointments WHERE id=$appointment_id")->fetch_assoc();

$conn->query("UPDATE appointments SET appointment_date='$new_date', appointment_time='$new_time', status='rescheduled' WHERE id=$appointment_id");

$conn->query("INSERT INTO reschedule_history (appointment_id, old_date, old_time, new_date, new_time)
VALUES ($appointment_id, '{$old['appointment_date']}', '{$old['appointment_time']}', '$new_date', '$new_time')");

echo "Rescheduled successfully.";
?>

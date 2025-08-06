<?php
session_start();
include 'db.php';

$doctor_id = $_POST['doctor_id'];
$patient_id = $_SESSION['user']['id'];
$date = $_POST['date'];
$time = $_POST['time'];

$stmt = $conn->prepare("INSERT INTO appointments (doctor_id, patient_id, appointment_date, appointment_time) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $doctor_id, $patient_id, $date, $time);
$stmt->execute();

echo "Appointment booked successfully!";
?>

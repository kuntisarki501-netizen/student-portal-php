<?php
include("exam1.php"); // assuming this sets $conn

$email = 'kuntisarki501@gmail.com';
$password = password_hash('password123', PASSWORD_DEFAULT);
$full_name = 'Kunti Sarki';
$phone = '9876543210';
$course = 'CS';

$stmt = $conn->prepare("INSERT INTO students (email, password, full_name, phone, course) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $email, $password, $full_name, $phone, $course);

if ($stmt->execute()) {
  echo "New student record created successfully";
} else {
  echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
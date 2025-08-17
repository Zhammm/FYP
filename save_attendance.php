<?php
// save_attendance.php
include 'config.php';

$student_id = $_POST['student_id'] ?? '';
$status = $_POST['status'] ?? '';
$date = $_POST['attendance_date'] ?? '';

// Basic validation
if (empty($student_id) || empty($status) || empty($date)) {
    echo "❌ Please provide all fields.";
    exit;
}

// Optional: check for duplicate
$check = mysqli_query($conn, "SELECT * FROM attendance WHERE student_id = '$student_id' AND attendance_date = '$date'");
if (mysqli_num_rows($check) > 0) {
    echo "⚠️ Attendance already recorded for this student on this date.";
    exit;
}

// Insert attendance
$sql = "INSERT INTO attendance (student_id, attendance_date, status) VALUES ('$student_id', '$date', '$status')";
if (mysqli_query($conn, $sql)) {
    echo "✅ Attendance saved successfully.";
} else {
    echo "❌ Failed to save attendance.";
}
?>

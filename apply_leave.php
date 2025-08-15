<?php
session_start();
include('db_connect.php');

// Set correct timezone
date_default_timezone_set("Asia/India"); // Change according to your region

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $leave_type = trim($_POST['leave_type']);
    $start_date = date("Y-m-d", strtotime($_POST['start_date'])); // Convert to correct format
    $end_date = date("Y-m-d", strtotime($_POST['end_date'])); // Convert to correct format

    // Get today's date
    $today = date("Y-m-d");

    // Debugging: Check the values
    error_log("Today: $today, Start Date: $start_date, End Date: $end_date");

    // Validate start date (must be today or future)
    if ($start_date < $today) {
        die("<script>alert('Error: Start Date cannot be in the past.'); window.history.back();</script>");
    }

    // Validate end date (must be after start date)
    if ($end_date <= $start_date) {
        die("<script>alert('Error: End Date must be after Start Date.'); window.history.back();</script>");
    }

    // Check if username exists in staff table
    $stmt = $conn->prepare("SELECT username FROM staff WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("<script>alert('Error: Username does not exist.'); window.history.back();</script>");
    }

    $stmt->close();

    // Insert leave application into database
    $stmt = $conn->prepare("INSERT INTO leave_applications (username, leave_type, start_date, end_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $leave_type, $start_date, $end_date);

    if ($stmt->execute()) {
        echo "<script>
                alert('Applied Successfully');
                window.location.href = 'staff_table.html';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $leave_id = $_POST['leave_id'];
    $status = $_POST['status'];

    $sql = "UPDATE leave_applications SET status='$status' WHERE id='$leave_id'";

    if ($conn->query($sql) == TRUE) {
        // Display the message and redirect
        echo "<script type='text/javascript'>
                alert('Updated Successfully');
                window.location.href = 'admin_table.html';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

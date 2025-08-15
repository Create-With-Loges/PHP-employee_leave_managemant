<?php
include('db_connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $leave_id = $_POST['leave_id'];
    
        $sql = "DELETE FROM leave_applications WHERE id='$leave_id'";

    


    if ($conn->query($sql) === TRUE) {
        echo "<script type='text/javascript'>
                alert('Leave Application Deleted');
                window.location.href = 'admin_table.html';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

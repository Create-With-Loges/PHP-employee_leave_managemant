<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // Replace with your database password
$dbname = "staff_leave";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from the leave_applications table
$sql = "SELECT id,leave_type, start_date, end_date, status FROM leave_applications";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Leave Applications</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
            text-align: center;
        }

        .view-leaves-container {
            max-width: 800px;
            margin: auto;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        .btn{
             background-color: rgb(209, 240, 162);
             color:black ;
             border-color:greenyellow ;
             border-radius: 5px;
             border: none;
             padding: 8px;
   
             }
    .avll{
            text-decoration: none;
            color: black;
     }  

     .table {
            width: 90%;
            border-collapse: collapse;
            margin-top: 20px;
            margin: 5%;
            border:1px solid black;
            border-radius:5px;
        }

        th, td {
            text-align: center;
background-color: rgb(234, 241, 230);
color:black ;
border-color:1px solid greenyellow ;
border-radius: 0px;
margin: auto;
margin-bottom: 20px;
padding: 8px;
        }


        th {
            background-color: rgb(209, 240, 162);
            color:rgb(58, 56, 56) ;
         border-color:greenyellow ;
        border-radius: 0px;
          padding: 8px;
    
        }

        h1 {
            text-align: center;
        }
    </style>
</head>
<body class="svlb">
    <div class="svld">
        <h1 class="heading11">Leave Applications</h1>

        <?php if ($result && $result->num_rows > 0) { ?>
            <table class="table">
                <tr>
                    <th>ID</th>
                    <th>Leave Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['leave_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['start_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['end_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p>No leave applications found.</p>
        <?php } ?>

        <?php
        // Close the connection
        $conn->close();
        ?>
    </div>
    <a href="staff_table.html" class="avll"><button class="btn" >GO BACK</a></button>

</body>
</html>

<?php
session_start();

if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit();
}

include 'includes/dbconnect.php';

$query = "SELECT id, institute_id, institute_name, student_id, student_name, semester, month, amount, timestamp FROM education_fee";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Education Page</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.3/css/bulma.min.css">

    <link rel="stylesheet" href="styles/admin_education.css">
</head>

<body>
   
    <nav class="navbar has-shadow">
        <div class="navbar-brand">
            <a class="navbar-item" href="#">Admin Dashboard</a>
        </div>
        <div class="navbar-menu">
            <div class="navbar-end">
                <a class="navbar-item" href="#">MoneyWave</a>
                <a class="navbar-item" href="http://localhost/MoneyWave/admin_dashboard.php">Home</a>
                <a class="navbar-item" href="http://localhost/MoneyWave/adminlogout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
    <h1 class="title is-4 has-text-centered mt-4"> Education Fee Records</h1>
        <table class="table is-fullwidth is-bordered">
            <thead>
                <tr>
                    <th>Institute ID</th>
                    <th>Institute Name</th>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Semester</th>
                    <th>Month</th>
                    <th>Amount</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
               
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row["institute_id"]; ?></td>
                    <td><?php echo $row["institute_name"]; ?></td>
                    <td><?php echo $row["student_id"]; ?></td>
                    <td><?php echo $row["student_name"]; ?></td>
                    <td><?php echo $row["semester"]; ?></td>
                    <td><?php echo $row["month"]; ?></td>
                    <td><?php echo $row["amount"]; ?></td>
                    <td><?php echo $row["timestamp"]; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>


    <script defer src="https://use.fontawesome.com/releases/v5.14.0/js/all.js"></script>
</body>

</html>

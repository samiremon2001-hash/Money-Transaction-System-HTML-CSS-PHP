<?php
include 'includes/dbconnect.php';

$sql = "SELECT u.*, a.balance FROM user u INNER JOIN account a ON u.phone = a.phone";
$result = $conn->query($sql);
?>
<?php
include 'includes/dbconnect.php';

$sql = "SELECT u.*, a.balance FROM user u INNER JOIN account a ON u.phone = a.phone";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Support Page</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.3/css/bulma.min.css">
    <link rel="stylesheet" href="styles/admin_user.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar is-light">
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

    <!-- Container -->
    <div class="container mt-5">
        <h2 class="title is-4 has-text-centered">User Information</h2>

        <!-- User Information Table -->
        <div class="table-container">
            <table class="table is-striped is-hoverable is-fullwidth">
                <thead>
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Date of Birth</th>
                        <th>Sex</th>
                        <th>NID</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["firstname"] . "</td>";
                            echo "<td>" . $row["lastname"] . "</td>";
                            echo "<td>" . $row["dob"] . "</td>";
                            echo "<td>" . $row["sex"] . "</td>";
                            echo "<td>" . $row["nid"] . "</td>";
                            echo "<td>" . $row["email"] . "</td>";
                            echo "<td>" . $row["phone"] . "</td>";
                            echo "<td>" . $row["balance"] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8'>No users found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
</body>

</html>

<?php
$conn->close();
?>

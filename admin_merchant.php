<?php
session_start();

if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit();
}

include 'includes/dbconnect.php';

$query = "SELECT * FROM merchant_bill";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Merchant Bills</title>
  
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.3/css/bulma.min.css">
    <link rel="stylesheet" href="styles/admin_merchant.css">
</head>

<body>
   
    <nav class="navbar is-light">
        <div class="navbar-brand">
            <a class="navbar-item" href="#">
                Admin Dashboard
            </a>
            <a class="navbar-item" href="#">
                MoneyWave
            </a>
            <div class="navbar-burger" data-target="navbarBasicExample">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

        <div id="navbarBasicExample" class="navbar-menu">
            <div class="navbar-end">
                <a class="navbar-item" href="http://localhost/MoneyWave/admin_dashboard.php">Home</a>
                <a class="navbar-item" href="http://localhost/MoneyWave/adminlogout.php">Logout</a>
            </div>
        </div>
    </nav>


    <div class="container mt-5">
    <h2 class="title is-4 has-text-centered">Merchant Bills</h2>
  
        <table class="table is-striped is-fullwidth">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Merchant ID</th>
                    <th>Company Name</th>
                    <th>Total Received Amount</th>
                    <th>Bill Type</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row["id"]; ?></td>
                        <td><?php echo $row["merchant_id"]; ?></td>
                        <td><?php echo $row["company_name"]; ?></td>
                        <td><?php echo $row["total_received_amount"]; ?></td>
                        <td><?php echo $row["billtype"]; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

  
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navbarBurgers = Array.prototype.slice.call(document.querySelectorAll('.navbar-burger'), 0);
            if (navbarBurgers.length > 0) {
                navbarBurgers.forEach(el => {
                    el.addEventListener('click', () => {
                        const target = el.dataset.target;
                        const targetElement = document.getElementById(target);
                        el.classList.toggle('is-active');
                        targetElement.classList.toggle('is-active');
                    });
                });
            }
        });
    </script>
</body>

</html>

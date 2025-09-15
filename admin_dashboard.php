<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.3/css/bulma.min.css">
   
    <link rel="stylesheet" href="styles/admin_dashboard.css">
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
        <h1 class="title has-text-centered mt-5">Admin Dashboard</h1>
        <div class="columns is-multiline">
            <div class="column is-one-quarter">
                <div class="dashboard-box box has-text-centered">
                    <h2 class="title is-4"><a href="http://localhost/MoneyWave/admin_supports.php">Customer Supports</a></h2>
                    <p class="subtitle is-6">Manage and respond to customer inquiries</p>
                </div>
            </div>
            <div class="column is-one-quarter">
                <div class="dashboard-box box has-text-centered">
                    <h2 class="title is-4"><a href="http://localhost/MoneyWave/admin_user.php">User Info</a></h2>
                    <p class="subtitle is-6">View and manage user profiles and data</p>
                </div>
            </div>
            <div class="column is-one-quarter">
                <div class="dashboard-box box has-text-centered">
                    <h2 class="title is-4"><a href="http://localhost/MoneyWave/admin_merchant.php">Merchant Info</a></h2>
                    <p class="subtitle is-6">Show all merchant information  and details<a/p>
                </div>
            </div>
            <div class="column is-one-quarter">
                <div class="dashboard-box box has-text-centered">
                    <h2 class="title is-4"><a href="http://localhost/MoneyWave/admin_education.php">Education Info</a></h2>
                    <p class="subtitle is-6">Manage educational data  and information</p>
                </div>
            </div>
            
    </div>


    <script async type="text/javascript" src="https://cdn.jsdelivr.net/npm/bulma@0.9.3/js/bulma.js"></script>
</body>
</html>

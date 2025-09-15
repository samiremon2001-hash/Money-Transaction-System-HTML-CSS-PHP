<?php
session_start();

// Include database connection
include('includes/dbconnect.php');

// Redirect to signup if OTP or email is missing from the session
if (!isset($_SESSION['otp']) || !isset($_SESSION['email'])) {
    header("Location: signup.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_otp = $_POST['otp'];

    if ($entered_otp == $_SESSION['otp']) {
        // OTP is correct, proceed to register the user in the database
        $user_data = $_SESSION['user_data'];

        // Insert user data into the database
        $sql = "INSERT INTO user (phone, firstname, lastname, nid, email, sex, dob, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssss", $user_data['phone'], $user_data['firstname'], $user_data['lastname'], $user_data['nid'], $user_data['email'], $user_data['sex'], $user_data['dob'], $user_data['password']);

        if ($stmt->execute()) {
            // Registration successful, redirect to login page
            echo "OTP verified successfully. Your registration is complete.";
            unset($_SESSION['otp']);
            unset($_SESSION['email']);
            unset($_SESSION['user_data']);
            header("Location: login.php");
            exit;
        } else {
            $error = "An error occurred during registration. Please try again.";
        }

        $stmt->close();
        $conn->close();

    } else {
        // OTP is incorrect
        $error = "Invalid OTP. Please try again.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OTP Verification</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/verification.css">
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-light bg-light">
        <a class="navbar-brand" href="http://localhost/MoneyWave/admin_login.php">MoneyWave</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="http://localhost/Moneywave/login.php">Login</a></li> 
                <li class="nav-item"><a class="nav-link" href="http://localhost/Moneywave/supports.php">Support</a></li>  
                <li class="nav-item"><a class="nav-link" href="http://localhost/Moneywave/about.php">About Us</a></li>
                <li class="nav-item"><span id="local-time" class="nav-link"></span></li>
            </ul>
        </div>
    </nav>

    <script>
        function updateLocalTime() {
            const now = new Date();
            const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', hour12: false };
            const localTime = now.toLocaleString('en-US', options);
            document.getElementById('local-time').textContent = localTime;
        }
        updateLocalTime();
        setInterval(updateLocalTime, 1000); 
    </script>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg p-4" id="otp-card">
                    <div class="card-body">
                        <h3 class="card-title text-center">OTP Verification</h3>
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        <form action="verification.php" method="post">
                            <div class="form-group">
                                <label for="otp">Enter the OTP sent to your email:</label>
                                <input type="text" class="form-control" name="otp" id="otp" placeholder="Enter OTP" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block shadow-sm">Verify OTP</button>
                        </form>
                        <p class="text-center mt-3">
                            <a href="resend_otp.php" class="text-primary">Resend OTP</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

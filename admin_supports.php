<?php
session_start();
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit();
}

include 'includes/dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST["solution"] as $id => $solution) {
       
        $updateQuery = "UPDATE support_message SET issue_solved = 1 WHERE id = '$id'";
        $conn->query($updateQuery);

       
        $fetchUserQuery = "SELECT user_email FROM support_message WHERE id = '$id'";
        $userResult = $conn->query($fetchUserQuery);
        $userRow = $userResult->fetch_assoc();
        $userEmail = $userRow["user_email"];

       
        $notificationMessage = "Your issue has been resolved. Here is the solution:\n\n$solution";
        $insertNotificationQuery = "INSERT INTO admin_notifications (message, user_email) VALUES ('$notificationMessage', '$userEmail')";
        $conn->query($insertNotificationQuery);


        require 'C:\xampp\htdocs\MoneyWave\PHPMailer/src/PHPMailer.php';
        require 'C:\xampp\htdocs\MoneyWave\PHPMailer/src/SMTP.php';
        require 'C:\xampp\htdocs\MoneyWave\PHPMailer/src/Exception.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer();
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'wavedev13@gmail.com'; // Your email
            $mail->Password = 'huds lkcv xhdc bjpb'; // Your app password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('wavedev13@gmail.com', 'Admin');
            $mail->addAddress($userEmail);

            $mail->isHTML(false);
            $mail->Subject = 'Issue Resolution';
            $mail->Body    = $notificationMessage;

            $mail->send();
           
        } catch (Exception $e) {
            echo "Mailer Error: " . $mail->ErrorInfo;
        }
    }
}

$query = "SELECT id, user_name, user_email, user_phone, message, issue_solved, timestamp FROM support_message";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Support Page</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.3/css/bulma.min.css">
    <link rel="stylesheet" href="styles/admin_support.css">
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

  
    <div class="container">
        <h1 class="title is-4 has-text-centered mt-4">Support Messages</h1>

    
        <div id="successNotification" class="notification is-success is-hidden">Issue has been resolved successfully.</div>
        <div id="errorNotification" class="notification is-danger is-hidden">There was an error resolving the issue. Please try again.</div>

    
        <div class="columns is-multiline">
            <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="column is-one-third">
                <div class="card support-card">
                    <header class="card-header">
                        <p class="card-header-title">Message from <?php echo $row["user_name"]; ?></p>
                    </header>
                    <div class="card-content">
                        <div class="content">
                            <p><strong>ID:</strong> <?php echo $row["id"]; ?></p>
                            <p><strong>Email:</strong> <?php echo $row["user_email"]; ?></p>
                            <p><strong>Phone:</strong> <?php echo $row["user_phone"]; ?></p>
                            <p><strong>Message:</strong> <?php echo substr($row["message"], 0, 100); ?></p>
                            <p><strong>Time:</strong> <?php echo $row["timestamp"]; ?></p>
                        </div>
                        <form action="admin_supports.php" method="post">
                            <div class="field">
                                <label class="label">Solution/Response</label>
                                <div class="control">
                                    <textarea class="textarea" name="solution[<?php echo $row['id']; ?>]" rows="2" required></textarea>
                                </div>
                            </div>
                            <div class="field is-grouped is-grouped-right">
                                <div class="control">
                                    <button type="submit" class="button is-primary">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
</body>

</html>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();


require_once 'C:/Apache24/htdocs/APIGroupwork/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    try {
        // Check if user already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $check->execute([':email' => $email]);
        if ($check->fetch()) {
            echo "❌ Account already exists. <a href='login.php'>Login instead</a>";
            exit;
        }

        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password) RETURNING id");
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => $password
        ]);
        $user = $stmt->fetch();
        $userId = $user['id'];

        // Generate OTP
        $otp = rand(100000, 999999);
        $expiresAt = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        $stmt = $conn->prepare("INSERT INTO otp_codes (user_id, code, expires_at, used) 
                                VALUES (:user_id, :code, :expires_at, FALSE)");
        $stmt->execute([
            ':user_id' => $userId,
            ':code' => $otp,
            ':expires_at' => $expiresAt
        ]);

        // Send OTP Email
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_email@gmail.com'; // change
        $mail->Password   = 'your_app_password';    // change (use app password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('your_email@gmail.com', 'Weston Hotel');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code';
        $mail->Body    = "<p>Dear $name,</p>
                          <p>Your OTP code is: <b>$otp</b></p>
                          <p>This code expires in 10 minutes.</p>";

        $mail->send();

        $_SESSION['signup_user_id'] = $userId;
        header("Location: verify.php");
        exit;

    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage();
    }
}
?>

<!-- HTML Signup Form -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Page</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="signup-container">
        <form class="signup-form" method="POST" action="signup.php">
            <h2>Sign Up</h2>
            <div class="input-group">
                <input type="text" id="username" name="username" required>
                <label for="username">Username</label>
            </div>
            <div class="input-group">
                <input type="password" id="password" name="password" required>
                <label for="password">Password</label>
            </div>
            <button type="submit">Sign In</button>
            <div class="signup-link">
        Create an account? <a href="signup.html">Sign up</a>
          </div> 
        </form>
    </div>
</body>
</html>



<?php
require 'connection.php'; // include your database connection file
include 'student_navbar.php'; // include your navbar file
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userOtp = $_POST['otp2'] ?? ''; // Corrected to properly capture the OTP input

    // Check if OTP exists in session and hasn’t expired
    if (isset($_SESSION['otp'], $_SESSION['otp_expiration'])) {
        if (time() <= $_SESSION['otp_expiration']) { // Check if OTP is still valid
            if ($userOtp == $_SESSION['otp']) {
                echo "<script>alert('OTP verified successfully.');</script>";

                // Insert user data into the database after OTP verification
                $name = $_SESSION['name'];
                $email = $_SESSION['email'];
                $username = $_SESSION['username'];
                $phone = $_SESSION['phone'];
                $path = $_SESSION['path'];
                $hashedPassword = $_SESSION['password'];

                // Prepare the SQL insert statement
                $stmt = $conn->prepare("INSERT INTO student (student_username, FullName, Email, Password, PhoneNumber, studentpic) VALUES (?, ?, ?, ?, ?, ?)");
                $success = $stmt->execute([$username, $name, $email, $hashedPassword, $phone, $path]);

                if ($success) {
                    // Clear session data after successful registration
                    unset($_SESSION['otp'], $_SESSION['otp_expiration'], $_SESSION['username'], $_SESSION['name'], $_SESSION['phone'], $_SESSION['path'], $_SESSION['email'], $_SESSION['password']);

                    echo "<script>alert('Successfully Registered'); document.location.href='student.php';</script>";
                } else {
                    echo "<script>alert('Registration failed. Please try again later.');</script>";
                }
            } else {
                echo "<script>alert('Invalid OTP. Please try again.');</script>";
            }
        } else {
            echo "<script>alert('OTP has expired. Please request a new one.');</script>";
            // Clear expired OTP
            unset($_SESSION['otp'], $_SESSION['otp_expiration']);
        }
    } else {
        echo "<script>alert('No OTP found. Please request a new one.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Library Management System</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" integrity="sha512-HK5fgLBL+xu6dm/Ii3z4xhlSUyZgTT9tuc/hSrtw6uzJOvgRr2a9jyxxT1ely+B+xFAmJKVSTbpM/CuL7qxO8w==" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>
    <div class="banner">
        <div class="form">
            <div class="form-container">
                <form action="" method="post">
                    <input type="text" placeholder="Enter your OTP" name="otp2" required>
                    <button type="submit" class="btn" name="register">Register</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

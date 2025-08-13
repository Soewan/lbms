<?php
session_start();
// Include PHPMailer classes
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
// Establish database connection
$conn = new PDO("mysql:host=localhost;dbname=lbms", "root", "");

// Sanitize input data function
function sanitizeData($data)
{
    $data = trim($data);
    $data = htmlspecialchars($data);
    $data = stripslashes($data);
    return $data;
}

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] == 'POST') { 
    // Validate and sanitize input data
    $username = isset($_POST['username']) ? sanitizeData($_POST['username']) : '';
	$name = isset($_POST['fname']) ? sanitizeData($_POST['fname']) : '';
    $email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) : '';
    $password = isset($_POST['pass']) ? sanitizeData($_POST['pass']) : '';
    $repass = isset($_POST['confirm']) ? sanitizeData($_POST['confirm']) : '';
    $ph = isset($_POST['phone']) ? sanitizeData($_POST['phone']) : '';
    move_uploaded_file($_FILES['file']['tmp_name'],"images/".$_FILES['file']['name']);
    $pic = $_FILES['file']['name'];


    $errors = [];

    // 1. Validate Name
    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    // 2. Validate Email
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    } else {
        // If all validations are correct, generate an OTP and send it to the user
        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_expiration'] = time() + 300; // OTP expires in 5 minutes
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
		$_SESSION['username'] = $username;
        $_SESSION['phone'] = $ph;
        $_SESSION['path'] = $pic;
        $_SESSION['password'] = password_hash($password, PASSWORD_DEFAULT);

        // Send the OTP to the user's email using PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();                                         
            $mail->Host       = 'smtp.gmail.com';                    
            $mail->SMTPAuth   = true;                                
            $mail->Username   = 'jenniferhnin63@gmail.com';            
            $mail->Password   = 'papd khpi hrnp bncd';               
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;      
            $mail->Port       = 587;                                

            // Recipients
            $mail->setFrom('noreply@yourdomain.com', 'Register OTP Code');   // From address
            $mail->addAddress($email, $name);                         // Add a recipient

            // Content
            $mail->isHTML(true);                                      // Set email format to HTML
            $mail->Subject = "Your OTP Code";
            $mail->Body    = "Your OTP code is: $otp. This code is valid for 5 minutes.";
            $mail->AltBody = "Your OTP code is: $otp. This code is valid for 5 minutes.";

            $mail->send();

            // Redirect to validate_otp.php for OTP confirmation
            header("Location: validate_otp.php");
            exit;

        } catch (Exception $e) {
            echo "<script>alert('Failed to send OTP. Mailer Error: {$mail->ErrorInfo}');</script>";
        }
    }
}
?>
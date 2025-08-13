<?php 
session_start(); 
include "connection.php";

// Define maximum login attempts and lockout duration
$max_attempts = 3;
$lockout_duration = 30;

if (isset($_POST['student_username']) && isset($_POST['Password'])) {

    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $uname = validate($_POST['student_username']);
    $pass = validate($_POST['Password']);

    if (empty($uname)) {
        header("Location: index.php?error=User Name is required");
        exit();
    } else if (empty($pass)) {
        header("Location: index.php?error=Password is required");
        exit();
    } else {
        // Check login attempts for the user's IP address
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $try_time_threshold = time() - $lockout_duration;
        $sql_attempts = "SELECT COUNT(*) AS attempts FROM login WHERE ip_address='$ip_address' AND try_time > $try_time_threshold";
        $result_attempts = mysqli_query($conn, $sql_attempts);
        $row_attempts = mysqli_fetch_assoc($result_attempts);
        $login_attempts = $row_attempts['attempts'];

        $remaining_attempts = $max_attempts - $login_attempts;

        if ($login_attempts >= $max_attempts) {
            header("Location: index.php?error=Your account has been temporarily locked. Please try again later.Please wait 30 second.");
            exit();
        } else {
            // Hash the password using password_hash()
            $sql = "SELECT * FROM student WHERE student_username=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $uname);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                if (password_verify($pass, $row['Password'])) {
                    $_SESSION['user_name'] = $row['student_username'];
                    $_SESSION['name'] = $row['FullName'];
                    $_SESSION['studentid'] = $row['studentid'];
                    $_SESSION['studentpic'] = $row['studentpic'];
                    $_SESSION['login_student_username'] = $row['student_username'];
                    // Reset login attempts
                    $sql_reset_attempts = "DELETE FROM login WHERE ip_address='$ip_address'";
                    mysqli_query($conn, $sql_reset_attempts);

                    header("Location: student_dashboard.php");
                    exit();
                } else {
                    // Record login attempt
                    $try_time = time();
                    $sql_record_attempt = "INSERT INTO login (ip_address, try_time) VALUES ('$ip_address', $try_time)";
                    mysqli_query($conn, $sql_record_attempt);

                    header("Location: index.php?error=Incorrect User name or password. Please enter valid details. $remaining_attempts attempts remaining.");
                    exit();
                }
            } else {
                header("Location: index.php?error=Incorrect User name or password. Please enter valid details. $remaining_attempts attempts remaining.");
                exit();
            }
        }
    }
} else {
    header("Location: index.php");
    exit();
}
?>

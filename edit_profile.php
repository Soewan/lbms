<?php 
    include "connection.php";
    include "student_navbar.php"; 
    
    // Check if user is logged in
    if(!isset($_SESSION['studentid'])) {
        header("Location: login.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" integrity="sha512-HK5fgLBL+xu6dm/Ii3z4xhlSUyZgTT9tuc/hSrtw6uzJOvgRr2a9jyxxT1ely+B+xFAmJKVSTbpM/CuL7qxO8w==" crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Kaushan+Script&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="edit-profile-container">
    <?php
        $studentid = $_SESSION['studentid'];
        
        // Use prepared statement to prevent SQL injection
        $stmt = $db->prepare("SELECT * FROM Student WHERE studentid=?");
        $stmt->bind_param("s", $studentid);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $student_username = $row['student_username'];
            $FullName = $row['FullName'];
            $Email = $row['Email'];
            $PhoneNumber = $row['PhoneNumber'];
        } else {
            echo "User data not found!";
            exit();
        }
    ?>
        <div class="form">
            <div class="form-container edit-form-container">
                <div class="form-btn">
                    <span onclick="login()" style="width: 100%;">Edit Profile</span>
                    <hr id="indicator" class="add-author">
                </div>
                <form action="" id="loginform" method="post" enctype="multipart/form-data">
                    <div class="label">
                        <label for="studentid">Student ID : </label>
                        <b style="font-size: 15px;">
                        <?php echo htmlspecialchars($studentid); ?>
                        </b><br>
                    </div>
                    <div class="label">
                        <label for="student_username">User Name : </label>
                    </div>
                    <input type="text" name="student_username" value="<?php echo htmlspecialchars($student_username); ?>">
                    <div class="label">
                        <label for="FullName">Full Name : </label>
                    </div>
                    <input type="text" name="FullName" value="<?php echo htmlspecialchars($FullName); ?>">
                    <div class="label">
                        <label for="Email">Email : </label>
                    </div>
                    <input type="email" name="Email" value="<?php echo htmlspecialchars($Email); ?>">
                    <div class="label">
                        <label for="PhoneNumber">Phone Number : </label>
                    </div>
                    <input type="text" name="PhoneNumber" value="<?php echo htmlspecialchars($PhoneNumber); ?>">
                    <button type="submit" class="btn" name="change">Update</button>
                </form>
            </div>
        </div>
    </div>
    <?php
        if(isset($_POST['change'])) {
            // Get the form data
            $student_username = $_POST['student_username'];
            $FullName = $_POST['FullName'];
            $Email = $_POST['Email'];
            $PhoneNumber = $_POST['PhoneNumber'];
            
            // Update session variable if needed
            $_SESSION['login_student_username'] = $student_username;
            
            // Use prepared statement for the UPDATE query
            $stmt = $db->prepare("UPDATE Student SET student_username=?, FullName=?, Email=?, PhoneNumber=? WHERE studentid=?");
            $stmt->bind_param("sssss", $student_username, $FullName, $Email, $PhoneNumber, $_SESSION['studentid']);
            
            if($stmt->execute()) {
                echo '<script type="text/javascript">
                    alert("Profile is updated successfully.");
                    window.location="profile.php";
                </script>';
            } else {
                echo '<script type="text/javascript">
                    alert("Error updating profile: ' . $db->error . '");
                </script>';
            }
        }
    ?>
</body>
</html>
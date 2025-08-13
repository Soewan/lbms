<?php
    include "connection.php";
    include "student_navbar.php";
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
        <div class="form">
            <div class="form-container">
                <div class="form-btn form-password">
                    <span onclick="login()" style="width: 100%;">Change Password</span>
                    <hr id="indicator" class="indi-password">
                </div>
                <form action="" id="loginform" method="post">
                    <input type="text" placeholder="User Name" name="student_username" required>
                    <input type="email" placeholder="Email" name="Email" required>
                    <input type="password" placeholder="Enter New Password" name="password" id="update" required>
                    <span class='show-hide-update'><i class="fas fa-eye" id="eye-update"></i></span>
                    <button type="submit" class="btn" name="change">Change</button>
                </form>
            </div>
        </div>
    </div>
    <?php
        if(isset($_POST['change'])) {
            // Get the form data using prepared statements to prevent SQL injection
            $student_username = $_POST['student_username'];
            $email = $_POST['Email'];
            $new_password = $_POST['password'];
            
            // Check if the username and email match
            $stmt = $db->prepare("SELECT * FROM student WHERE student_username=? AND Email=?");
            $stmt->bind_param("ss", $student_username, $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if($result->num_rows == 0) {
                // Username or email doesn't match
                echo '<script type="text/javascript">
                    alert("The username or email doesn\'t match.");
                </script>';
            } else {
                // Username and email match, proceed with password update
                
                // Hash the password using PHP's password_hash function
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                
                // Update the password in the database
                $update_stmt = $db->prepare("UPDATE student SET Password=? WHERE student_username=? AND Email=?");
                $update_stmt->bind_param("sss", $hashed_password, $student_username, $email);
                
                if($update_stmt->execute()) {
                    echo '<script type="text/javascript">
                        alert("Your Password is successfully changed");
                        window.location.href = "student_dashboard.php";
                    </script>';
                } else {
                    echo '<script type="text/javascript">
                        alert("Error updating password: ' . $db->error . '");
                    </script>';
                }
            }
        }
    ?>
    
    <script>
        var pass2 = document.getElementById("update");
        var showbtn2 = document.getElementById("eye-update");
        showbtn2.addEventListener("click",function(){
            if(pass2.type === "password"){
                pass2.type = "text";
                showbtn2.classList.add("hide");
            }
            else{
                pass2.type = "password";
                showbtn2.classList.remove("hide");
            }
        });
    </script>
</body>
</html>
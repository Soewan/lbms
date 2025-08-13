<?php
    include "connection.php";
    include "admin_navbar.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Library Management System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" integrity="sha512-HK5fgLBL+xu6dm/Ii3z4xhlSUyZgTT9tuc/hSrtw6uzJOvgRr2a9jyxxT1ely+B+xFAmJKVSTbpM/CuL7qxO8w==" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        /* Added blur background styles */
        .banner {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .banner::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('images/library-bg.jpg') no-repeat center center/cover;
            filter: blur(8px);
            z-index: -2;
        }
        
        .banner::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: -1;
        }
        /* End of added styles */

        .form-container {
            background: white;
            width: 400px;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
        }
        
        .form-btn {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .form-btn span {
            font-size: 24px;
            font-weight: 600;
            color: #3a3a3a;
            cursor: pointer;
            position: relative;
            padding-bottom: 8px;
        }
        
        #indicator {
            width: 60px;
            height: 3px;
            background: #5c7aea;
            border: none;
            margin-top: 8px;
        }
        
        form input {
            width: 100%;
            height: 50px;
            padding: 0 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            outline: none;
            transition: border 0.3s;
            font-size: 15px;
        }
        
        form input:focus {
            border: 1px solid #5c7aea;
        }
        
        .show-hide-adminpass {
            position: relative;
        }
        
        #eye-adminpass {
            position: absolute;
            right: 15px;
            top: -45px;
            cursor: pointer;
            color: #777;
        }
        
        .btn {
            width: 100%;
            height: 50px;
            background: #5c7aea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #4a62c3;
        }
        
        form a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #5c7aea;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }
        
        form a:hover {
            color: #4a62c3;
        }
    </style>
</head>
<body>
    <div class="banner">
        <div class="form">
            <div class="form-container">
                <div class="form-btn">
                    <span onclick="login()">Login</span>
                    <hr id="indicator">
                </div>
                <form action="" id="loginform" method="post">
                    <input type="text" placeholder="User Name" name="username" required>
                    <input type="password" placeholder="Password" name="password" id="adminpass" required>
                    <button type="submit" class="btn" name="login">Login</button>
                    <a href="admin_forgot_password.php">Forgot Password?</a>
                </form>
            </div>
        </div>
    </div>
    <?php
		if(isset($_POST['login']))
		{
			$res=mysqli_query($db,"SELECT * FROM `admin` WHERE username='$_POST[username]' && password='$_POST[password]';");
			$count=mysqli_num_rows($res);
            $row=mysqli_fetch_assoc($res);
			if($count==0)
			{
				?>
				<script type="text/javascript">
					alert("The username or password doesn't match.");

				</script>
				<?php
			}
			else
			{
				$_SESSION['login_admin_username']=$_POST['username'];
                $_SESSION['pic1'] = $row['pic'];
                $_SESSION['stdusername']='';
				?>
				<script type="text/javascript">
					window.location="admin_dashboard.php";
				</script>
				<?php
			}
		}
	?>
<?php
    include "index_footer.php";
?>
    <script>
        var pass2 = document.getElementById("adminpass");
        var showbtn2 = document.getElementById("eye-adminpass");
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
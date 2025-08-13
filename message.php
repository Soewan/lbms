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
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --light-gray: #f5f7fa;
            --dark-gray: #34495e;
            --text-color: #333;
            --border-radius: 12px;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            color: var(--text-color);
            margin: 0;
            padding: 0;
        }

        .message-container {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 80vh;
        }

        .message-title {
            background: var(--primary-color);
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top-left-radius: var(--border-radius);
            border-top-right-radius: var(--border-radius);
        }

        .message-title h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }

        .msg-text {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background-color:rgb(249, 249, 249);
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .chat {
            display: flex;
            margin-bottom: 15px;
            max-width: 80%;
        }

        .chat.user {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        .chat.admin {
            align-self: flex-start;
        }
        .chat-box {
            background-color: white;
            padding: 12px 16px;
            border-radius: 18px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .chat.user .chat-box {
            background-color: var(--primary-color);
            color: white;
            border-top-right-radius: 4px;
        }

        .chat.admin .chat-box {
            background-color: black;
            border-top-left-radius: 4px;
        }

        .chat.admin .username {
            font-size: 12px;
            color: #666;
            margin-bottom: 4px;
            margin-left: 60px;
        }

        .chat-box p {
            margin: 0;
            line-height: 1.4;
            word-wrap: break-word;
        }

        .message-form {
            padding: 15px;
            background-color: white;
            border-top: 1px solid #e1e4e8;
            display: flex;
        }

        .message-form form {
            display: flex;
            width: 100%;
        }

        .message-form textarea {
            flex: 1;
            border: 1px solid #ddd;
            border-radius: 24px;
            padding: 12px 20px;
            resize: none;
            height: 48px;
            outline: none;
            font-family: 'Poppins', sans-serif;
            transition: border 0.3s ease;
        }

        .message-form textarea:focus {
            border-color: var(--primary-color);
        }

        .sendbtn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            width: 120px;
            border-radius: 24px;
            margin-left: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s;
        }

        .sendbtn:hover {
            background-color: #2980b9;
        }

        /* Custom scrollbar */
        .msg-text::-webkit-scrollbar {
            width: 8px;
        }

        .msg-text::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .msg-text::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        .msg-text::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .message-container {
                margin: 0;
                height: 100vh;
                border-radius: 0;
            }
            
            .chat {
                max-width: 90%;
            }
        }
    </style>
</head>
<body>
    <?php
        if(isset($_POST['submit'])){
            date_default_timezone_set("Asia/Yangon");
            $d = date("m/d/Y l, h:i A");
            mysqli_query($db,"INSERT into `LBMS`.`message` VALUES('','$_SESSION[login_student_username]','$_POST[msg]','no','student','$d');");

            $res = mysqli_query($db,"SELECT * from message where username = '$_SESSION[login_student_username]';");
        }
        else{
            $res = mysqli_query($db,"SELECT * from message where username = '$_SESSION[login_student_username]';");
        }
        mysqli_query($db,"UPDATE message set status='yes' where sender='admin' and username='$_SESSION[login_student_username]';");
    ?>
    <div class="message-container">
        <div class="message-title">
            <h3><i class="fas fa-user-shield"></i> Chat with Admin</h3>
        </div>
        <div class="msg-text">
            <?php
            while($row=mysqli_fetch_assoc($res)){
                if($row['sender']=='student'){
                    ?>
                    <div class="chat user">
                        <div class="chat-user-img">
                            <?php
                                echo "<img class='user-img' src='images/".$_SESSION['studentpic']."'>";
                            ?>
                        </div>
                        
                        <div class="chat-box">
                            <p><?php
                                echo $row['message'];
                            ?></p>
                        </div>
                    </div>
                    <?php
                }
                else{
                    $res2 = mysqli_query($db,"SELECT admin.username,pic from admin join message on message.sender= admin.username where message.username='$_SESSION[login_student_username]' ;");
                    $row2 = mysqli_fetch_assoc($res2);
                    ?>
                    <div class="chat admin">
                    <div class="chat-user-img">
                        <?php
                            echo "<img src='images/".$row2['pic']."'>";
                        ?>
                    </div>
                    <div class="username"><p><?php
                                echo $row2['username'];
                                ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <?php
                                echo $row['date'];
                            ?></p></div>
                    <div class="chat-box">
                        <p><?php
                                echo $row['message'];
                            ?></p>
                    </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
        <div class="message-form">
            <form action="" method="post">
                <textarea name="msg" id="" required placeholder="Write Message Here...."></textarea>
                <button class="sendbtn" type="submit" name="submit"><i class="fas fa-paper-plane" ></i>&nbsp;Send</button>
            </form>            
        </div>
    </div>  
</body>
</html>
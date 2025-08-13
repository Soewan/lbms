<?php  
include "connection.php";      
include "student_navbar.php";       

$bookname = isset($_GET['detail']) ? $_GET['detail'] : ''; 
$bookDetails = null;  

if (!empty($bookname)) {     
    $q = mysqli_query($db, "SELECT * FROM booksdetail WHERE bookname = '" . mysqli_real_escape_string($db, $bookname) . "';");          
    if ($row = mysqli_fetch_assoc($q)) {         
        $bookid = $row['id'];         
        $bookname = $row['bookname'];         
        $authorname = $row['authorname'];         
        $description = $row['description'];         
        $path = $row['path'];         
        $bookDetails = $row;     
    } 
} 
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Book Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" integrity="sha512-HK5fgLBL+xu6dm/Ii3z4xhlSUyZgTT9tuc/hSrtw6uzJOvgRr2a9jyxxT1ely+B+xFAmJKVSTbpM/CuL7qxO8w==" crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --background-color: #f4f6f7;
            --text-color: #2c3e50;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        .book-details-container {
            max-width: 900px;
            margin: 2rem auto;
            background-color: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        .book-details-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: var(--primary-color);
            color: white;
            padding: 1rem 2rem;
        }

        .book-details-header h3 {
            font-family: 'Merriweather', serif;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .btn {
            text-decoration: none;
            color: white;
            background-color: var(--accent-color);
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #2980b9;
        }

        .book-details-content {
            display: flex;
            padding: 2rem;
            gap: 2rem;
        }

        .book-info img {
            width: 100%;
            height: 280px; /* Taller images to show more of the cover */
            object-fit: contain; /* Changed to contain to show the full image */
            background-color: #f3f3f3; /* Light background for image container */
            padding: 8px;
        }

        .book-info {
            flex: 1;
        }

        .book-info h3 {
            font-family: 'Merriweather', serif;
            color: var(--primary-color);
            font-size: 2rem;
            margin-bottom: 1rem;
            border-bottom: 3px solid var(--accent-color);
            padding-bottom: 0.5rem;
        }

        .book-info p {
            margin-bottom: 1rem;
        }

        .book-info .author {
            font-style: italic;
            color: var(--secondary-color);
            font-size: 1.1rem;
        }

        .book-info .description {
            background-color: var(--background-color);
            padding: 1rem;
            font-size: 1.1rem;
            text-align:justify;
            border-radius: 5px;
            margin-top: 1rem;
        }

        .book-rent-details {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
            background-color: #f1f3f4;
            padding: 1rem;
            border-radius: 5px;
        }

        .book-rent-details div {
            text-align: center;
        }

        .book-rent-details .label {
            font-weight: 600;
            color: var(--secondary-color);
        }

        .book-rent-details .value {
            font-size: 1.2rem;
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .book-details-content {
                flex-direction: column;
                align-items: center;
            }

            .book-image {
                max-width: 300px;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="book-details-container">
        <div class="book-details-header">
            <h3>Book Details</h3>
            <a href="student_books.php" class="btn">Back to Library</a>
        </div>
        <?php if ($bookDetails): ?>
            <div class="book-info">
            <?php echo "<img src='images/".$row['path']."' alt='".htmlspecialchars($bookname)."' id='bookImage'>"; ?>
                <center><h3><?php echo htmlspecialchars($bookname); ?></h3></center>
                <div class="description">
                    <p><strong>Author: </strong><?php echo htmlspecialchars($authorname)?></p>
                    <p><strong>Description:</strong></p>
                    <p><?php echo htmlspecialchars($description); ?></p>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="book-details-content">
            <p>Details are not available for this book.</p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
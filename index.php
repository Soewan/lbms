<?php
    include "connection.php";
    include "index_navbar.php";
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Library Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" integrity="sha512-HK5fgLBL+xu6dm/Ii3z4xhlSUyZgTT9tuc/hSrtw6uzJOvgRr2a9jyxxT1ely+B+xFAmJKVSTbpM/CuL7qxO8w==" crossorigin="anonymous" />
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Kaushan+Script&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        /* Modern color scheme */
        :root {
            --primary-color: #3a86ff;
            --secondary-color: #f8f9fa;
            --accent-color: #ff006e;
            --text-color: #212529;
            --light-text: #6c757d;
            --border-color: #dee2e6;
            --hover-color: #f0f4f8;
            --shadow: rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: var(--text-color);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        .trending-books {
            padding: 40px 0;
            background-color: white;
        }

        .small-container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .co-title {
            position: relative;
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 40px;
            color: var(--primary-color);
            font-weight: 700;
        }

        .co-title:after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--accent-color);
            border-radius: 3px;
        }

        .row {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .card {
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px var(--shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .card img {
            width: 100%;
            height: auto; /* Changed from fixed height to auto */
            max-height: 350px; /* Added max-height instead */
            object-fit: contain; /* Changed from cover to contain */
            border-bottom: 1px solid var(--border-color);
            background-color: #f8f9fa; /* Light background for images */
            padding: 10px 0; /* Added padding for better spacing */
        }

        .card-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .card-body h4 {
            margin: 0 0 10px 0;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-color);
            line-height: 1.3;
        }

        .card-body p {
            margin: 0;
            color: var(--accent-color);
            font-weight: 600;
            font-size: 1.1rem;
        }

        /* Overlay and details */
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.7);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
            border-radius: 12px;
        }

        .card:hover .overlay {
            opacity: 1;
        }

        .sub-card {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.9);
            opacity: 0;
            transition: all 0.3s ease;
            width: 90%;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            z-index: 2;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            max-height: 80%; /* Prevent overflow */
            overflow-y: auto; /* Add scrolling if needed */
        }

        .card:hover .sub-card {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }

        .sub-card p {
            margin: 8px 0;
            font-size: 0.9rem;
            color: var(--text-color);
        }

        .sub-card span {
            color: var(--primary-color);
            font-weight: 600;
        }

        /* Badge for status */
        .status-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: var(--accent-color);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 3;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .row {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 20px;
            }
            
            .co-title {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 480px) {
            .row {
                grid-template-columns: 1fr;
            }
            
            .small-container {
                width: 95%;
            }
        }
    </style>
</head>
<body>
    <div class="banner">
        <div class="banner-content">
            <h1>Welcome to Library</h1>
        </div>
    </div>
    <div class="trending-books all-books">
        <div class="small-container">
            <h2 class="co-title">Trending Books</h2>
            <div class="row">
            <?php
                $res=mysqli_query($db,"SELECT books.bookid,books.bookpic,books.bookname,category.categoryname,authors.authorname,books.ISBN,books.price,quantity,status from  `books` join `category` on category.categoryid=books.categoryid join `authors` on authors.authorid=books.authorid join trendingbook on trendingbook.bookid=books.bookid;");
                while($row=mysqli_fetch_assoc($res)){
                    ?>
                    <div class="card">
                        <?php if($row['status'] == 'Available') { ?>
                            <div class="status-badge">Available</div>
                        <?php } else { ?>
                            <div class="status-badge" style="background-color: #6c757d;">Not Available</div>
                        <?php } ?>
                        <!-- <img src="images/c.jpg" alt="">  -->
                        <?php
                            echo "<img src='images/".$row['bookpic']."'>";
                        ?>
                        <div class="card-body">
                            <h4>
                                <?php
                                    echo $row['bookname'];
                                ?></h4>
                                <p>
                                <?php
                                    echo $row['price'];
                                ?> MMK</p>
                            
                            <div class="overlay"></div>
                            <div class="sub-card">
                            <p><b>Book Name: &nbsp;</b> 
                            <?php
                                echo $row['bookname'];
                            ?></p>  
                            <p><b>Category Name: &nbsp;</b> 
                            <?php
                                echo $row['categoryname'];
                            ?></p>
                            <p><b>Author Name: &nbsp;</b> 
                            <?php
                                echo $row['authorname'];
                            ?></p>
                            <p><b>ISBN: &nbsp;</b> 
                            <?php
                                echo $row['ISBN'];
                            ?></p>
                            <p><b>Quantity: &nbsp;</b> 
                            <?php
                                echo $row['quantity'];
                            ?></p>
                            <p><b>Price:</b> 
                            <?php
                                echo $row['price'];
                            ?> MMK</p> 
                            <p><b>Status: &nbsp;</b>
                            <span>
                            <?php
                                echo $row['status'];
                            ?></span> </p>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
    <div class="testimonial">
        <div class="small-container">
            <h2 class="co-title">FeedBack</h2>
            <div class="row">
                <?php
                $res = mysqli_query($db, "SELECT 
                                            student.studentpic, 
                                            student.student_username, 
                                            student.FullName,
                                            feedback.rating, 
                                            feedback.comment 
                                        FROM feedback 
                                        JOIN student ON student.studentid = feedback.stdid LIMIT 4;
                                        ");
                while ($row = mysqli_fetch_assoc($res)) {
                    ?>
                    <div class="col-3">
                        <i class="fas fa-quote-left"></i>
                        <p><?php echo $row['comment']; ?></p>
                        
                        <div class="rating">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $row['rating']) {
                                    echo '<i class="fas fa-star"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>
                        </div>
                        
                        <img src='images/<?php echo $row['studentpic']; ?>' alt="Student Picture">
                        <h3><?php echo $row['FullName']; ?></h3>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
<?php include "index_footer.php"; ?>
    <script>
        /* When the user clicks on the button, 
        toggle between hiding and showing the dropdown content */
        function myFunction() {
        document.getElementById("myDropdown").classList.toggle("show");
        }

        // Close the dropdown if the user clicks outside of it
        window.onclick = function(event) {
        if (!event.target.matches('.dropbtn')) {
            var dropdowns = document.getElementsByClassName("dropdown-content");
            var i;
                for (i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                    }
                }
            }
        }
    </script>
    <!-- Swiper.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper('.swiper-container', {
            slidesPerView: 1,  // Show one slide at a time
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 3000,  // 3 seconds per slide
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    </script>
</body>
</html>
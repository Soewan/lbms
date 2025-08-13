<?php
include "connection.php";
include "admin_navbar.php";

$res = mysqli_query($db, "SELECT * FROM category");
$res1 = mysqli_query($db, "SELECT * FROM authors");
$res2 = mysqli_query($db, "SELECT * FROM books");

if (isset($_POST['submit'])) {
    // Check if file is uploaded
    if (!empty($_FILES['file']['name'])) {
        $pic = $_FILES['file']['name'];
        $target = "images/" . basename($pic);
        move_uploaded_file($_FILES['file']['tmp_name'], $target);
    } else {
        $pic = ""; // Set to empty if no file is uploaded
    }

    // Collect form data
    $content = strip_tags($_POST['content']); // First, remove HTML tags
    $bookname = mysqli_real_escape_string($db, $_POST['bookname']);
    $author = mysqli_real_escape_string($db, $_POST['author']);
    $content2 = mysqli_real_escape_string($db, $content); // Escape after stripping tags
    

    // Insert query with error handling
    $query = "INSERT INTO booksdetail (bookname, authorname, description, path) VALUES ('$bookname', '$author', '$content2', '$pic')";
    
    if (mysqli_query($db, $query)) {
        echo "<script>alert('Book added successfully.');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($db) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="edit-profile-container">
        <div class="form">
            <div class="form-container edit-form-container add-book-form" style="height: 600px; overflow-y: auto;">
                <div class="form-btn">
                    <span onclick="login()" style="width: 100%;">Book Details</span>
                    <hr id="indicator" class="add-author">
                </div>
                <form action="" id="loginform" method="post" enctype="multipart/form-data">
                    <select class="form-control" name="bookname" required>
                        <option value="">Select Book Name</option>
                        <?php while ($row2 = mysqli_fetch_array($res2)) : ?>
                            <option value="<?php echo $row2[2]; ?>"><?php echo $row2[2]; ?></option>
                        <?php endwhile; ?>
                    </select><br>

                    <select class="form-control" name="author" required>
                        <option value="">Select Author</option>
                        <?php while ($row1 = mysqli_fetch_array($res1)) : ?>
                            <option value="<?php echo $row1[1]; ?>"><?php echo $row1[1]; ?></option>
                        <?php endwhile; ?>
                    </select><br>

                    <label>Description</label>
                    <textarea class="tinymce form-control" name="content" rows="10" cols="30"></textarea><br>
                    <label>Upload picture of the book:</label>
                    <input type="file" name="file" class="file" required>

                    <button type="submit" class="btn" name="submit">Add</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.tiny.cloud/1/39vhay91ldk8gyv7khd3algk1ojdb5hztcjs6ddmxi93q3rm/tinymce/5/tinymce.min.js"></script>
    <script>
        tinymce.init({
            selector: 'textarea.tinymce',
            plugins: 'advlist autolink lists link image charmap print preview hr anchor pagebreak',
            toolbar_mode: 'floating',
            toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image',
            height: 300,
            menubar: false
        });
    </script>
</body>
</html>

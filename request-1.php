<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "inhouselibrarry";

// Connect to database
$con = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = mysqli_real_escape_string($con, $_POST['fname']);
    $enumber = mysqli_real_escape_string($con, $_POST['ENumber']);
    $branch = mysqli_real_escape_string($con, $_POST['branch']);
    $course = mysqli_real_escape_string($con, $_POST['course']);
    $subject = mysqli_real_escape_string($con, $_POST['sugges']);
    $book = mysqli_real_escape_string($con, $_POST['book']);
    $edition = mysqli_real_escape_string($con, $_POST['edition']);
    $author = mysqli_real_escape_string($con, $_POST['author']);

    // Insert into 'request' table
    $sql = "INSERT INTO request (student_name, enrollment_number, branch, course, subject, book_name, edition, author) 
            VALUES ('$fname', '$enumber', '$branch', '$course', '$subject', '$book', '$edition', '$author')";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Your response has been saved');</script>";
    } else {
        echo "<script>alert('Error saving response: " . mysqli_error($con) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Request Page</title>
    <style>
        body {
            font-family: cursive;
            background-color: #95b9d9;
        }

        button {
            background-color: #a94d50;
            border: none;
            border-radius: 20px;
            color: white;
            padding: 20px 30px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 20px 0;
            cursor: pointer;
        }

        input[type="text"] {
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #ccc;
            width: 300px;
        }

        label {
            display: inline-block;
            width: 230px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <center>
        <h1>Application for Installing Recommended Book</h1>
        <form method="POST" action="">
            <label for="fname">Student Name:</label>
            <input type="text" id="fname" name="fname" required><br><br>

            <label for="ENumber">Enrollment Number:</label>
            <input type="text" id="ENumber" name="ENumber" required><br><br>

            <label for="branch">Branch:</label>
            <input type="text" id="branch" name="branch" required><br><br>

            <label for="course">Course:</label>
            <input type="text" id="course" name="course" required><br><br>

            <label for="sugges">Subject of the Book:</label>
            <input type="text" id="sugges" name="sugges" required><br><br>

            <label for="book">Book Name:</label>
            <input type="text" id="book" name="book" required><br><br>

            <label for="edition">Edition:</label>
            <input type="text" id="edition" name="edition" required><br><br>

            <label for="author">Author Name:</label>
            <input type="text" id="author" name="author" required><br><br>

            <button type="submit">Submit</button>
        </form>
    </center>
</body>
</html>
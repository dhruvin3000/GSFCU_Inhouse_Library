<?php
// Configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'ydatabase';

// Create a connection to the database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
	die("Connection failed: ". $conn->connect_error);
}

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$username = $_POST['username'];
	$password = $_POST['password'];

	// Query the database to check if the user exists
	$query = "SELECT * FROM users WHERE username = '$username'";
	$result = $conn->query($query);

	if ($result->num_rows > 0) {
		$user = $result->fetch_assoc();
		if (password_verify($password, $user['password'])) {
			// Login successful, redirect to dashboard
			session_start();
			$_SESSION['username'] = $username;
			header('Location: dashboard.php');
			exit;
		} else {
			echo "Invalid password";
		}
	} else {
		echo "User not found";
	}
}

// Close the database connection
$conn->close();
?>
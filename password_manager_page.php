<?php
// Initialize an empty array to store the passwords
$passwords = [];

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the new password from the form
    $service = $_POST['service'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Add the new password to the array
    $passwords[] = [
        'ervice' => $service,
        'username' => $username,
        'password' => $password
    ];

    // Store the passwords in a session
    session_start();
    $_SESSION['passwords'] = $passwords;
}

// Check if the get_passwords request has been made
if (isset($_GET['get_passwords'])) {
    // Return the password list as JSON
    session_start();
    $passwords = $_SESSION['passwords'];
    echo json_encode($passwords);
    exit;
}

// Check if a delete request has been made
if (isset($_GET['delete'])) {
    // Remove the password from the array
    $service_to_delete = $_GET['delete'];
    session_start();
    $passwords = $_SESSION['passwords'];
    $passwords = array_filter($passwords, function ($password) use ($service_to_delete) {
        return $password['service']!= $service_to_delete;
    });
    $_SESSION['passwords'] = $passwords;
}
?>
<?php
$host = "localhost";
$user = "your-db-username";
$pass = "your-db-password";
$db   = "your-database-name";

$conn = mysqli_connect($host, $user, $pass, $db);


// Check the connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Function to generate a unique ID
function unique_id() {
    $digits = '0123456789';
    $length = strlen($digits);
    $randomNumber = '';

    for ($i = 0; $i < 5; $i++) {
        $randomNumber .= $digits[mt_rand(0, $length - 1)];
    }

    return $randomNumber;
}

?>
<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = 'localhost';
$user = 'isocityuser';
$password = 'isocity@2026#';
$database = 'isocity';

$query = mysqli_connect($host, $user, $password, $database);

if ($query) {
    echo "Database connection successful!";
    mysqli_close($query);
} else {
    echo "Database connection failed!<br>";
    echo "Error: " . mysqli_connect_error();
}
?>
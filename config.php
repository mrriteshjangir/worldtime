<?php
// Set the timezone to Asia/Kolkata
date_default_timezone_set('asia/kolkata');

// Database configuration is supplied by the hosting environment.
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME');
$servername = getenv('DB_HOST');

// Refuse implicit connection defaults when deployment configuration is missing.
if ($servername === false || trim($servername) === '' || $username === false || trim($username) === '' || $dbname === false || trim($dbname) === '' || $password === false) {
    http_response_code(500);
    exit('Database configuration is missing.');
}

try {
    $con = new mysqli($servername, $username, $password, $dbname);
    if (!$con || $con->connect_error) {
        http_response_code(500);
        exit('Database connection failed.');
    }
} catch (mysqli_sql_exception $error) {
    http_response_code(500);
    exit('Database connection failed.');
}

// Get the current timestamp
$currentDate = date("Y-m-d H:i:s");

// Start a new PHP session
session_start();
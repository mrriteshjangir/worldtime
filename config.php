<?php
// Set the timezone to Asia/Kolkata
date_default_timezone_set('asia/kolkata');

// Database configuration is supplied by the hosting environment.
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME');
$servername = getenv('DB_HOST');

// Create a new mysqli connection
$con = new mysqli($servername, $username, $password, $dbname);

// Check the connection for errors
if ($con->connect_error) {
    http_response_code(500);
    exit('Database connection failed.');
}

// Get the current timestamp
$currentDate = date("Y-m-d H:i:s");

// Start a new PHP session
session_start();
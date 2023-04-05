<?php
// Set the timezone to Asia/Kolkata
date_default_timezone_set('asia/kolkata');

// Determine the database connection details based on the client's IP address
if ($_SERVER['SERVER_ADDR'] == $_SERVER['REMOTE_ADDR']) {
    $username = "root";
    $password = "";
} else {
    $username = "extensio_root";
    $password = "6ehRO}6hKc5c";
}

// Define the remaining database connection details
$dbname = "extensio_worldtime";
$servername = "localhost";

// Create a new mysqli connection
$con = new mysqli($servername, $username, $password, $dbname);

// Check the connection for errors
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Get the current timestamp
$currentDate = date("Y-m-d H:i:s");

// Start a new PHP session
session_start();
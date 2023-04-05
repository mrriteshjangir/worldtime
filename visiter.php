<?php
// Include required files
include "./include/fetch-location.php"; // Fetches the visitor's location data

// Check if the visitor's IP address is already in the database
$isAny = $con->query("SELECT * FROM visiters WHERE visiterIp = '$visiterIp'");

// If the visitor's IP is not in the database, add a new row
if ($isAny->num_rows < 1) {
    $con->query("INSERT INTO visiters(visiterIp,visiterCity,visiterRegion,visiterCountry,visiterPostal,visiterLatitude,visiterLongitude,createdAt)VALUES('$visiterIp','$visiterCity','$visiterRegion','$visiterCountry',$visiterPostal,$visiterLatitude,$visiterLongitude,'$currentDate')");
}
// If the visitor's IP is already in the database, update the existing row
else {
    $con->query("UPDATE visiters SET visiterCity = '$visiterCity', visiterRegion = '$visiterRegion', visiterCountry = '$visiterCountry', visiterPostal = $visiterPostal, visiterLatitude = $visiterLatitude, visiterLongitude = $visiterLongitude ,createdAt = '$currentDate' WHERE visiterIp = '$visiterIp'");
}

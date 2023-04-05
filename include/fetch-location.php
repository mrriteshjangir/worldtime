<?php
// Set the API URL for getting user's location details
$api_url = "http://ip-api.com/php/";

// Make cURL request and decode JSON response
$response = file_get_contents($api_url);
$data = unserialize($response);

// Extract relevant data from response
$visiterIp = $data['query']; // Visitor's IP address
$visiterCity = $data['city']; // Visitor's city
$visiterRegion = $data['regionName']; // Visitor's region or state
$visiterCountry = $data['country']; // Visitor's country
$visiterPostal = $data['zip']; // Visitor's postal code
$visiterLatitude = $data['lat']; // Visitor's latitude
$visiterLongitude = $data['lon']; // Visitor's longitude

// Output the response data to the console
echo "<script>console.log(". json_encode($data['query']) . ");</script>";
?>
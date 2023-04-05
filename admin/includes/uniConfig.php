<?php
// **********************************************
// START Database connection and Configuration
// **********************************************

date_default_timezone_set('Asia/Kolkata');

// set a default environment
$WEBSITE_ENVIRONMENT = "Development";

// detect the URL to determine if it's development or production
if(stristr($_SERVER['HTTP_HOST'], 'localhost') === FALSE) $WEBSITE_ENVIRONMENT = "Production";

// value of variables will change depending on if Development vs Production
if ($WEBSITE_ENVIRONMENT =="Development") {

	define('DB_SERVER','localhost');
    define('DB_USER','root');
    define('DB_PASS' ,'');
    define('DB_NAME','news_worldtime');
	
	define("APP_ENVIRONMENT", "Development");
	define("APP_BASE_URL", "http://localhost/worldtime/");
	error_reporting(E_ALL ^ E_NOTICE); // turn ON showing errors

} else {

	define('DB_SERVER','sql175.main-hosting.eu');
    define('DB_USER','u605611901_slotbooking');
    define('DB_PASS' ,'<dEn3d^U(hREms3{');
    define('DB_NAME','u605611901_slotbooking');

	define("APP_ENVIRONMENT", "Production");
	define("APP_BASE_URL", "https://www.worldtime.cf");
	#error_reporting(0); // turn OFF showing errors
	error_reporting(E_ALL ^ E_NOTICE); // turn ON showing errors			

}

// connect to the database server
$con = mysqli_connect(DB_SERVER,DB_USER,DB_PASS,DB_NAME);
if (mysqli_connect_errno())
{
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
}

session_start();


// **********************************************
// END Database connection and Configuration
// **********************************************
?>
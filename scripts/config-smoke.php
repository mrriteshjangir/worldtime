<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$source = realpath(__DIR__ . '/../' . ($argv[1] ?? 'config.php'));
$db = new mysqli(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASSWORD'), getenv('DB_NAME'));
$db->query("CREATE TABLE IF NOT EXISTS visiter (visiterIp VARCHAR(64) PRIMARY KEY, visiterCity VARCHAR(255), visiterRegion VARCHAR(255), visiterCountry VARCHAR(255), visiterPostal VARCHAR(32), visiterLatitude DOUBLE, visiterLongitude DOUBLE, createdAt DATETIME)");
$temp = sys_get_temp_dir() . '/cleanup-config-' . bin2hex(random_bytes(8));
mkdir($temp); mkdir($temp . '/includes');
copy($source, $temp . '/config.php');
file_put_contents($temp . '/validate.php', '<?php');
file_put_contents($temp . '/env.php', '<?php');
file_put_contents($temp . '/includes/fetch-location.php', <<<'STUB'
<?php
$visiterIp = '127.0.0.1';
$visiterCity = "CI O'Example";
$visiterRegion = 'Example Region';
$visiterCountry = 'Example Country';
$visiterPostal = '12345';
$visiterLatitude = 1.5;
$visiterLongitude = 2.5;
STUB
);
chdir($temp);
require $temp . '/config.php';
$connection = $conn ?? $con ?? null;
if (!$connection || $connection->query('SELECT 1')->fetch_row()[0] != 1) throw new RuntimeException('Configuration connection failed');
if (($argv[2] ?? '') === 'visitor') {
    $row = $connection->query('SELECT visiterCity FROM visiter')->fetch_assoc();
    if (!$row || $row['visiterCity'] !== "CI O'Example") throw new RuntimeException('Prepared insert failed');
    session_write_close();
    require $temp . '/config.php';
    if ((int)$conn->query('SELECT COUNT(*) FROM visiter')->fetch_row()[0] !== 1) throw new RuntimeException('Prepared update duplicated visitor');
}
echo "PASS: configured MySQL connection and applicable prepared visitor writes\n";

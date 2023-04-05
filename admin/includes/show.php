<?php
include('config.php');
$q = $_GET['q'];
$query = mysqli_query($con, "SELECT * FROM responses WHERE id='" . $q . "'");

while ($row = mysqli_fetch_array($query)) {
?> <p class="text-right">Replyed On : <?php echo date('d M, Y ',strtotime($row['PostingDate'])); ?> (<?php include("../../include/get_time.php"); ?>)</p>
    <p><?php echo $row['replyBody']; ?></p>
<?php

}
?>
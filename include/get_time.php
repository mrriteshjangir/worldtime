<?php
$datt = date("m/d/Y h:i:s a", time());
$dat = new DateTime($datt);
if (!isset($row["UpdationDate"])) {
    $da = new DateTime($row["PostingDate"]);
} else {
    $da = new DateTime($row["UpdationDate"]);
}

$in = $dat->diff($da);

$year = $in->format("%y");
$mon = $in->format("%m");

$date = date("Y-m-d", strtotime($row["PostingDate"]));

$day = $in->format("%a");
$hour = $in->format("%h");
$min = $in->format("%i");
$sec = $in->format("%s");

if ($year == "0") {
    if ($mon == "0") {
        if ($day == "0") {
            if ($hour == "0") {
                if ($min == "0") {
                    echo $sec . " Sec Ago ";
                } else {
                    echo $min . " Min Ago ";
                }
            } else {
                echo $hour . " Hours Ago ";
            }
        } else {
            echo $day . " Days Ago ";
        }
    } else {
        echo $date . " ( " . $mon . " Months Ago )";
    }
} else {
    echo $date . " ( " . $year . " Year Ago )";
}
?>
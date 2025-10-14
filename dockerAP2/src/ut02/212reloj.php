<?php
$hour = 2;
$min = 13;
$seg = 53;

while (true) {
    printf("%02d:%02d:%02d<br>", $hour, $min, $seg);
    
    $seg++;
    if ($seg == 60) {
        $seg = 0;
        $min++;
    }
    if ($min == 60) {
        $min = 0;
        $hour++;
    }
    if ($hour == 24) {
        $hour = 0;
    }
    
}
?>
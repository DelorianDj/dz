<?php
$carsSpeeds = [
    95,
    140,
    78,
];
$sumSpeed = 0;
$cars = 0;
foreach ($carsSpeeds as  $speed ) {
    $sumSpeed += $speed;
    $cars++;
}
echo $gonka = $sumSpeed / $cars;
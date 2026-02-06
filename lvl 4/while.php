<?php
$a = 345;
$b = [];
while  ($a <= 357) {
    if($a %2 == 0) {
     $b[] = $a;
    }
    $a++;
}
foreach ($b as $c) {
echo $c . ' , ';
}




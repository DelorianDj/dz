<?php
$otchim = [67, 52, 42, 141, 60, 122, 403,];
function pizdec( $pizda, $hui)
{
foreach ($pizda as $huina) {
    if ($huina === $hui) {
        return true;
    }
}
return false;
}
echo pizdec ($otchim , 42) ."\n";


function Dima($pipka, $cheshka)
{
    $cow = 0;
    foreach ($pipka as $siska) {
        if ($siska == $cheshka) {
            $cow++;
        }
    }
    return $cow;
}

echo dima([1, 2, 1, 3], 2);
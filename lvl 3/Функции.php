<?php
// 1
function blayt($x, $y)
{
    return $x + $y;
}
$a = 15;
$b = 123;
$z = 76;
echo blayt($a, $b) . "\n";

// 1
function dimasik(float $x, float $y, float $z)
{
    if ($x < $y && $x < $z ){
        return $x;
    }
    if ($y < $z) {
        return $y;
    }
    return $z;
}

echo  dimasik(10,20, 30 ) . "\n";

// 2
function siska( &$x, int &$y )
{
    $x = 2 * $x;
    $y = 2 * $y;
}

$a = 5;
$b = 10;

siska($a, $b);

echo $a . " и " . $b . "\n";

//3
function pivasik( int $n)
{
if ($n === 0){
    return 1;
}
return $n * pivasik( $n - 1 );
}
echo  pivasik(4) . "\n";


//4
function vanya( int $x){
    if ($x === 0){
        echo $x;
        return;
    }
    vanya($x -1);
    echo ',' . $x . "\n";
}
echo  vanya(12) . "\n";



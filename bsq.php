<?php

function loadmap($file)
{
    $file = fopen($file, 'r');
    $map = [];
    $find = [];
    while (($line = fgets($file)) !== false) {
        $map[] = str_split(trim($line));
        $str = preg_replace('/\./', '1', $line);
        $str = preg_replace('/o/', '0', $str);
        $find[] = str_split(trim($str));
    }
    return $find;
}

$find = loadmap($argv[1]);
function max_square($find)
{

    foreach ($find as $keyl => $line) {
        if ($keyl > 1) {
            foreach ($line as $keyv => $val) {
                if ($keyv > 0 && $val != 0) {
                    // echo $val;
                    // echo ' valeur adjacente : ' . $find[$keyl][$keyv - 1] . '. ' . $find[$keyl - 1][$keyv] . ' . ' . $find[$keyl - 1][$keyv - 1] . ' min =>' . min($find[$keyl][$keyv - 1], $find[$keyl - 1][$keyv], $find[$keyl - 1][$keyv - 1]) + 1 . PHP_EOL;
                    $find[$keyl][$keyv] = min(
                        $find[$keyl][$keyv - 1],
                        $find[$keyl - 1][$keyv],
                        $find[$keyl - 1][$keyv - 1]
                    ) + 1;
                }
            }
        }

    }

    return $find;
}

$found = max_square($find);

function print_x($find, $file)
{
    $file = fopen($file, 'r');
    $map = [];
    while (($line = fgets($file)) !== false) {
        array_push($map, str_split(trim($line)));
    }

    $max = 0;
    $lgt = count($find);
    for ($i = 1; $i < $lgt; $i++) {
        if ($max < max($find[$i])) {
            $max = max($find[$i]);
            $tabi = $i;
            $tabj = array_search($max, $find[$i]);
        }
    }

    // echo 'found ' . $max;
    // echo ' j ' . $tabj;
    // echo ' i' . $tabi ;

    // print_r($find);

    for ($i = ($tabi - $max) + 1; $i <= $tabi; $i++) {
        if ($i != 0) {
            for ($j = ($tabj - $max) + 1; $j <= $tabj; $j++) {
                $map[$i][$j] = 'x';
            }
        }
    }

    foreach ($map as $ligne) {
        foreach ($ligne as $v) {
            echo $v;
        }
        echo PHP_EOL;
    }

}

print_x($found, $argv[1]);
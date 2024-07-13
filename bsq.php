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

    foreach ($find as $keyl => $line) {
        if ($keyl > 1) {
            foreach ($line as $keyv => $val) {
                if ($keyv > 0 && $val != 0) {
                    echo $val;
                    echo ' valeur adjacente : ' . $find[$keyl][$keyv - 1] . '. ' . $find[$keyl - 1][$keyv] . ' . ' . $find[$keyl - 1][$keyv - 1] . ' min =>' . min($find[$keyl][$keyv - 1], $find[$keyl - 1][$keyv], $find[$keyl - 1][$keyv - 1]) + 1 . PHP_EOL;
                    $find[$keyl][$keyv] = min($find[$keyl][$keyv - 1], $find[$keyl - 1][$keyv], $find[$keyl - 1][$keyv - 1]) + 1;
                }
            }
            echo PHP_EOL;
        }

    }

    print_r($find);
}

loadmap($argv[1]);


<?php

function loadMap($file)
{
    $fileHandle = fopen($file, 'r');
    $map = [];
    $find = [];

    while (($line = fgets($fileHandle)) !== false) {
        $map[] = str_split(trim($line));
        $str = preg_replace('/\./', '1', $line);
        $str = preg_replace('/o/', '0', $str);
        $find[] = str_split(trim($str));
    }

    fclose($fileHandle);
    return $find;
}

function maxSquare($find)
{
    foreach ($find as $keyl => $line) {
        if ($keyl > 1) {
            foreach ($line as $keyv => $val) {
                if ($keyv > 0 && $val != 0) {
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

function printX($find, $file)
{
    $fileHandle = fopen($file, 'r');
    $map = [];

    while (($line = fgets($fileHandle)) !== false) {
        $map[] = str_split(trim($line));
    }

    fclose($fileHandle);

    $max = 0;
    $lgt = count($find);

    for ($i = 1; $i < $lgt; $i++) {
        if ($max < max($find[$i])) {
            $max = max($find[$i]);
            $tabi = $i;
            $tabj = array_search($max, $find[$i]);
        }
    }

    for ($i = ($tabi - $max) + 1; $i <= $tabi; $i++) {
        if ($i != 0) {
            for ($j = ($tabj - $max) + 1; $j <= $tabj; $j++) {
                $map[$i][$j] = 'x';
            }
        }
    }

    foreach ($map as $line) {
        $bool = false;
        foreach ($line as $k => $v) {
            if($k > 0){
                echo $v;
                $bool = true;
            }

        }
        if($bool){
            echo PHP_EOL;

        };
    }
}

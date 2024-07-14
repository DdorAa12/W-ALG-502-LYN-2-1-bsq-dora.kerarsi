<?php

include 'function.php';

$file = $argv[1];
$find = loadMap($file);
$found = maxSquare($find);
printX($found, $file);

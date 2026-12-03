<?php

$program = str_split(trim(file_get_contents("input.txt")), 1);

$pattern = ['r', 'o', 'y', 'g', 'b', 'v'];
$currentPosition = 0;
$totalMoves = 0;

foreach ($program as $colour) {
    $moves = 0;
    while ($moves == 0 || $colour != $pattern[$currentPosition]) {
        $currentPosition = ($currentPosition + 1) % count($pattern);
        $moves++;
    }
    $totalMoves += $moves;
}

echo "Total moves: $totalMoves\n";


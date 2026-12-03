<?php

$program = str_split(trim(file_get_contents("input.txt")), 1);

$pattern = ['r', 'o', 'y', 'g', 'b', 'v'];
$patternLength = count($pattern);
$count = array_count_values($program);
$sorted = [];

for ($i = $patternLength; $i > 0; $i--) {
    $colour = $pattern[$i % $patternLength];

    if (isset($count[$colour])) {
        for ($c = 0; $c < $count[$colour]; $c++) {
            $sorted[] = $colour;
        }
    }
}

$currentPosition = 0;
$totalMoves = 0;

foreach ($sorted as $colour) {
    $moves = 0;
    while ($moves == 0 || $colour != $pattern[$currentPosition]) {
        $currentPosition = ($currentPosition + 1) % count($pattern);
        $moves++;
    }
    $totalMoves += $moves;
}

echo "Total moves: $totalMoves\n";


<?php

$input = explode("\n", trim(file_get_contents("input.txt")));

$instructions = array_map(function($instruction) {
    $match = [];
    preg_match('/(^\d+)\-(\d+(?:,\d+)*)$/', $instruction, $match);

    return [
        (int) $match[1] => array_map('intval', explode (',', $match[2]))
    ];
}, $input);


$connections = [];

foreach ($instructions as $instruction) {
    foreach ($instruction as $light => $cons) {
        foreach ($cons as $con) {
            $connections[$light][] = $con;
            $connections[$con][] = $light;
        }
    }
}

$corners = array_keys(array_filter($connections, fn($cons) => count($cons) == 2));

$distances = [];
for ($i = 0; $i < 4; $i++) {
    $d = [];
    calcDistances($corners[$i], $connections, $d);
    $distances[$i] = $d;
}

$minWidth = [];
foreach($distances as $c => $d) {
    foreach ($corners as $cIdx => $corner) {
        if ($c == $cIdx) { continue; }
        if (!isset($minWidth['distance']) || $d[$corner] < $minWidth['distance']) {
            $minWidth['distance'] = $d[$corner];
            $minWidth['corners'] = [
                $c => $corners[$c],
                $cIdx => $corner
            ];
        }
    }
}

$adjacentCorner1 = $distances[array_keys($minWidth['corners'])[0]];
$adjacentCorner2 = $distances[array_keys($minWidth['corners'])[1]];
$grid = [];

foreach ($connections as $light => $con) {
    $distanceFromCorner1 = $adjacentCorner1[$light];
    $distanceFromCorner2 = $adjacentCorner2[$light];

    $row = (($distanceFromCorner1 + $distanceFromCorner2) - $minWidth['distance']) / 2;
    $grid[$row][$distanceFromCorner1 - $row] = $light;
}

ksort($grid);
foreach ($grid as &$g) {
    ksort($g);
}

//Using the given location of the 3 lights, rotate/flip the grid to obtain correct orientation

$knownLights = [
    1 => ['x' => 47, 'y' => 30],
    2 => ['x' => 29, 'y' => 59],
    3 => ['x' => 56, 'y' => 35],
];

$positions = [];
for ($row = 0; $row < count($grid); $row++) {
    for ($col = 0; $col < count($grid[$row]); $col++) {
        $light = $grid[$row][$col];

        if (in_array($light, [1,2,3])) {
            $positions[$light] = ['x' => $col, 'y' => $row];
        }
    }
}

if ($positions[1]['x'] - $positions[2]['x'] != $knownLights[1]['x'] - $knownLights[2]['x'] ||
    $positions[2]['x'] - $positions[3]['x'] != $knownLights[2]['x'] - $knownLights[3]['x'] ||
    $positions[1]['x'] - $positions[3]['x'] != $knownLights[1]['x'] - $knownLights[3]['x']) {
    //grid needs rotating
    //
    //  1--2--3
    //  |  |  |
    //  4--5--6
    //  |  |  |
    //  7--8--9
    //
    //  becomes
    //
    //  7--4--1
    //  |  |  |
    //  8--5--2
    //  |  |  |
    //  9--6--3
    //
    // Not implemented, as (by chance based on the initial corners selected) this wasn't needed
}

if ($positions[2]['x'] > $positions[1]['x'] && $positions[1]['x'] > $positions[3]['x']) {
    //grid needs flipping on x axis
    $flippedGrid = [];

    for ($row = 0; $row < count($grid); $row++) {
        for ($col = 0; $col < count($grid[$row]); $col++) {
            $light = $grid[$row][$col];
            $flippedGrid[$row] = [];
            $flippedGrid[$row][count($grid($row)) - 1 - $col] = $light;
        }
    }
    $grid = $flippedGrid;
}

if ($positions[1]['y'] > $positions[3]['y'] && $positions[3]['y'] > $positions[2]['y']) {
    //grid needs flipping on y axis
    $flippedGrid = [];

    for ($row = 0; $row < count($grid); $row++) {
        for ($col = 0; $col < count($grid[$row]); $col++) {
            $light = $grid[$row][$col];
            $flippedGrid[count($grid) - 1 - $row] = [];
            $flippedGrid[count($grid) - 1 - $row][$col] = $light;
        }
    }
    $grid = $flippedGrid;
}

//Now the grid is orientated correctly, calculate offsets

$offset = [];
$light2026Position = [];
for ($row = 0; $row < count($grid); $row++) {
    for ($col = 0; $col < count($grid[$row]); $col++) {
        $light = $grid[$row][$col];

        if ($light == 2026) {
            $light2026Position = ['x' => $col, 'y' => $row];
        }

        if ($light == 1) {
            $offset['x'] = $knownLights[1]['x'] - $col;
            $offset['y'] = $knownLights[1]['y'] - $row;
        }
    }
}

echo "light 2026 position: x => " . $light2026Position['x'] + $offset['x'] . ", y => " . $light2026Position['y'] + $offset['y'] . "\n";

function calcDistances($startLight, $connections, &$distances) {
    $dist = 0;
    $q = [$startLight];

    while (!empty($q)) {
        $lights = $q;
        $q = [];

        foreach ($lights as $l) {
            $distances[$l] = $dist;
            foreach ($connections[$l] as $c) {
                if (!isset($distances[$c])) {
                    $q[$c] = $c;
                }
            }
        }
        $dist++;
    }
}


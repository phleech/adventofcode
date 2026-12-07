<?php

$input = explode("\n", trim(file_get_contents("input.txt")));

$instructions = array_map(function($instruction) {
    $match = [];
    preg_match('/(^\d+)\-(\d+(?:,\d+)*)$/', $instruction, $match);

    return [(int) $match[1] => array_map('intval', explode (',', $match[2]))];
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

echo "id of middle light: " . array_keys(array_intersect_assoc($distances[0], $distances[1], $distances[2], $distances[3]))[0] . "\n";

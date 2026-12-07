<?php

$instructions = explode("\n", trim(file_get_contents("input.txt")));
$locations = [];

find('SHOVEL', $instructions, $locations);
echo "SHOVEL is at x:" . $locations['SHOVEL']['x'] . ", y: " . $locations['SHOVEL']['y'] . "\n";

function find($subject, $instructions, &$locations) {
    foreach ($instructions as $instruction) {
        $matches = 0;
        if (preg_match('/(^[A-Z]+) is at (\d+),(\d+)$/', $instruction, $matches)) {
            $locations[$matches[1]] = ['x' => (int) $matches[2], 'y' => (int) $matches[3]];
            if ($matches[1] == $subject) {
                return;
            }
        }

        if (preg_match('/(^[A-Z]+) is ([+-])(\d+),([+-])(\d+) from ([A-Z]+)$/', $instruction, $matches)) {
            if ($matches[1] == $subject) {
                if (!isset($cache[$matches[6]])) {
                    find($matches[6], $instructions, $locations);
                }

                $startLoc = $locations[$matches[6]];
                $l = [];
                if ($matches[2] == '+')  {
                    $l['x'] = $startLoc['x'] + (int) $matches[3];
                }
                if ($matches[2] == '-')  {
                    $l['x'] = $startLoc['x'] - (int) $matches[3];
                }

                if ($matches[4] == '+')  {
                    $l['y'] = $startLoc['y'] + (int) $matches[5];
                }
                if ($matches[4] == '-')  {
                    $l['y'] = $startLoc['y'] - (int) $matches[5];
                }

                $locations[$matches[1]] = $l;
                return;
            }
        }

        if (preg_match('/(^[A-Z]+) is between ([A-Z]+) and ([A-Z]+)$/', $instruction, $matches)) {
            if ($matches[1] == $subject) {
                if (!isset($locations[$matches[2]])) {
                    find($matches[2], $instructions, $locations);
                }

                if (!isset($locations[$matches[3]])) {
                    find($matches[3], $instructions, $locations);
                }

                $startLocA = $locations[$matches[2]];
                $startLocB = $locations[$matches[3]];
                $l = [
                    'x' => (($startLocA['x'] + $startLocB['x']) / 2),
                    'y' => (($startLocA['y'] + $startLocB['y']) / 2),
                ];

                $locations[$matches[1]] = $l;
                return;
            }
        }
    }
}


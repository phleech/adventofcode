<?php

$input = explode("\n", trim(file_get_contents("input.txt")));

$grid = array_map(fn($row): array => str_split($row, 1), $input);
$squares = 0;

for ($curRowId = 0; $curRowId < count($grid); $curRowId++) {
    for ($curColId = 0; $curColId < count($grid[$curRowId]); $curColId++) {
        $curCell = $grid[$curRowId][$curColId];

        if ($curCell != '#') { continue; }

        for ($searchColId = $curColId + 1; $searchColId < count($grid[$curRowId]); $searchColId++) {
            if ($grid[$curRowId][$searchColId] != '#') { continue; }

            //We have found another tree on this row, get distance between trees on this
            //row and see if trees appear on same column on other rows of equal distance
            //away

            $distance = $searchColId - $curColId;

            if ($curRowId + $distance >= count($grid)) { continue; }
            if ($grid[$curRowId + $distance][$curColId] != '#') { continue; }
            if ($grid[$curRowId + $distance][$searchColId] != '#') { continue; }
            $squares++;
        }
    }
}

echo "number of squares: $squares\n";

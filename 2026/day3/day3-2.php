<?php

$input = explode("\n", trim(file_get_contents("input.txt")));

$grid = array_map(fn($row): array => str_split($row, 1), $input);
$squares = 0;

for ($curRowId = 0; $curRowId < count($grid); $curRowId++) {
    for ($curColId = 0; $curColId < count($grid[$curRowId]); $curColId++) {
        $curCell = $grid[$curRowId][$curColId];

        if ($curCell != '#') { continue; }

        //Found tree at Origin

        for ($searchRowId = $curRowId; $searchRowId < count($grid); $searchRowId++) {
            for ($searchColId = $curColId; $searchColId < count($grid[$curRowId]); $searchColId++) {
                if ($searchRowId == $curRowId && $searchColId == $curColId) { continue; }
                if ($grid[$searchRowId][$searchColId] != '#') { continue; }

                //Found a matching tree at Search

                $colDistance = $searchColId - $curColId;
                $rowDistance = $searchRowId - $curRowId;

                if ($rowDistance == 0) {
                    //Trees at Origin and Search might be forming a NON rotated square

                    if ($curRowId + $colDistance >= count($grid)) { continue; }
                    if ($grid[$curRowId + $colDistance][$curColId] != '#') { continue; }
                    if ($grid[$curRowId + $colDistance][$searchColId] != '#') { continue; }

                    //Found a NON rotated square of trees
                    $squares++;
                    continue;
                }

                if ($colDistance == 0) { continue; }

                //Trees at Origin and Search might be forming a rotated square

                if ($searchRowId + $colDistance >= count($grid)) { continue; }
                if ($searchColId - $rowDistance >= count($grid[$curRowId])) { continue; }

                if ($searchRowId + $colDistance - $rowDistance < 0) { continue; }
                if ($searchColId - $rowDistance - $colDistance < 0) { continue; }

                if ($grid[$searchRowId + $colDistance][$searchColId - $rowDistance] != '#') { continue; }
                if ($grid[$searchRowId + $colDistance - $rowDistance][$searchColId - $rowDistance - $colDistance] != '#') { continue; }

                //Found a rotated square of trees
                $squares++;
            }
        }
    }
}

echo "number of squares: $squares\n";

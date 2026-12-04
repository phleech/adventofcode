<?php

$input = [str_replace("\n", '', trim(file_get_contents("input.txt")))];
$barcodes = array_map(fn($row): array => str_split($row, 1), $input);

$minInstructions = [];

foreach ($barcodes as $barcode) {
    for ($mod = 1; $mod <= count($barcode); $mod++) {
        //$mod is the modulus (i.e the number of groups we're splitting this barcode into)
        $split = [];
        for ($j = 0; $j < count($barcode); $j++) {
            //$j is a pointer to each barcode colour
            $split[$j % $mod][] = $barcode[$j];
        }

        $match = true;
        foreach ($split as $group) {
            $groupExcludingWildcards = array_filter($group, fn($g) => $g != '?');

            if (count(array_unique($groupExcludingWildcards)) > 1) {
                $match = false;
            }
        }

        if ($match) {
            $minInstructions[] = $mod;
            continue(2);
            //if all colours in a group match each other (exclude wildcards '?')
            //then the shortest chain has been found
        }
    }
}

echo "total number of instructions: " . array_sum($minInstructions) . "\n";

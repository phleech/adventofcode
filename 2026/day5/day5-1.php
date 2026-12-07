<?php

$sum = [];

$buttons = ['[bksp]', '[9]', '[oct]', '[*6]', '[8]', '[/2]', '[*7]', '[1->9]', '[0->5]'];


$instructions = [];
generateInstructions($buttons, 3, [], $instructions);

foreach ($instructions as $instruction) {
    $tot = 0;
    foreach ($instruction as $button) {
        $matches;
        if (preg_match('/\[(\d)\]/', $button, $matches)) {  // [9]
            if ($tot === 0) {
                $tot = $matches[1];
                continue;
            }

            $tot = $tot . $matches[1];
            continue;
        }

        if (preg_match('/\[\*(\d)\]/', $button, $matches)) {  // [*9]
            $tot = $tot * $matches[1];
            continue;
        }

        if (preg_match('/\[\/(\d)\]/', $button, $matches)) {  // [/2]
            $tot = (int) ($tot / $matches[1]);
            continue;
        }

        if (preg_match('/\[(\d)\->(\d)\]/', $button, $matches)) {  // [1->9]
            $tot = (int) (str_replace([$matches[1]], [$matches[2]], $tot));
            continue;
        }

        if (preg_match('/\[oct\]/', $button, $matches)) {  // [*9]
            $tot = (int) decoct($tot);
            continue;
        }

        if (preg_match('/\[bksp\]/', $button, $matches)) {  // [*9]
            $tot = (int) ($tot / 10);
            continue;
        }
    }

    $sum[$tot] = $tot;
}

function generateInstructions($buttons, $max, $current, &$results) {
    if (!empty($current)) {
        $results[] = $current;
    }

    if (count($current) === $max) {
        return;
    }

    foreach ($buttons as $button) {
        $next = $current;
        $next[] = $button;
        generateInstructions($buttons, $max, $next, $results);
    }
}

echo "total: " . array_sum($sum) . "\n";

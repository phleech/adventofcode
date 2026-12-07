<?php

$buttons = ['[bksp]', '[9]', '[oct]', '[*6]', '[8]', '[/2]', '[*7]', '[1->9]', '[0->5]'];
$numbers = [0 => 0];

do {
    $changed = false;
    foreach ($buttons as $button) {
        if (preg_match('/\[(\d)\]/', $button, $matches)) {  // [9]
            $newNumbers = $numbers;
            foreach ($numbers as $number) {
                if ($number === 0) {
                    if (!isset($newNumbers[$matches[1]])) {
                        $changed = true;
                    }
                    $newNumbers[$matches[1]] = $matches[1];
                } else {
                    if ((int) ($number . $matches[1]) <= 9999) {
                        if (!isset($newNumbers[(int) ($number . $matches[1])])) {
                            $changed = true;
                        }
                        $newNumbers[(int) ($number . $matches[1])] = (int) ($number . $matches[1]);
                    }
                }
            }
            $numbers = $newNumbers;
        }

        if (preg_match('/\[\*(\d)\]/', $button, $matches)) {  // [*9]
            $newNumbers = $numbers;
            foreach ($numbers as $number) {
                if ((int) ($number * $matches[1]) <= 9999) {
                    if (!isset($newNumbers[(int) ($number * $matches[1])])) {
                        $changed = true;
                    }
                    $newNumbers[(int) ($number * $matches[1])] = (int) ($number * $matches[1]);
                }
            }
            $numbers = $newNumbers;
        }

        if (preg_match('/\[\/(\d)\]/', $button, $matches)) {  // [/2]
            $newNumbers = $numbers;
            foreach ($numbers as $number) {
                if ((int) ($number / $matches[1]) <= 9999) {
                    if (!isset($newNumbers[(int) ($number / $matches[1])])) {
                        $changed = true;
                    }
                    $newNumbers[(int) ($number / $matches[1])] = (int) ($number / $matches[1]);
                }
            }
            $numbers = $newNumbers;
        }

        if (preg_match('/\[(\d)\->(\d)\]/', $button, $matches)) {  // [1->9]
            $newNumbers = $numbers;
            foreach ($numbers as $number) {
                if ((int) str_replace([$matches[1]], [$matches[2]], $number) <= 9999) {
                    if (!isset($newNumbers[(int) str_replace([$matches[1]], [$matches[2]], $number)])) {
                        $changed = true;
                    }
                    $newNumbers[(int) str_replace([$matches[1]], [$matches[2]], $number)] = (int) str_replace([$matches[1]], [$matches[2]], $number);
                }
            }
            $numbers = $newNumbers;
        }

        if (preg_match('/\[oct\]/', $button, $matches)) {  // [oct]
            $newNumbers = $numbers;
            foreach ($numbers as $number) {
                if ((int) decoct($number) <= 9999) {
                    if (!isset($newNumbers[(int) decoct($number)])) {
                        $changed = true;
                    }
                    $newNumbers[(int) decoct($number)] = (int) decoct($number);
                }
            }
            $numbers = $newNumbers;
        }

        if (preg_match('/\[bksp\]/', $button, $matches)) {  // [bksp]
            $newNumbers = $numbers;
            foreach ($numbers as $number) {
                if ((int) ($number / 10) <= 9999) {
                    if (!isset($newNumbers[(int) ($number / 10)])) {
                        $changed = true;
                    }
                    $newNumbers[(int) ($number / 10)] = (int) ($number / 10);
                }
            }
            $numbers = $newNumbers;
        }
    }
} while ($changed);

echo "total: " . array_sum($numbers) . "\n";

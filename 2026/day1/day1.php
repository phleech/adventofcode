<?php

$ids = explode("\n", trim(file_get_contents("input.txt")));

$count = array_count_values($ids);
arsort($count);

$frequent = array_keys(array_slice($count, 0, 3, true));
$infrequent = array_keys(array_slice($count, count($count) - 3, 3, true));

echo "Part 1 answer: " . array_reduce($frequent, fn($c, $i) => $c * $i, 1) . "\n";
echo "Part 2 answer: " . array_reduce($infrequent, fn($c, $i) => $c * $i, 1) . "\n";


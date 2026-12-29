<?php

// Yesterday's boxing results and the next cards. Works on the free key.
// Run: BOXING_API_KEY=... php examples/quickstart.php
declare(strict_types=1);

use BoxingApi\Client;

require is_file(__DIR__ . '/../vendor/autoload.php') ? __DIR__ . '/../vendor/autoload.php' : __DIR__ . '/../src/autoload.php';

$boxing = new Client();

echo "Yesterday\n";
foreach ($boxing->results->yesterday()->items() as $bout) {
    [$a, $b] = [$bout['a'], $bout['b']];
    if ($bout['winner']) {
        [$won, $lost] = $bout['winner']['id'] === $a['id'] ? [$a, $b] : [$b, $a];
        echo "  {$won['name']} beat {$lost['name']}, ", trim("{$bout['method']} {$bout['round']}") ?: 'method not known', "\n";
    } else {
        echo "  {$a['name']} and {$b['name']}: ", strtr($bout['outcome'] ?? 'result not known', '_', ' '), "\n";
    }
}

echo "\nComing up\n";
foreach ($boxing->cards->list()->items(10) as $card) {
    echo "  {$card['date']}  ", implode(', ', array_filter([$card['name'], $card['venue'], $card['city']])), "\n";
}

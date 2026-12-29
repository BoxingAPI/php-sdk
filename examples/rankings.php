<?php

// The champion and contenders of a division, body by body. Works on the free key.
// Run: BOXING_API_KEY=... php examples/rankings.php heavyweight
declare(strict_types=1);

use BoxingApi\Client;

require is_file(__DIR__ . '/../vendor/autoload.php') ? __DIR__ . '/../vendor/autoload.php' : __DIR__ . '/../src/autoload.php';

$boxing = new Client();

$division = $argv[1] ?? 'heavyweight';
foreach (['wbc', 'wba', 'ibf', 'wbo'] as $body) {
    foreach ($boxing->rankings->list($body, $division, women: false) as $table) {
        echo "\n", strtoupper($body), " {$table['division']}, {$table['month']}\n  C  ", $table['champion']['name'] ?? 'vacant', "\n";
        foreach (array_slice($table['entries'], 0, 10) as $row) {
            printf(" %2s  %s\n", $row['rank'], $row['name']);
        }
    }
}

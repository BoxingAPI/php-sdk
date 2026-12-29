<?php

// Knockouts, stoppages and decisions, year by year. Needs the Archive plan.
// Run: BOXING_API_KEY=... php examples/how-fights-end.php 2010
declare(strict_types=1);

use BoxingApi\Client;

require is_file(__DIR__ . '/../vendor/autoload.php') ? __DIR__ . '/../vendor/autoload.php' : __DIR__ . '/../src/autoload.php';

$boxing = new Client();

$since = (int) ($argv[1] ?? 2010);
printf("%-6s %7s %8s %16s\n", 'Year', 'Bouts', 'Stopped', 'Split decisions');
foreach ($boxing->stats->methods(from_year: $since) as $y) {
    printf("%-6s %7d %7.1f%% %16d\n", $y['year'], $y['bouts'], 100 * ($y['stoppage_share'] ?? 0), $y['sd']);
}
echo "\nThe round a stoppage comes in\n";
foreach ($boxing->stats->rounds(from_year: $since) as $r) {
    $share = 100 * ($r['share'] ?? 0);
    printf("  %2d  %s %.1f%%\n", $r['round'], str_repeat('#', (int) round($share)), $share);
}

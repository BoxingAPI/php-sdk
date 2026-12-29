<?php

// A fighter's record and last ten bouts. Needs the Live plan.
// Run: BOXING_API_KEY=... php examples/fighter-record.php "naoya inoue"
declare(strict_types=1);

use BoxingApi\Client;

require is_file(__DIR__ . '/../vendor/autoload.php') ? __DIR__ . '/../vendor/autoload.php' : __DIR__ . '/../src/autoload.php';

$boxing = new Client();

$name = $argv[1] ?? 'naoya inoue';
$found = $boxing->fighters->list($name)->rows();
if (!$found) {
    exit("No fighter found for $name\n");
}
$fighter = $boxing->fighters->get($found[0]['id']);
$r = $fighter['record'];
echo "{$fighter['name']}: {$r['wins']} wins, {$r['losses']} losses, {$r['draws']} draws, {$r['wins_inside_distance']} inside the distance\n\n";
foreach ($boxing->fighters->bouts($fighter['id'], 'professional')->items(10) as $bout) {
    $other = $bout['a']['id'] === $fighter['id'] ? $bout['b'] : $bout['a'];
    $said = match (true) {
        $bout['winner'] !== null => $bout['winner']['id'] === $fighter['id'] ? 'beat' : 'lost to',
        $bout['outcome'] === 'draw' => 'drew with',
        default => strtr($bout['outcome'] ?? 'not known', '_', ' ') . ' v',
    };
    echo "  {$bout['date']}  $said {$other['name']}, {$bout['method']} {$bout['round']}\n";
}

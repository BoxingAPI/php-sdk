<?php

// php tests/run.php   The answers are made up here, so it needs no key, no network and nothing installed.
declare(strict_types=1);

use BoxingApi\Client;
use BoxingApi\Exception\{ApiException, AuthenticationException, ClientException, ConnectionException, NotFoundException, QuotaExceededException, RateLimitException, ServerException, UpgradeRequiredException, ValidationException};

require __DIR__ . '/../src/autoload.php';
set_error_handler(static fn (int $n, string $s, string $f, int $l) => throw new ErrorException($s, 0, $n, $f, $l));

$bad = 0;
$asked = $waits = [];
function check(string $what, bool $ok, mixed $more = null): void
{
    global $bad;
    $bad += (int) !$ok;
    echo $ok ? 'ok    ' : 'BAD   ', $what, $ok || $more === null ? '' : '  ' . json_encode($more), "\n";
}
function ok(mixed $data, array $meta = [], array $headers = []): array
{
    return [200, $headers, json_encode(['data' => $data, 'meta' => (object) $meta])];
}
function no(int $status, string $code, array $more = [], array $headers = []): array
{
    return [$status, $headers, json_encode(['error' => ['code' => $code, 'message' => "Said $code."] + $more])];
}
/** A client that gets these answers in turn, and the last one from then on. Null is a lost connection. */
function client(?array ...$answers): Client
{
    global $asked, $waits;
    $asked = $waits = [];
    return new Client('test-key', 'https://x.test', transport: function (string $url, array $headers) use ($answers) {
        global $asked;
        $asked[] = [$url, $headers];
        return $answers[min(count($asked), count($answers)) - 1] ?? throw new ConnectionException('Connection was reset');
    }, sleep: function (float $s) {
        global $waits;
        $waits[] = $s;
    });
}
function thrown(callable $f): ?Throwable
{
    try {
        $f();
        return null;
    } catch (Throwable $e) {
        return $e;
    }
}
$urls = static function (): array {
    global $asked;
    return array_map(static fn ($a) => substr($a[0], 14), $asked);
};

$c = client(ok(['name' => 'Müller', 'n' => 1], ['count' => 2], ['x-ratelimit-remaining' => '9', 'x-quota-remaining' => '49']));
$r = $c->bouts->get('id_1');
check('an answer reads like an array', $r['name'] === 'Müller' && isset($r['n']) && !isset($r['no']) && count($r) === 2 && $r->meta['count'] === 2 && json_encode($r) === json_encode($r->data));
check('the key goes in its header', in_array('Authorization: Bearer test-key', $asked[0][1], true) && !str_contains($asked[0][0], 'test-key'));
check('the limits of the last answer are kept', $c->limits()['remaining'] === 9 && $c->limits()['quota_remaining'] === 49 && $c->limits()['limit'] === null, $c->limits());
check('the key does not show in a dump', !str_contains(print_r($c, true), 'test-key'));
check('an answer cannot be changed', thrown(function () use ($r) { $r['name'] = 'x'; }) instanceof LogicException);

$c = client(ok([]));
$c->get('/any/{id}', ['id' => 'a/b c', 'from' => new DateTimeImmutable('2026-01-02 23:00'), 'women' => false, 'line' => 6.5, 'many' => ['a', 'b'], 'none' => null]);
check('dates, true and false, lists and blanks', $urls() === ['/any/a%2Fb%20c?from=2026-01-02&women=false&line=6.5&many=a%2Cb'], $urls());
check('an empty id is refused before anything is sent', thrown(fn () => $c->bouts->get('')) instanceof InvalidArgumentException && count($asked) === 1);

$pages = [ok([['n' => 1], ['n' => 2]], ['next_cursor' => 'b']), ok([['n' => 3]], ['next_cursor' => 'c']), ok([['n' => 4]], ['next_cursor' => null])];
$r = client(...$pages)->bouts->list(from: '2026-01-01');
check('items() goes through every page', array_column(iterator_to_array($r->items()), 'n') === [1, 2, 3, 4] && $urls()[1] === '/v1/bouts?cursor=b&from=2026-01-01', $urls());
$r = client(...$pages)->bouts->list();
check('and stops where it is told to', count(iterator_to_array($r->items(2))) === 2 && count($asked) === 1 && iterator_to_array($r->items(0)) === []);
$r = client(...$pages)->bouts->list();
check('pages() gives the pages', count(iterator_to_array($r->pages())) === 3 && count($r) === 2);
$r = client(ok([['n' => 1]], ['next_cursor' => 'y']), ok([], ['next_cursor' => 'y']))->bouts->list();
check('a cursor that never moves on does not loop for ever', count(iterator_to_array($r->items())) === 1 && count($asked) === 2);
$r = client(ok(['total' => 2, 'bouts' => [['n' => 1]]], ['next_cursor' => 'b']), ok(['total' => 2, 'bouts' => [['n' => 2]]]))->get('/v1/any');
check('rows beside other details are walked too', count(iterator_to_array($r->items())) === 2 && $r['total'] === 2);
$c = client(ok([['n' => 1]], ['page' => 1, 'next_page' => 2]), ok([['n' => 2]], ['page' => 2, 'next_page' => null]));
check('a list that only counts its pages is walked by number', count(iterator_to_array($c->judges->list(min_cards: 300)->items())) === 2 && $urls()[1] === '/v1/judges?page=2&min_cards=300', $urls());
$c = client(ok([['n' => 1]], ['next_page' => 2]), ok([], ['next_page' => 3]));
check('and an empty page ends it', count(iterator_to_array($c->judges->list()->items())) === 1 && count($asked) === 2);
$c = client(ok([['n' => 1]], ['next_page' => 2, 'next_cursor' => null]));
check('a cursor goes before a page number', $c->bouts->list()->next() === null && count($asked) === 1);
$c = client(ok(['meetings' => 2, 'bouts' => [['n' => 1], ['n' => 2]]]));
check('meetings are walked beside the record', count(iterator_to_array($c->fighters->headToHead('fi_1', 'fi_2')->items())) === 2 && $urls() === ['/v1/fighters/fi_1/vs/fi_2'], $urls());
$c = client(ok([]));
$c->rankings->reigns('wbc', 'heavyweight', women: false, from: new DateTimeImmutable('2018-01-01'));
check('false is sent, and a date as its day', $urls() === ['/v1/titles/reigns?body=wbc&division=heavyweight&women=false&from=2018-01-01'], $urls());
$c = client(ok([]));
$c->database->changes(new DateTimeImmutable('2026-12-24 20:00:00', new DateTimeZone('Europe/Stockholm')));
check('changes are asked for from a moment in UTC', $urls() === ['/v1/changes?since=2026-12-24T19%3A00%3A00Z'], $urls());
foreach ([[401, 'unauthorized', AuthenticationException::class], [403, 'upgrade_required', UpgradeRequiredException::class], [404, 'not_found', NotFoundException::class], [400, 'bad_request', ValidationException::class],
    [422, 'invalid', ValidationException::class], [429, 'quota_exceeded', QuotaExceededException::class], [302, 'moved', ApiException::class]] as [$status, $code, $class]) {
    $c = client(no($status, $code, ['plan_needed' => 'pro', 'request_id' => 'req_1'], ['retry-after' => '1']));
    $e = thrown(fn () => $c->rankings->divisions());
    check("$status $code is thrown at once", $e !== null && $e::class === $class && [$e->status, $e->errorCode, $e->requestId, $e->getMessage()] === [$status, $code, 'req_1', "Said $code."] && count($asked) === 1);
}
check('a missing plan names the plan', thrown(fn () => client(no(403, 'upgrade_required', ['plan_needed' => 'pro']))->rankings->divisions())->planNeeded() === 'pro' && thrown(fn () => client(no(403, 'x', ['plan_needed' => ['a', 'b']]))->rankings->divisions())->planNeeded() === 'a, b');
client(no(429, 'rate_limited', [], ['retry-after' => '7']), ok([]))->rankings->divisions();
check('the minute\'s limit is waited out', $waits === [7.0] && count($asked) === 2);
$c = client(no(429, 'rate_limited', [], ['retry-after' => '120']));
check('unless that takes too long', thrown(fn () => $c->rankings->divisions()) instanceof RateLimitException && $waits === []);
client([502, [], '<html>'], null, ok([]))->rankings->divisions();
check('server errors and lost connections are tried twice more', count($asked) === 3 && $waits[0] >= 0.5 && $waits[1] >= 1);
$c = client(no(500, 'oops'));
check('and then thrown', thrown(fn () => $c->rankings->divisions()) instanceof ServerException && count($asked) === 3);
$c = client(null);
check('no answer at all', thrown(fn () => $c->rankings->divisions()) instanceof ConnectionException && count($asked) === 3);
foreach (['<html>', 'null', '[]', '{}'] as $body) {
    $c = client([200, [], $body]);
    check("an answer that is not the API: $body", thrown(fn () => $c->rankings->divisions()) instanceof ApiException);
}
$real = new Client('k', 'http://127.0.0.1:1', timeout: 2, maxRetries: 0);
check('the built-in transport says when nothing answers', thrown(fn () => $real->rankings->divisions()) instanceof ConnectionException);
$before = getenv('BOXING_API_KEY');
putenv('BOXING_API_KEY');
$e = thrown(fn () => new Client());
check('a missing key is said plainly', $e instanceof ClientException && str_contains($e->getMessage(), 'https://boxingapi.net/login'));
putenv('BOXING_API_KEY=from-env');
check('the key can come from the environment', thrown(fn () => new Client()) === null);
putenv($before === false ? 'BOXING_API_KEY' : "BOXING_API_KEY=$before");

$c = client(ok([]));
$seen = [];
foreach (json_decode((string) file_get_contents(__DIR__ . '/endpoints.json'), true) as $e) {
    [$group, $name] = explode('.', $e['call']);
    $seen[] = $e['call'];
    $takes = array_map(static fn ($p) => $p->getName(), (new ReflectionMethod($c->$group, $name))->getParameters());
    $given = $query = [];
    $path = $e['path'];
    foreach ($e['params'] as $n => [$own, $api, $type]) {
        $given[$own] = ['int' => $n + 5, 'float' => $n + 0.5, 'bool' => true, 'map' => ['a' => 1], 'list' => ['a', 'b']][$type] ?? "v-$api";
        $text = $type === 'bool' ? 'true' : ($type === 'map' ? '{"a":1}' : ($type === 'list' ? 'a,b' : (string) $given[$own]));
        str_contains($path, "{{$api}}") ? $path = str_replace("{{$api}}", $text, $path) : $query[$api] = $text;
    }
    $c->$group->$name(...$given);
    $url = end($asked)[0];
    parse_str((string) parse_url($url, PHP_URL_QUERY), $sent);
    ksort($sent);
    ksort($query);
    check($e['call'], $takes === array_column($e['params'], 0) && parse_url($url, PHP_URL_PATH) === $path && $sent === $query, [$url, $query]);
}
$has = [];
foreach ((new ReflectionClass($c))->getProperties(ReflectionProperty::IS_PUBLIC) as $p) {
    foreach ((new ReflectionClass($c->{$p->getName()}))->getMethods(ReflectionMethod::IS_PUBLIC) as $m) {
        $m->isConstructor() || $has[] = $p->getName() . '.' . $m->getName();
    }
}
check('no call is missing from the list above', !array_diff($has, $seen) && count($has) === count($seen));
echo $bad ? "$bad did not pass\n" : "all passed\n";
exit($bad ? 1 : 0);

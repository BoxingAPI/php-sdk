# Boxing API: PHP client

The official PHP client for the [Boxing API](https://boxingapi.net): boxing results as they land, upcoming fights and fight cards, fighter records, world rankings back to 1960, title fights, judges' scorecards and referees, for more than 170,000 fighters, men and women.

[Website](https://boxingapi.net) · [Documentation](https://boxingapi.net/documentation) · [Get a free key](https://boxingapi.net/login) · [Plans](https://boxingapi.net/pricing) · [Support](https://boxingapi.net/support)

```php
require 'vendor/autoload.php';

$boxing = new BoxingApi\Client('your key');

foreach ($boxing->results->yesterday()->items() as $bout) {
    $winner = $bout['winner']['name'] ?? $bout['outcome'];
    echo "{$bout['a']['name']} v {$bout['b']['name']}: $winner, {$bout['method']} {$bout['round']}\n";
}
```

That runs on the free key.

## Contents

- [What the data covers](#what-the-data-covers)
- [Install](#install)
- [Quick start](#quick-start)
- [What the free key opens](#what-the-free-key-opens)
- [Recipes](#recipes): [fight cards](#upcoming-fight-cards) · [a fighter's record](#a-fighters-record) · [world rankings](#world-rankings) · [who held a title](#who-held-a-title) · [head to head](#head-to-head) · [title fights](#title-fights) · [judges' scorecards](#judges-scorecards) · [how fights end](#how-fights-end) · [unbeaten fighters](#unbeaten-fighters-and-winning-runs) · [the Olympics](#the-olympics) · [odds](#odds-and-upsets) · [keep a copy current](#keep-a-copy-current) · [on a web page](#on-a-web-page)
- [Every endpoint](#every-endpoint)
- [Paging](#paging)
- [Errors](#errors)
- [Limits and retries](#limits-and-retries)
- [Settings](#settings)
- [Questions](#questions)

## What the data covers

| | |
|---|---|
| **Bouts** | More than 365,000, professional and amateur, with method, round, venue and referee where known |
| **Fighters** | More than 172,000, with record, stance, height, reach, country and every spelling of the name held |
| **Title fights** | More than 29,000, from regional belts to world titles |
| **Fights to come** | Scheduled fights and whole cards, with both records |
| **Rankings** | WBC, WBA, IBF and WBO lists with champions, an independent board, and the API's own ratings, back to 1960 |
| **Judges and referees** | More than 50,000 scorecards from 3,500 judges, and 1,500 referees |
| **Olympics** | 27 Games, with medal tables and podiums |
| **Prices** | Opening and closing odds since 2016 |

## Install

```bash
composer require boxingapi/php-sdk
```

PHP 8.1 or newer with curl, which almost every host has. It uses nothing else.

Without Composer, copy the `src` folder to your site and `require 'src/autoload.php';`.

## Quick start

1. Get a [free key](https://boxingapi.net/login). No card is needed.
2. Set it as `BOXING_API_KEY`, or pass it to `new Client('your key')`. Keep it on your server, out of the page and out of your repository.
3. Ask for something:

```php
use BoxingApi\Client;

$boxing = new Client();
foreach ($boxing->fights->upcoming(14)->items() as $fight) {
    echo "{$fight['date']}  {$fight['a']['name']} v {$fight['b']['name']} at ", $fight['venue'] ?? 'a venue to be named', "\n";
}
```

An answer reads like an array, and holds what the API said about the call:

```php
$bout = $boxing->bouts->get('bt_tap9w66t');
$bout['winner']['name'];                     // Yokasta Valle
$bout->meta;                                 // paging, and notes on the answer
$bout->data;                                 // the whole answer as a plain array
$boxing->limits()['quota_remaining'];        // calls left
```

What a call must have goes first. Everything else is a named argument with the API's own name, such as `kind: 'professional'`. Dates can be text or a `DateTime`.

There are more ready-to-run scripts in [`examples/`](examples).

## What the free key opens

The calls marked **Free** in [the table below](#every-endpoint), at 50 calls a day and 10 a minute: results from yesterday and today, fights to come, whole cards and the current rankings.

A call your plan does not reach throws `UpgradeRequiredException`, and `planNeeded()` names the plan that opens it.

## Recipes

### Upcoming fight cards

```php
foreach ($boxing->cards->list(country: 'England')->items() as $card) {
    echo "{$card['date']}  {$card['name']}, {$card['venue']}, {$card['city']}: {$card['bout_count']} bouts\n";
}

foreach ($boxing->cards->get('cd_d01nj35q')['bouts'] as $bout) {
    echo $bout['main_event'] ? 'Main event: ' : '', "{$bout['a']['name']} v {$bout['b']['name']}, {$bout['division']}\n";
}
```

### A fighter's record

```php
$fighter = $boxing->fighters->list('naoya inoue')[0];
$record = $fighter['record'];
echo "{$fighter['name']}: {$record['wins']} wins, {$record['losses']} losses, {$record['draws']} draws, {$fighter['stance']}\n";

foreach ($boxing->fighters->bouts($fighter['id'], 'professional')->items(10) as $bout) {
    echo "{$bout['date']}  {$bout['a']['name']} v {$bout['b']['name']}, {$bout['method']} {$bout['round']}\n";
}

foreach ($boxing->fighters->rankings($fighter['id']) as $list) {
    echo "{$list['body']} {$list['division']}\n";
}
$booked = $boxing->fighters->next($fighter['id']);                // what is booked
```

### World rankings

```php
foreach ($boxing->rankings->list('wbc', 'heavyweight') as $table) {
    echo "{$table['division']} {$table['month']}, champion: ", $table['champion']['name'] ?? 'vacant', "\n";
    foreach ($table['entries'] as $row) {
        echo "{$row['rank']} {$row['name']}\n";
    }
}

$then = $boxing->rankings->list('wba', 'welterweight', month: '2003-01');     // as it stood that month
```

### Who held a title

```php
$reigns = $boxing->rankings->reigns('wbc', 'heavyweight', women: false, level: 'world', from: '2018-01-01');
foreach ($reigns as $reign) {
    $ended = $reign['current'] ? 'now' : $reign['end_date'] ?? 'date not held';
    echo $reign['champion']['name'] ?? 'vacant', ', ', $reign['won_date'] ?? 'date not held', " to $ended, {$reign['defences']} defences\n";
}

// One fighter's reigns, those held now first
foreach ($boxing->fighters->titles('fi_48gefx0g')->items() as $title) {
    echo "{$title['title']} {$title['division']}, won {$title['won_date']}, {$title['how_ended']}\n";
}

// When a fighter was first ranked by each body, and the best rank held
foreach ($boxing->fighters->rankingHistory('fi_48gefx0g', 'wbc')->meta['first_ranked'] as $x) {
    echo "{$x['division_code']}: from {$x['first_month']}, best {$x['best_rank']}\n";
}
```

A date can be `null`, where the bout that won a title is not held or no end is known. An end date can be a month on its own.

### Head to head

```php
$h = $boxing->fighters->headToHead('fi_dqsfb0c4', 'fi_133vjf3f');
echo "{$h['first']['name']} {$h['first_wins']} - {$h['second_wins']} {$h['second']['name']} in {$h['meetings']} meetings\n";
foreach ($h->items() as $bout) {
    echo "{$bout['date']}  {$bout['method']} {$bout['round']}, {$bout['venue']}\n";
}
```

### Title fights

```php
foreach ($boxing->bouts->titleFights('wbc heavyweight')->items(20) as $bout) {
    echo "{$bout['date']}  {$bout['a']['name']} v {$bout['b']['name']}: ", $bout['winner']['name'] ?? $bout['outcome'], "\n";
}
```

### Judges' scorecards

```php
$cards = $boxing->bouts->cards('bt_71y55paj');
echo "{$cards->meta['cards_held']} cards held, {$cards->meta['cards_against_winner']} against the winner\n";

foreach ($boxing->judges->list(min_cards: 300)->items(10) as $judge) {
    echo "{$judge['name']}: {$judge['cards']} cards, {$judge['against_winner_share']} against the winner\n";
}
```

### How fights end

```php
foreach ($boxing->stats->methods(from_year: 2015) as $y) {
    echo "{$y['year']}: ", $y['ko'] + $y['tko'], " of {$y['bouts']} stopped, a share of {$y['stoppage_share']}\n";
}

foreach ($boxing->stats->rounds(from_year: 2000, scheduled: 12) as $r) {
    echo "Round {$r['round']}: {$r['share']}\n";
}
```

### Unbeaten fighters and winning runs

```php
foreach ($boxing->stats->unbeaten(min_wins: 25)->items(10) as $fighter) {
    echo "{$fighter['name']}: {$fighter['record']['wins']} wins\n";
}

foreach ($boxing->stats->streaks(min: 20)->items(10) as $x) {
    echo "{$x['fighter']['name']}: {$x['run']} in a row since {$x['since']}\n";
}
```

### The Olympics

```php
foreach ($boxing->events->olympics() as $games) {
    echo "{$games['year']}: {$games['bouts']} bouts, {$games['nations']} nations\n";
}

$medals = $boxing->events->medals(2024);                          // the medal table
$podiums = $boxing->events->podiums(2024);                        // who won them
```

### Odds and upsets

```php
foreach ($boxing->odds->upsets(2025, title: true)->items(10) as $u) {
    echo "{$u['date']}  {$u['winner']['name']} beat {$u['loser']['name']} with a chance of {$u['winner_chance']}\n";
}

foreach ($boxing->odds->favourites() as $band) {
    echo "{$band['favourite_chance_from']} to {$band['favourite_chance_to']}: won {$band['favourite_win_share']}\n";
}
```

### Keep a copy current

```php
$changes = $boxing->database->changes(new DateTimeImmutable('-1 hour'), per_page: 100);
foreach ($changes->pages() as $page) {
    foreach ($page->data as $change) {
        echo "{$change['changed_at']} {$change['type']} {$change['id']} {$change['action']}\n";
    }
    $since = $page->meta['synced_to'];                            // ask again from here
}
```

The time to ask from next is on the last page only, and `null` on the others. A busy day holds thousands of changes, a hundred a page, so ask often.

### On a web page

Ask once, keep the answer for a while, and show every visitor the same copy. Your key stays on the server, and a page with many visitors costs one call an hour:

```php
$file = __DIR__ . '/rankings.json';
if (!is_file($file) || filemtime($file) < time() - 3600) {
    file_put_contents($file, json_encode($boxing->rankings->list('wbc', 'heavyweight', women: false)), LOCK_EX);
}

$table = json_decode(file_get_contents($file), true)[0];
echo "<ol>\n";
foreach ($table['entries'] as $row) {
    echo '<li>', htmlspecialchars($row['name']), "</li>\n";
}
echo "</ol>\n";
```

The free key opens the current rankings, so a club site or a blog can run on it.

## Every endpoint

The 62 endpoints here each link to their page in the documentation, with every parameter. The last column is the smallest plan that opens a call: each plan includes the ones before it, from Free to Live, Archive and Complete. The plan also sets how far back the dates reach.

### Results

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `results->yesterday()` | [`GET /v1/results/yesterday`](https://boxingapi.net/documentation/results-yesterday) | Every bout decided yesterday, in UTC, professional first | Free |
| `results->today()` | [`GET /v1/results/today`](https://boxingapi.net/documentation/results-today) | Every bout decided so far today, in UTC | Free |
| `results->completeness()` | [`GET /v1/results/completeness`](https://boxingapi.net/documentation/results-completeness) | Day by day, how many results are in and how soon they landed | Free |

### Bouts

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `bouts->list()` | [`GET /v1/bouts`](https://boxingapi.net/documentation/bouts) | Bouts, newest first, by day, dates, kind, fighter, method or promoter | Free |
| `bouts->get()` | [`GET /v1/bouts/{id}`](https://boxingapi.net/documentation/bout) | One bout in full: both records going in, method, round, venue, referee and cards | Free |
| `bouts->cards()` | [`GET /v1/bouts/{id}/cards`](https://boxingapi.net/documentation/bout-cards) | Each judge's card for a bout, with the judge named and the total in `meta` | Live |
| `bouts->titleFights()` | [`GET /v1/title-fights`](https://boxingapi.net/documentation/title-fights) | Professional bouts with a title at stake, newest first | Live |

### Fights to come

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `fights->upcoming()` | [`GET /v1/fights/upcoming`](https://boxingapi.net/documentation/fights-upcoming) | Scheduled fights, soonest first, with both records | Free |
| `fights->get()` | [`GET /v1/fights/{id}`](https://boxingapi.net/documentation/fight) | One fight before and after it is boxed: its status, and the id of its result | Free |

### Fight cards

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `cards->list()` | [`GET /v1/cards`](https://boxingapi.net/documentation/fights-guide) | Professional cards from today on, or between two days: hall, town, promoter and headliners | Free |
| `cards->get()` | [`GET /v1/cards/{id}`](https://boxingapi.net/documentation/fights-guide) | One card with every bout on it, the main event first | Free |

### Fighters

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `fighters->list()` | [`GET /v1/fighters`](https://boxingapi.net/documentation/fighters) | Fighters by name in any spelling, country, division, stance or year of birth | Live |
| `fighters->get()` | [`GET /v1/fighters/{id}`](https://boxingapi.net/documentation/fighter) | One fighter: profile, division, professional record, wins inside the distance, titles and rating | Live |
| `fighters->bouts()` | [`GET /v1/fighters/{id}/bouts`](https://boxingapi.net/documentation/fighter-bouts) | Every bout of a fighter, newest first | Live |
| `fighters->next()` | [`GET /v1/fighters/{id}/next`](https://boxingapi.net/documentation/fighter-next) | A fighter's fights to come, soonest first | Live |
| `fighters->rankings()` | [`GET /v1/fighters/{id}/rankings`](https://boxingapi.net/documentation/fighter-rankings) | Every current list a fighter is champion of or ranked in | Live |
| `fighters->rankingHistory()` | [`GET /v1/fighters/{id}/rankings/history`](https://boxingapi.net/documentation/fighter-rankings) | Every monthly list a fighter was on, oldest first, with the rank and the change | Archive |
| `fighters->titles()` | [`GET /v1/fighters/{id}/titles`](https://boxingapi.net/documentation/fighter-titles) | Every title reign of a fighter: when it was won, the defences, and when and how it ended | Live |
| `fighters->ratings()` | [`GET /v1/fighters/{id}/ratings`](https://boxingapi.net/documentation/fighter-ratings) | A fighter's rating month by month since 1960, with the rank held | Archive |
| `fighters->headToHead()` | [`GET /v1/fighters/{id}/vs/{other}`](https://boxingapi.net/documentation/head-to-head) | Every meeting of two fighters, with the wins of each | Archive |

### Rankings

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `rankings->list()` | [`GET /v1/rankings`](https://boxingapi.net/documentation/rankings) | The latest lists of the WBC, WBA, IBF, WBO and others, with champions | Free |
| `rankings->divisions()` | [`GET /v1/rankings/divisions`](https://boxingapi.net/documentation/rankings-divisions) | Every list held, with its latest month and how far back it goes | Free |
| `rankings->reigns()` | [`GET /v1/titles/reigns`](https://boxingapi.net/documentation/title-reigns) | A title's champions in order, with the dates and defences of each reign | Live |
| `rankings->movers()` | [`GET /v1/stats/movers`](https://boxingapi.net/documentation/stats-movers) | Who rose most in the API's own ratings this month, or fell most with `falling: true` | Live |

### Judges

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `judges->list()` | [`GET /v1/judges`](https://boxingapi.net/documentation/judges) | Judges by cards held, with how often a card went against the winner | Archive |
| `judges->get()` | [`GET /v1/judges/{id}`](https://boxingapi.net/documentation/judge) | One judge's record | Archive |
| `judges->cards()` | [`GET /v1/judges/{id}/cards`](https://boxingapi.net/documentation/judge-cards) | Every card a judge turned in, newest first | Archive |
| `judges->agreement()` | [`GET /v1/stats/judges/agreement`](https://boxingapi.net/documentation/stats-judges-agreement) | By year, how often three judges scored for the same side | Archive |
| `judges->margins()` | [`GET /v1/stats/judges/margins`](https://boxingapi.net/documentation/stats-judges-margins) | Cards by the points between the two sides | Archive |

### Referees

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `referees->list()` | [`GET /v1/referees`](https://boxingapi.net/documentation/referees) | Referees by professional bouts handled, with the share stopped | Archive |
| `referees->get()` | [`GET /v1/referees/{id}`](https://boxingapi.net/documentation/referee) | One referee's record | Archive |
| `referees->bouts()` | [`GET /v1/referees/{id}/bouts`](https://boxingapi.net/documentation/referee-bouts) | Every professional bout a referee handled, newest first | Archive |

### Statistics

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `stats->methods()` | [`GET /v1/stats/methods`](https://boxingapi.net/documentation/stats-methods) | By year, how fights end: knockouts, stoppages, decisions and draws | Archive |
| `stats->rounds()` | [`GET /v1/stats/rounds`](https://boxingapi.net/documentation/stats-rounds) | The round stoppages come in, with each round's share | Archive |
| `stats->kinds()` | [`GET /v1/stats/kinds`](https://boxingapi.net/documentation/stats-kinds) | Bouts by year and kind, with women's bouts apart | Archive |
| `stats->countries()` | [`GET /v1/stats/countries`](https://boxingapi.net/documentation/stats-countries) | Fighters and combined record by country | Archive |
| `stats->unbeaten()` | [`GET /v1/stats/unbeaten`](https://boxingapi.net/documentation/stats-unbeaten) | Professionals with no loss, the most wins first | Live |
| `stats->streaks()` | [`GET /v1/stats/streaks`](https://boxingapi.net/documentation/stats-streaks) | The longest current winning runs, or losing runs with `losing: true` | Live |
| `stats->finishers()` | [`GET /v1/stats/finishers`](https://boxingapi.net/documentation/stats-finishers) | Professionals by the share of wins that came inside the distance | Live |
| `stats->busiest()` | [`GET /v1/stats/busiest`](https://boxingapi.net/documentation/stats-busiest) | Who has boxed most in the last year, or the last `days` | Live |
| `stats->rematches()` | [`GET /v1/stats/rematches`](https://boxingapi.net/documentation/stats-rematches) | Pairs who met most often, with the wins of each | Archive |
| `stats->careers()` | [`GET /v1/stats/careers`](https://boxingapi.net/documentation/stats-careers) | The longest careers, from first bout to last | Archive |
| `stats->debuts()` | [`GET /v1/stats/debuts`](https://boxingapi.net/documentation/stats-debuts) | First professional bouts by year | Archive |
| `stats->titles()` | [`GET /v1/stats/titles`](https://boxingapi.net/documentation/stats-titles) | Title fights by year, and how they ended | Archive |
| `stats->champions()` | [`GET /v1/stats/champions`](https://boxingapi.net/documentation/stats-champions) | Fighters by title fights won | Archive |
| `stats->venues()` | [`GET /v1/stats/venues`](https://boxingapi.net/documentation/stats-venues) | The places that held the most bouts | Archive |
| `stats->women()` | [`GET /v1/stats/women`](https://boxingapi.net/documentation/stats-women) | Women's professional boxing by year | Archive |
| `stats->activity()` | [`GET /v1/stats/activity`](https://boxingapi.net/documentation/stats-activity) | By year, how often professionals box | Archive |
| `stats->ages()` | [`GET /v1/stats/ages`](https://boxingapi.net/documentation/stats-ages) | How often the younger fighter won, by age gap | Archive |
| `stats->heights()` | [`GET /v1/stats/heights`](https://boxingapi.net/documentation/stats-heights) | How often the taller fighter won, by height gap | Archive |

### Events and the Olympics

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `events->list()` | [`GET /v1/events`](https://boxingapi.net/documentation/events) | Named events, newest first | Live |
| `events->get()` | [`GET /v1/events/{id}`](https://boxingapi.net/documentation/event) | One event: its kind, year, venue and dates | Live |
| `events->bouts()` | [`GET /v1/events/{id}/bouts`](https://boxingapi.net/documentation/event-bouts) | Every bout of an event, in order | Live |
| `events->olympics()` | [`GET /v1/olympics`](https://boxingapi.net/documentation/olympics) | Every Olympic Games with boxing, newest first | Live |
| `events->medals()` | [`GET /v1/olympics/{year}/medals`](https://boxingapi.net/documentation/olympic-medals) | The boxing medal table of one Games | Archive |
| `events->podiums()` | [`GET /v1/olympics/{year}/podiums`](https://boxingapi.net/documentation/olympic-podiums) | The medallists in each event of one Games | Archive |

### Odds and upsets

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `odds->get()` | [`GET /v1/odds/{id}`](https://boxingapi.net/documentation/odds) | A bout's opening and closing prices, and the closing chance of each side | Complete |
| `odds->upsets()` | [`GET /v1/upsets`](https://boxingapi.net/documentation/upsets) | The wins the closing prices least expected | Complete |
| `odds->upsetYears()` | [`GET /v1/upsets/years`](https://boxingapi.net/documentation/upsets-years) | By year, how often the underdog won | Complete |
| `odds->favourites()` | [`GET /v1/stats/favourites`](https://boxingapi.net/documentation/stats-favourites) | How often favourites won, by how strongly they were favoured | Complete |

### Changes

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `database->changes()` | [`GET /v1/changes`](https://boxingapi.net/documentation/results-guide) | Everything added, corrected, removed or merged since a time, oldest first | Live |

### Your key

| Call | Endpoint | What it gives | Plan |
|---|---|---|---|
| `account->usage()` | [`GET /v1/usage`](https://boxingapi.net/documentation/usage) | The plan, calls used and the limits | Free |

## Paging

Long lists come up to 50 rows a page. `foreach` on an answer goes through its own page, and `items()` through every page, each asked for as it is reached:

```php
$bouts = $boxing->fighters->bouts('fi_bqwphsmn');
foreach ($bouts as $b) { }                   // this page
foreach ($bouts->items(100) as $b) { }       // the last 100
foreach ($bouts->items() as $b) { }          // every bout
$older = $bouts->next();                     // or one page at a time, null after the last
```

Each page is one call.

## Errors

Every exception extends `ClientException`. Those the API sends are an `ApiException`, with `status`, `errorCode`, and in `error` everything the API said, a link to its `docs` included.

| Exception | When |
|---|---|
| `AuthenticationException` | No key, or one the API does not know |
| `UpgradeRequiredException` | The endpoint or the dates are on a bigger plan, which `planNeeded()` names |
| `NotFoundException` | Nothing has that id |
| `ValidationException` | A parameter is missing, malformed or unknown; the message names it |
| `RateLimitException` | Too many calls this minute, and the retries ran out |
| `QuotaExceededException` | The day's calls are spent. They start again at 00:00 UTC |
| `ServerException` | Something went wrong on the API's side |
| `ConnectionException` | No answer came back |

```php
use BoxingApi\Exception\{ClientException, NotFoundException, UpgradeRequiredException};

try {
    $bout = $boxing->bouts->get('bt_tap9w66t');
} catch (NotFoundException) {
    $bout = null;
} catch (UpgradeRequiredException $e) {
    echo $e->getMessage(), ' Plan needed: ', $e->planNeeded(), "\n";
} catch (ClientException $e) {
    error_log($e->getMessage());             // anything else, a lost connection included
}
```

The API's own list is on the [errors page](https://boxingapi.net/documentation/errors).

## Limits and retries

- Over the minute's limit, the client waits as long as the API asks, then tries again.
- Server errors and lost connections are tried twice more, with a growing wait.
- A spent quota, a bad request or a missing plan is thrown at once.
- `$boxing->limits()` holds the limits from the last answer, and `$boxing->account->usage()` reads them in full without counting as a call.

The limits for each plan are on the [plans page](https://boxingapi.net/pricing).

## Settings

```php
$boxing = new Client(
    'your key',
    timeout: 30,          // seconds for one call
    maxRetries: 2,
    maxRetryDelay: 60,    // a longer wait is an exception instead
);
```

`transport` sends the calls by other means, such as your framework's own HTTP client or a test.

Any path can also be asked for directly: `$boxing->get('/v1/fighters/{id}/bouts', ['id' => 'fi_xyeh3zj8'])`.

## Questions

**Is there a free boxing API?** Yes. A [free key](https://boxingapi.net/login) reads results from yesterday and today, fights to come, whole fight cards and the current rankings, with no card.

**Can I get a boxer's record?** Yes, from the Live plan. `$boxing->fighters->list('canelo alvarez')` finds the fighter by any spelling, with wins, losses and draws.

**Which rankings does it have?** The WBC, WBA, IBF and WBO, with champions, an independent board, and the API's own ratings. `$boxing->rankings->divisions()` lists them all.

**Does it cover women's boxing?** Yes. Pass `women: true`.

**Does it have amateur and Olympic boxing?** Yes, through `$boxing->events` and with `kind: 'amateur'` or `kind: 'olympic'`.

**Does it work in WordPress and Laravel?** Yes. It is plain PHP with no other packages, so it fits any site. Keep the answers for a while, as [on a web page](#on-a-web-page) shows.

**Is there a Python or JavaScript version?** Yes: [Python](https://github.com/BoxingAPI/python-sdk) and [JavaScript](https://github.com/BoxingAPI/javascript-sdk).

**Can an AI assistant use it?** Yes. The API has its own [MCP server](https://boxingapi.net/mcp) for Claude and other assistants.

**Something is wrong or missing.** For the data or your account, use the [support page](https://boxingapi.net/support). For this client, open an [issue](https://github.com/BoxingAPI/php-sdk/issues).

## Licence

The code is MIT licensed, see [LICENSE](LICENSE). The data is under the [API's terms](https://boxingapi.net/terms).

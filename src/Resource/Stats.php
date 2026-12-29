<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** Questions asked of the whole archive. */
final class Stats
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * By year, how fights end: knockouts, stoppages, decisions and draws. Plan: Archive.
     *
     * GET /v1/stats/methods
     *
     * @param string|null $kind professional, amateur, olympic or another kind
     * @param int|null $from_year the first year
     * @param int|null $to_year the last year
     * @param bool|null $women true for women only, false for men only
     */
    public function methods(
        ?string $kind = null,
        ?int $from_year = null,
        ?int $to_year = null,
        ?bool $women = null,
    ): Response {
        return $this->client->get('/v1/stats/methods', [
            'kind' => $kind,
            'from_year' => $from_year,
            'to_year' => $to_year,
            'women' => $women,
        ]);
    }

    /**
     * The round stoppages come in, with each round's share. Plan: Archive.
     *
     * GET /v1/stats/rounds
     *
     * @param int|null $from_year the first year
     * @param int|null $to_year the last year
     * @param int|null $scheduled bouts made for this many rounds, such as 12
     * @param bool|null $title only title fights
     * @param bool|null $women true for women only, false for men only
     */
    public function rounds(
        ?int $from_year = null,
        ?int $to_year = null,
        ?int $scheduled = null,
        ?bool $title = null,
        ?bool $women = null,
    ): Response {
        return $this->client->get('/v1/stats/rounds', [
            'from_year' => $from_year,
            'to_year' => $to_year,
            'scheduled' => $scheduled,
            'title' => $title,
            'women' => $women,
        ]);
    }

    /**
     * Bouts by year and kind, with women's bouts apart. Plan: Archive.
     *
     * GET /v1/stats/kinds
     *
     * @param string|null $kind professional, amateur, olympic or another kind
     * @param int|null $from_year the first year
     * @param int|null $to_year the last year
     */
    public function kinds(?string $kind = null, ?int $from_year = null, ?int $to_year = null): Response
    {
        return $this->client->get('/v1/stats/kinds', [
            'kind' => $kind,
            'from_year' => $from_year,
            'to_year' => $to_year,
        ]);
    }

    /**
     * Fighters and combined record by country. Plan: Archive.
     *
     * GET /v1/stats/countries
     *
     * @param string|null $q a name, or a part of it
     * @param int|null $min_fighters leave out countries with fewer fighters
     * @param string|null $sort what to sort by
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function countries(
        ?string $q = null,
        ?int $min_fighters = null,
        ?string $sort = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/stats/countries', [
            'q' => $q,
            'min_fighters' => $min_fighters,
            'sort' => $sort,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Professionals with no loss, the most wins first. Plan: Live.
     *
     * GET /v1/stats/unbeaten
     *
     * @param int|null $min_wins leave out who has fewer wins
     * @param bool|null $active only who still boxes
     * @param bool|null $women true for women only, false for men only
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function unbeaten(
        ?int $min_wins = null,
        ?bool $active = null,
        ?bool $women = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/stats/unbeaten', [
            'min_wins' => $min_wins,
            'active' => $active,
            'women' => $women,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * The longest current winning runs, or losing runs with `losing: True`. Plan: Live.
     *
     * GET /v1/stats/streaks
     *
     * @param int|null $min the shortest run to give
     * @param bool|null $losing true for losing runs
     * @param bool|null $active only who still boxes
     * @param bool|null $women true for women only, false for men only
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function streaks(
        ?int $min = null,
        ?bool $losing = null,
        ?bool $active = null,
        ?bool $women = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/stats/streaks', [
            'min' => $min,
            'losing' => $losing,
            'active' => $active,
            'women' => $women,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Professionals by the share of wins that came inside the distance. Plan: Live.
     *
     * GET /v1/stats/finishers
     *
     * @param int|null $min_wins leave out who has fewer wins
     * @param bool|null $active only who still boxes
     * @param bool|null $women true for women only, false for men only
     * @param string|null $sort what to sort by
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function finishers(
        ?int $min_wins = null,
        ?bool $active = null,
        ?bool $women = null,
        ?string $sort = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/stats/finishers', [
            'min_wins' => $min_wins,
            'active' => $active,
            'women' => $women,
            'sort' => $sort,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Who has boxed most in the last year, or the last `days`. Plan: Live.
     *
     * GET /v1/stats/busiest
     *
     * @param int|null $days how many days
     * @param string|null $kind professional, amateur, olympic or another kind
     * @param int|null $min_bouts leave out who has fewer bouts
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function busiest(
        ?int $days = null,
        ?string $kind = null,
        ?int $min_bouts = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/stats/busiest', [
            'days' => $days,
            'kind' => $kind,
            'min_bouts' => $min_bouts,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Pairs who met most often, with the wins of each. Plan: Archive.
     *
     * GET /v1/stats/rematches
     *
     * @param string|null $fighter only bouts of this fighter
     * @param int|null $min_meetings leave out pairs who met less often
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function rematches(
        ?string $fighter = null,
        ?int $min_meetings = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/stats/rematches', [
            'fighter' => $fighter,
            'min_meetings' => $min_meetings,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * The longest careers, from first bout to last. Plan: Archive.
     *
     * GET /v1/stats/careers
     *
     * @param int|null $min_bouts leave out who has fewer bouts
     * @param bool|null $active only who still boxes
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function careers(
        ?int $min_bouts = null,
        ?bool $active = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/stats/careers', [
            'min_bouts' => $min_bouts,
            'active' => $active,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * First professional bouts by year. Plan: Archive.
     *
     * GET /v1/stats/debuts
     *
     * @param int|null $from_year the first year
     * @param int|null $to_year the last year
     */
    public function debuts(?int $from_year = null, ?int $to_year = null): Response
    {
        return $this->client->get('/v1/stats/debuts', ['from_year' => $from_year, 'to_year' => $to_year]);
    }

    /**
     * Title fights by year, and how they ended. Plan: Archive.
     *
     * GET /v1/stats/titles
     *
     * @param int|null $from_year the first year
     * @param int|null $to_year the last year
     * @param bool|null $women true for women only, false for men only
     */
    public function titles(?int $from_year = null, ?int $to_year = null, ?bool $women = null): Response
    {
        return $this->client->get('/v1/stats/titles', [
            'from_year' => $from_year,
            'to_year' => $to_year,
            'women' => $women,
        ]);
    }

    /**
     * Fighters by title fights won. Plan: Archive.
     *
     * GET /v1/stats/champions
     *
     * @param int|null $min_wins leave out who has fewer wins
     * @param bool|null $women true for women only, false for men only
     * @param bool|null $active only who still boxes
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function champions(
        ?int $min_wins = null,
        ?bool $women = null,
        ?bool $active = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/stats/champions', [
            'min_wins' => $min_wins,
            'women' => $women,
            'active' => $active,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * The places that held the most bouts. Plan: Archive.
     *
     * GET /v1/stats/venues
     *
     * @param string|null $q a name, or a part of it
     * @param int|null $from_year the first year
     * @param int|null $to_year the last year
     * @param int|null $min_bouts leave out who has fewer bouts
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function venues(
        ?string $q = null,
        ?int $from_year = null,
        ?int $to_year = null,
        ?int $min_bouts = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/stats/venues', [
            'q' => $q,
            'from_year' => $from_year,
            'to_year' => $to_year,
            'min_bouts' => $min_bouts,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Women's professional boxing by year. Plan: Archive.
     *
     * GET /v1/stats/women
     *
     * @param int|null $from_year the first year
     * @param int|null $to_year the last year
     */
    public function women(?int $from_year = null, ?int $to_year = null): Response
    {
        return $this->client->get('/v1/stats/women', ['from_year' => $from_year, 'to_year' => $to_year]);
    }

    /**
     * By year, how often professionals box. Plan: Archive.
     *
     * GET /v1/stats/activity
     *
     * @param int|null $from_year the first year
     * @param int|null $to_year the last year
     */
    public function activity(?int $from_year = null, ?int $to_year = null): Response
    {
        return $this->client->get('/v1/stats/activity', ['from_year' => $from_year, 'to_year' => $to_year]);
    }

    /**
     * How often the younger fighter won, by age gap. Plan: Archive.
     *
     * GET /v1/stats/ages
     */
    public function ages(): Response
    {
        return $this->client->get('/v1/stats/ages');
    }

    /**
     * How often the taller fighter won, by height gap. Plan: Archive.
     *
     * GET /v1/stats/heights
     */
    public function heights(): Response
    {
        return $this->client->get('/v1/stats/heights');
    }
}

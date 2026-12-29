<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** Ranking lists. */
final class Rankings
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * The latest lists of the WBC, WBA, IBF, WBO and others, with champions. `month` needs the Archive plan. Plan:
     * Free.
     *
     * GET /v1/rankings
     *
     * @param string|null $body wbc, wba, ibf, wbo or another list
     * @param string|null $division a weight class, such as heavyweight
     * @param bool|null $women true for women only, false for men only
     * @param string|null $month a month, such as 2003-01
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function list(
        ?string $body = null,
        ?string $division = null,
        ?bool $women = null,
        ?string $month = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/rankings', [
            'body' => $body,
            'division' => $division,
            'women' => $women,
            'month' => $month,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Every list held, with its latest month and how far back it goes. Plan: Free.
     *
     * GET /v1/rankings/divisions
     */
    public function divisions(): Response
    {
        return $this->client->get('/v1/rankings/divisions');
    }

    /**
     * A title's champions in order, with the dates and defences of each reign. Plan: Live.
     *
     * GET /v1/titles/reigns
     *
     * @param string|null $body wbc, wba, ibf, wbo or another list
     * @param string|null $division a weight class, such as heavyweight
     * @param bool|null $women true for women only, false for men only
     * @param string|null $level the level of the title, such as world
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function reigns(
        ?string $body = null,
        ?string $division = null,
        ?bool $women = null,
        ?string $level = null,
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/titles/reigns', [
            'body' => $body,
            'division' => $division,
            'women' => $women,
            'level' => $level,
            'from' => $from,
            'to' => $to,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Who rose most in the API's own ratings this month, or fell most with `falling: True`. Plan: Live.
     *
     * GET /v1/stats/movers
     *
     * @param bool|null $falling true for who fell most
     * @param bool|null $women true for women only, false for men only
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function movers(
        ?bool $falling = null,
        ?bool $women = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/stats/movers', [
            'falling' => $falling,
            'women' => $women,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }
}

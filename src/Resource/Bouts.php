<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** Bouts: results, title fights and judges' cards. */
final class Bouts
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Bouts, newest first, by day, dates, kind, fighter, method or promoter. The plan sets how far back it reads.
     * Plan: Free.
     *
     * GET /v1/bouts
     *
     * @param string|\DateTimeInterface|null $date a day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param string|null $kind professional, amateur, olympic or another kind
     * @param string|null $fighter only bouts of this fighter
     * @param bool|null $women true for women only, false for men only
     * @param string|null $method how it ended, such as ko, tko or ud
     * @param bool|null $disputed only bouts whose result was argued over
     * @param string|null $promoter a promoter
     * @param string|null $division a weight class, such as heavyweight
     * @param string|null $title_body wbc, wba, ibf or wbo
     * @param string|null $title_level the level of the title, such as world
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function list(
        string|\DateTimeInterface|null $date = null,
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?string $kind = null,
        ?string $fighter = null,
        ?bool $women = null,
        ?string $method = null,
        ?bool $disputed = null,
        ?string $promoter = null,
        ?string $division = null,
        ?string $title_body = null,
        ?string $title_level = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/bouts', [
            'date' => $date,
            'from' => $from,
            'to' => $to,
            'kind' => $kind,
            'fighter' => $fighter,
            'women' => $women,
            'method' => $method,
            'disputed' => $disputed,
            'promoter' => $promoter,
            'division' => $division,
            'title_body' => $title_body,
            'title_level' => $title_level,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * One bout in full: both records going in, method, round, venue, referee and cards. Plan: Free.
     *
     * GET /v1/bouts/{id}
     *
     * @param string $bout_id a bout, such as bt_tap9w66t
     */
    public function get(string $bout_id): Response
    {
        return $this->client->get('/v1/bouts/{id}', ['id' => $bout_id]);
    }

    /**
     * Each judge's card for a bout, with the judge named and the total in `meta`. Plan: Live.
     *
     * GET /v1/bouts/{id}/cards
     *
     * @param string $bout_id a bout, such as bt_tap9w66t
     */
    public function cards(string $bout_id): Response
    {
        return $this->client->get('/v1/bouts/{id}/cards', ['id' => $bout_id]);
    }

    /**
     * Professional bouts with a title at stake, newest first. `q` matches the title, such as `wbc heavyweight`. Plan:
     * Live.
     *
     * GET /v1/title-fights
     *
     * @param string|null $q a name, or a part of it
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param string|null $fighter only bouts of this fighter
     * @param bool|null $women true for women only, false for men only
     * @param string|null $division a weight class, such as heavyweight
     * @param string|null $title_body wbc, wba, ibf or wbo
     * @param string|null $title_level the level of the title, such as world
     * @param string|null $sort what to sort by
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function titleFights(
        ?string $q = null,
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?string $fighter = null,
        ?bool $women = null,
        ?string $division = null,
        ?string $title_body = null,
        ?string $title_level = null,
        ?string $sort = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/title-fights', [
            'q' => $q,
            'from' => $from,
            'to' => $to,
            'fighter' => $fighter,
            'women' => $women,
            'division' => $division,
            'title_body' => $title_body,
            'title_level' => $title_level,
            'sort' => $sort,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }
}

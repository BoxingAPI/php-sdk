<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** Amateur tournaments, the Olympic Games and other events outside the professional record. */
final class Events
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Named events, newest first. Plan: Live.
     *
     * GET /v1/events
     *
     * @param string|null $kind professional, amateur, olympic or another kind
     * @param int|null $year a year, such as 2024
     * @param string|null $q a name, or a part of it
     * @param bool|null $women true for women only, false for men only
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function list(
        ?string $kind = null,
        ?int $year = null,
        ?string $q = null,
        ?bool $women = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/events', [
            'kind' => $kind,
            'year' => $year,
            'q' => $q,
            'women' => $women,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * One event: its kind, year, venue and dates. Plan: Live.
     *
     * GET /v1/events/{id}
     *
     * @param string $event_id an event, such as ev_qbkc995j
     */
    public function get(string $event_id): Response
    {
        return $this->client->get('/v1/events/{id}', ['id' => $event_id]);
    }

    /**
     * Every bout of an event, in order. Plan: Live.
     *
     * GET /v1/events/{id}/bouts
     *
     * @param string $event_id an event, such as ev_qbkc995j
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function bouts(
        string $event_id,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/events/{id}/bouts', [
            'id' => $event_id,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Every Olympic Games with boxing, newest first. Plan: Live.
     *
     * GET /v1/olympics
     *
     * @param bool|null $youth true for the Youth Olympic Games
     */
    public function olympics(?bool $youth = null): Response
    {
        return $this->client->get('/v1/olympics', ['youth' => $youth]);
    }

    /**
     * The boxing medal table of one Games. Plan: Archive.
     *
     * GET /v1/olympics/{year}/medals
     *
     * @param int $year a year, such as 2024
     * @param bool|null $women true for women only, false for men only
     */
    public function medals(int $year, ?bool $women = null): Response
    {
        return $this->client->get('/v1/olympics/{year}/medals', ['year' => $year, 'women' => $women]);
    }

    /**
     * The medallists in each event of one Games. Plan: Archive.
     *
     * GET /v1/olympics/{year}/podiums
     *
     * @param int $year a year, such as 2024
     * @param bool|null $women true for women only, false for men only
     */
    public function podiums(int $year, ?bool $women = null): Response
    {
        return $this->client->get('/v1/olympics/{year}/podiums', ['year' => $year, 'women' => $women]);
    }
}

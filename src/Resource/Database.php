<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** What changed. */
final class Database
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Everything added, corrected, removed or merged since a time, oldest first. Reaches back 30 days. Plan: Live.
     *
     * GET /v1/changes
     *
     * @param string|\DateTimeInterface|null $since the moment to start from, as 2026-12-24T06:00:00Z or a date object
     * @param string|null $type one kind of record, such as bout or fighter
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function changes(
        string|\DateTimeInterface|null $since = null,
        ?string $type = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/changes', [
            'since' => $since,
            'type' => $type,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }
}

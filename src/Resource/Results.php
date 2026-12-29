<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** Results as they land. */
final class Results
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Every bout decided yesterday, in UTC, professional first. Plan: Free.
     *
     * GET /v1/results/yesterday
     *
     * @param string|null $kind professional, amateur, olympic or another kind
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function yesterday(
        ?string $kind = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/results/yesterday', [
            'kind' => $kind,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Every bout decided so far today, in UTC. Plan: Free.
     *
     * GET /v1/results/today
     *
     * @param string|null $kind professional, amateur, olympic or another kind
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function today(
        ?string $kind = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/results/today', [
            'kind' => $kind,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Day by day, how many results are in and how soon they landed. Not counted as a call. Plan: Free.
     *
     * GET /v1/results/completeness
     *
     * @param int|null $days how many days
     */
    public function completeness(?int $days = null): Response
    {
        return $this->client->get('/v1/results/completeness', ['days' => $days]);
    }
}

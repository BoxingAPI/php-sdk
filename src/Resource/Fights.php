<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** Fights to come. */
final class Fights
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Scheduled fights, soonest first, with both records. Prices need the Live plan. Plan: Free.
     *
     * GET /v1/fights/upcoming
     *
     * @param int|null $days how many days
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function upcoming(
        ?int $days = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/fights/upcoming', [
            'days' => $days,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * One fight before and after it is boxed: its status, and the id of its result. Plan: Free.
     *
     * GET /v1/fights/{id}
     *
     * @param string $fight_id a fight to come, such as fx_5wm0297v
     */
    public function get(string $fight_id): Response
    {
        return $this->client->get('/v1/fights/{id}', ['id' => $fight_id]);
    }
}

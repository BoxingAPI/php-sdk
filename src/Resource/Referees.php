<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** Referees. */
final class Referees
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Referees by professional bouts handled, with the share stopped. Plan: Archive.
     *
     * GET /v1/referees
     *
     * @param string|null $q a name, or a part of it
     * @param int|null $min_bouts leave out who has fewer bouts
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function list(
        ?string $q = null,
        ?int $min_bouts = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/referees', [
            'q' => $q,
            'min_bouts' => $min_bouts,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * One referee's record. Plan: Archive.
     *
     * GET /v1/referees/{id}
     *
     * @param string $referee_id a referee, such as rf_2b9avejx
     */
    public function get(string $referee_id): Response
    {
        return $this->client->get('/v1/referees/{id}', ['id' => $referee_id]);
    }

    /**
     * Every professional bout a referee handled, newest first. Plan: Archive.
     *
     * GET /v1/referees/{id}/bouts
     *
     * @param string $referee_id a referee, such as rf_2b9avejx
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function bouts(
        string $referee_id,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/referees/{id}/bouts', [
            'id' => $referee_id,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }
}

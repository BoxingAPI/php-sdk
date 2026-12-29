<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** Judges and their cards. */
final class Judges
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Judges by cards held, with how often a card went against the winner. Plan: Archive.
     *
     * GET /v1/judges
     *
     * @param string|null $q a name, or a part of it
     * @param bool|null $active only who still boxes
     * @param int|null $min_cards leave out judges with fewer cards
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function list(
        ?string $q = null,
        ?bool $active = null,
        ?int $min_cards = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/judges', [
            'q' => $q,
            'active' => $active,
            'min_cards' => $min_cards,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * One judge's record. Plan: Archive.
     *
     * GET /v1/judges/{id}
     *
     * @param string $judge_id a judge, such as jd_ff7b8k5t
     */
    public function get(string $judge_id): Response
    {
        return $this->client->get('/v1/judges/{id}', ['id' => $judge_id]);
    }

    /**
     * Every card a judge turned in, newest first. Plan: Archive.
     *
     * GET /v1/judges/{id}/cards
     *
     * @param string $judge_id a judge, such as jd_ff7b8k5t
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function cards(
        string $judge_id,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/judges/{id}/cards', [
            'id' => $judge_id,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * By year, how often three judges scored for the same side. Plan: Archive.
     *
     * GET /v1/stats/judges/agreement
     *
     * @param int|null $from_year the first year
     * @param int|null $to_year the last year
     */
    public function agreement(?int $from_year = null, ?int $to_year = null): Response
    {
        return $this->client->get('/v1/stats/judges/agreement', ['from_year' => $from_year, 'to_year' => $to_year]);
    }

    /**
     * Cards by the points between the two sides. Plan: Archive.
     *
     * GET /v1/stats/judges/margins
     *
     * @param int|null $from_year the first year
     * @param int|null $to_year the last year
     */
    public function margins(?int $from_year = null, ?int $to_year = null): Response
    {
        return $this->client->get('/v1/stats/judges/margins', ['from_year' => $from_year, 'to_year' => $to_year]);
    }
}

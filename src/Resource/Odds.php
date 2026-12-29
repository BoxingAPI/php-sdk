<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** Prices held for past bouts, and what they say. */
final class Odds
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * A bout's opening and closing prices, and the closing chance of each side. Plan: Complete.
     *
     * GET /v1/odds/{id}
     *
     * @param string $bout_id a bout, such as bt_tap9w66t
     */
    public function get(string $bout_id): Response
    {
        return $this->client->get('/v1/odds/{id}', ['id' => $bout_id]);
    }

    /**
     * The wins the closing prices least expected. Plan: Complete.
     *
     * GET /v1/upsets
     *
     * @param int|null $year a year, such as 2024
     * @param int|null $min_odds the smallest upset to give
     * @param bool|null $title only title fights
     * @param bool|null $women true for women only, false for men only
     * @param string|null $sort what to sort by
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function upsets(
        ?int $year = null,
        ?int $min_odds = null,
        ?bool $title = null,
        ?bool $women = null,
        ?string $sort = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/upsets', [
            'year' => $year,
            'min_odds' => $min_odds,
            'title' => $title,
            'women' => $women,
            'sort' => $sort,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * By year, how often the underdog won. Plan: Complete.
     *
     * GET /v1/upsets/years
     */
    public function upsetYears(): Response
    {
        return $this->client->get('/v1/upsets/years');
    }

    /**
     * How often favourites won, by how strongly they were favoured. Plan: Complete.
     *
     * GET /v1/stats/favourites
     */
    public function favourites(): Response
    {
        return $this->client->get('/v1/stats/favourites');
    }
}

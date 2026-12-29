<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** Fight cards as whole events. */
final class Cards
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Professional cards from today on, or between two days: hall, town, promoter and headliners. Plan: Free.
     *
     * GET /v1/cards
     *
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param string|null $country a country, such as England
     * @param string|null $venue a hall or stadium
     * @param string|null $promoter a promoter
     * @param string|null $fighter only bouts of this fighter
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function list(
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?string $country = null,
        ?string $venue = null,
        ?string $promoter = null,
        ?string $fighter = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/cards', [
            'from' => $from,
            'to' => $to,
            'country' => $country,
            'venue' => $venue,
            'promoter' => $promoter,
            'fighter' => $fighter,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * One card with every bout on it, the main event first. Plan: Free.
     *
     * GET /v1/cards/{id}
     *
     * @param string $card_id a card, such as cd_d01nj35q
     */
    public function get(string $card_id): Response
    {
        return $this->client->get('/v1/cards/{id}', ['id' => $card_id]);
    }
}

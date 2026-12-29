<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** Fighters: records, bouts, rankings and head to head. */
final class Fighters
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Fighters by name in any spelling, country, division, stance or year of birth. Plan: Live.
     *
     * GET /v1/fighters
     *
     * @param string|null $q a name, or a part of it
     * @param string|null $country a country, such as England
     * @param string|null $division a weight class, such as heavyweight
     * @param string|null $sex male or female
     * @param string|null $stance orthodox or southpaw
     * @param int|null $born_year a year of birth, such as 1993
     * @param bool|null $active only who still boxes
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function list(
        ?string $q = null,
        ?string $country = null,
        ?string $division = null,
        ?string $sex = null,
        ?string $stance = null,
        ?int $born_year = null,
        ?bool $active = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/fighters', [
            'q' => $q,
            'country' => $country,
            'division' => $division,
            'sex' => $sex,
            'stance' => $stance,
            'born_year' => $born_year,
            'active' => $active,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * One fighter: profile, division, professional record, wins inside the distance, titles and rating. Plan: Live.
     *
     * GET /v1/fighters/{id}
     *
     * @param string $fighter_id a fighter, such as fi_xyeh3zj8
     */
    public function get(string $fighter_id): Response
    {
        return $this->client->get('/v1/fighters/{id}', ['id' => $fighter_id]);
    }

    /**
     * Every bout of a fighter, newest first. Plan: Live.
     *
     * GET /v1/fighters/{id}/bouts
     *
     * @param string $fighter_id a fighter, such as fi_xyeh3zj8
     * @param string|null $kind professional, amateur, olympic or another kind
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function bouts(
        string $fighter_id,
        ?string $kind = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/fighters/{id}/bouts', [
            'id' => $fighter_id,
            'kind' => $kind,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * A fighter's fights to come, soonest first. Plan: Live.
     *
     * GET /v1/fighters/{id}/next
     *
     * @param string $fighter_id a fighter, such as fi_xyeh3zj8
     */
    public function next(string $fighter_id): Response
    {
        return $this->client->get('/v1/fighters/{id}/next', ['id' => $fighter_id]);
    }

    /**
     * Every current list a fighter is champion of or ranked in. Plan: Live.
     *
     * GET /v1/fighters/{id}/rankings
     *
     * @param string $fighter_id a fighter, such as fi_xyeh3zj8
     */
    public function rankings(string $fighter_id): Response
    {
        return $this->client->get('/v1/fighters/{id}/rankings', ['id' => $fighter_id]);
    }

    /**
     * Every monthly list a fighter was on, oldest first, with the rank and the change. `meta` holds the first month
     * and best rank with each body. Plan: Archive.
     *
     * GET /v1/fighters/{id}/rankings/history
     *
     * @param string $fighter_id a fighter, such as fi_xyeh3zj8
     * @param string|null $body wbc, wba, ibf, wbo or another list
     * @param string|null $division a weight class, such as heavyweight
     * @param string|\DateTimeInterface|null $from the first day, as YYYY-MM-DD or a date object
     * @param string|\DateTimeInterface|null $to the last day, as YYYY-MM-DD or a date object
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function rankingHistory(
        string $fighter_id,
        ?string $body = null,
        ?string $division = null,
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/fighters/{id}/rankings/history', [
            'id' => $fighter_id,
            'body' => $body,
            'division' => $division,
            'from' => $from,
            'to' => $to,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Every title reign of a fighter: when it was won, the defences, and when and how it ended. `current: True` gives
     * those held now. Plan: Live.
     *
     * GET /v1/fighters/{id}/titles
     *
     * @param string $fighter_id a fighter, such as fi_xyeh3zj8
     * @param string|null $body wbc, wba, ibf, wbo or another list
     * @param string|null $division a weight class, such as heavyweight
     * @param string|null $level the level of the title, such as world
     * @param bool|null $current only titles held now
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function titles(
        string $fighter_id,
        ?string $body = null,
        ?string $division = null,
        ?string $level = null,
        ?bool $current = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/fighters/{id}/titles', [
            'id' => $fighter_id,
            'body' => $body,
            'division' => $division,
            'level' => $level,
            'current' => $current,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * A fighter's rating month by month since 1960, with the rank held. Plan: Archive.
     *
     * GET /v1/fighters/{id}/ratings
     *
     * @param string $fighter_id a fighter, such as fi_xyeh3zj8
     * @param string|null $interval how far apart the points are
     * @param int|null $per_page rows a page, up to 50
     * @param int|null $page which page
     * @param string|null $cursor where a page starts, from meta['next_cursor']
     */
    public function ratings(
        string $fighter_id,
        ?string $interval = null,
        ?int $per_page = null,
        ?int $page = null,
        ?string $cursor = null,
    ): Response {
        return $this->client->get('/v1/fighters/{id}/ratings', [
            'id' => $fighter_id,
            'interval' => $interval,
            'per_page' => $per_page,
            'page' => $page,
            'cursor' => $cursor,
        ]);
    }

    /**
     * Every meeting of two fighters, with the wins of each. Plan: Archive.
     *
     * GET /v1/fighters/{id}/vs/{other}
     *
     * @param string $fighter_id a fighter, such as fi_xyeh3zj8
     * @param string $opponent_id the other fighter
     */
    public function headToHead(string $fighter_id, string $opponent_id): Response
    {
        return $this->client->get('/v1/fighters/{id}/vs/{other}', ['id' => $fighter_id, 'other' => $opponent_id]);
    }
}

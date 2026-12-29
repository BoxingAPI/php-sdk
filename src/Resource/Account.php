<?php

declare(strict_types=1);

namespace BoxingApi\Resource;

use BoxingApi\Client;
use BoxingApi\Response;

/** Your key. */
final class Account
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * The plan, calls used and the limits. Not counted as a call. Plan: Free.
     *
     * GET /v1/usage
     */
    public function usage(): Response
    {
        return $this->client->get('/v1/usage');
    }
}

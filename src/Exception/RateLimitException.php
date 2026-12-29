<?php

declare(strict_types=1);

namespace BoxingApi\Exception;

/** Too many calls this minute, and the retries ran out. */
class RateLimitException extends ApiException
{
}

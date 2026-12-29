<?php

declare(strict_types=1);

namespace BoxingApi\Exception;

/** The day's calls (free key) or the month's calls are spent. Never tried again. */
class QuotaExceededException extends RateLimitException
{
}

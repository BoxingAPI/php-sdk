<?php

declare(strict_types=1);

namespace BoxingApi\Exception;

/** The call, or the date asked for, is on a bigger plan. */
class UpgradeRequiredException extends ApiException
{
    /** The plan that opens it, as the API names it. */
    public function planNeeded(): ?string
    {
        $plan = $this->error['plan_needed'] ?? null;
        return $plan === null ? null : implode(', ', (array) $plan);
    }
}

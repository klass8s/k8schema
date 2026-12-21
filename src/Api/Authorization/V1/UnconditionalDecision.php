<?php

declare(strict_types=1);

namespace K8Schema\Api\Authorization\V1;

use ArrayObject;
use JsonSerializable;

/**
 * UnconditionalDecision represents the data associated with an unconditional
 * decision.
 */
class UnconditionalDecision implements JsonSerializable
{
    /**
     * evaluationError is an indication that some error occurred during the
     * authorization check. It is entirely possible to get an error and be able to
     * continue determine authorization status in spite of it. For instance, RBAC can
     * be missing a role, but enough roles are still present and bound to reason about
     * the request.
     */
    private string|null $evaluationError = null;

    /**
     * reason is optional. It indicates why a request was allowed or denied.
     */
    private string|null $reason = null;

    public function __construct()
    {
    }

    public function getEvaluationError(): string|null
    {
        return $this->evaluationError;
    }

    public function getReason(): string|null
    {
        return $this->reason;
    }

    public function setEvaluationError(string $evaluationError): self
    {
        $this->evaluationError = $evaluationError;

        return $this;
    }

    public function setReason(string $reason): self
    {
        $this->reason = $reason;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'evaluationError' => $this->evaluationError,
            'reason' => $this->reason,
        ]);
    }
}

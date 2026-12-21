<?php

declare(strict_types=1);

namespace K8Schema\Api\Authorization\V1;

use ArrayObject;
use JsonSerializable;

/**
 * SubjectAccessReviewStatus
 */
class SubjectAccessReviewStatus implements JsonSerializable
{
    /**
     * allowed is true if the action would be allowed, false otherwise. allowed=true is
     * mutually exclusive with denied=true and conditionalDecision != nil.
     */
    private bool|null $allowed = null;

    /**
     * conditionalDecision represents a conditional decision returned by the
     * authorizer. When conditionalDecision is set, allowed, denied, reason and
     * evaluationError must have their zero values. The top-level decision type should
     * be ConditionsAwareDecisionTypeConditionsMap or ConditionsAwareDecisionTypeUnion,
     * as Allow/Deny/NoOpinion decisions can be represented with
     * SubjectAccessReviewStatus.Allowed and SubjectAccessReviewStatus.Denied alone.
     * May only be set if spec.authorizationOptions.handledDecisionTypes includes
     * `ConditionsMap` and `Union`. Requires the ConditionalAuthorization feature to be
     * enabled.
     */
    private ConditionsAwareDecision|null $conditionalDecision = null;

    /**
     * denied is optional. True if the action would be denied, otherwise false If
     * allowed is false, denied is false, and conditionalDecision is unset, then the
     * authorizer has no opinion on whether to authorize the action. denied=true is
     * mutually exclusive with allowed=true and conditionalDecision != nil.
     */
    private bool|null $denied = null;

    /**
     * evaluationError is an indication that some error occurred during the
     * authorization check. It is entirely possible to get an error and be able to
     * continue determine authorization status in spite of it. For instance, RBAC can
     * be missing a role, but enough roles are still present and bound to reason about
     * the request.
     */
    private string|null $evaluationError = null;

    /**
     * reason is optional.  It indicates why a request was allowed or denied.
     */
    private string|null $reason = null;

    public function __construct()
    {
    }

    public function getAllowed(): bool|null
    {
        return $this->allowed;
    }

    public function getConditionalDecision(): ConditionsAwareDecision|null
    {
        return $this->conditionalDecision;
    }

    public function getDenied(): bool|null
    {
        return $this->denied;
    }

    public function getEvaluationError(): string|null
    {
        return $this->evaluationError;
    }

    public function getReason(): string|null
    {
        return $this->reason;
    }

    public function setAllowed(bool $allowed): self
    {
        $this->allowed = $allowed;

        return $this;
    }

    public function setConditionalDecision(ConditionsAwareDecision $conditionalDecision): self
    {
        $this->conditionalDecision = $conditionalDecision;

        return $this;
    }

    public function setDenied(bool $denied): self
    {
        $this->denied = $denied;

        return $this;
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
            'allowed' => $this->allowed,
            'conditionalDecision' => $this->conditionalDecision,
            'denied' => $this->denied,
            'evaluationError' => $this->evaluationError,
            'reason' => $this->reason,
        ]);
    }
}

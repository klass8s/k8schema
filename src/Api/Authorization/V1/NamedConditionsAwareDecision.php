<?php

declare(strict_types=1);

namespace K8Schema\Api\Authorization\V1;

use ArrayObject;
use JsonSerializable;

/**
 * NamedConditionsAwareDecision is a named ConditionsAwareDecision, returned by a
 * unioned authorizer.
 */
class NamedConditionsAwareDecision implements JsonSerializable
{
    /**
     * authorizerName details the name of the authorizer that authored the condition,
     * such that the right Decision can be paired with the right authorizer when
     * evaluating the conditions, even across API server replicas. The name must be
     * stable over time. This name must be unique within a given union authorizer, not
     * necessarily globally.
     */
    private string $authorizerName;

    /**
     * decision carries the inner decision returned from the authorizer.
     */
    private ConditionsAwareDecision $decision;

    public function __construct(string $authorizerName, ConditionsAwareDecision $decision)
    {
        $this->authorizerName = $authorizerName;
        $this->decision = $decision;
    }

    public function getAuthorizerName(): string
    {
        return $this->authorizerName;
    }

    public function getDecision(): ConditionsAwareDecision
    {
        return $this->decision;
    }

    public function setAuthorizerName(string $authorizerName): self
    {
        $this->authorizerName = $authorizerName;

        return $this;
    }

    public function setDecision(ConditionsAwareDecision $decision): self
    {
        $this->decision = $decision;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'authorizerName' => $this->authorizerName,
            'decision' => $this->decision,
        ]);
    }
}

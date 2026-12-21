<?php

declare(strict_types=1);

namespace K8Schema\Api\Authorization\V1;

use ArrayObject;
use JsonSerializable;

/**
 * ConditionsMap represents a map of conditions, keyed by ID across all conditions,
 * across all effects. The ConditionsMap must have at least one Allow condition or
 * at least one Deny condition. It cannot contain more than 128 conditions in
 * total. The conditions are evaluated against data available later, to determine
 * whether the authorizer that authored the conditions allows or denies the
 * request. If all conditions in the map evaluate to false, the final decision must
 * be NoOpinion.
 */
class ConditionsMap implements JsonSerializable
{
    /**
     * allowConditions contains the conditions with Allow effect. If any such condition
     * evaluates to true, the ConditionsMap as a whole must evaluate to Allow.
     */
    private ConditionList $allowConditions;

    /**
     * denyConditions contains the conditions with Deny effect. If any such condition
     * evaluates to true or error, the ConditionsMap as a whole must evaluate to Deny.
     */
    private ConditionList $denyConditions;

    /**
     * noOpinionConditions contains the conditions with NoOpinion effect. If any such
     * condition evaluates to true or error, the ConditionsMap as a whole must evaluate
     * to NoOpinion.
     */
    private ConditionList $noOpinionConditions;

    public function __construct()
    {
        $this->allowConditions = new ConditionList();
        $this->denyConditions = new ConditionList();
        $this->noOpinionConditions = new ConditionList();
    }

    public function allowConditions(): ConditionList
    {
        return $this->allowConditions;
    }

    public function denyConditions(): ConditionList
    {
        return $this->denyConditions;
    }

    public function noOpinionConditions(): ConditionList
    {
        return $this->noOpinionConditions;
    }

    public function setAllowConditions(ConditionList $allowConditions): self
    {
        $this->allowConditions = $allowConditions;

        return $this;
    }

    public function setDenyConditions(ConditionList $denyConditions): self
    {
        $this->denyConditions = $denyConditions;

        return $this;
    }

    public function setNoOpinionConditions(ConditionList $noOpinionConditions): self
    {
        $this->noOpinionConditions = $noOpinionConditions;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'allowConditions' => $this->allowConditions,
            'denyConditions' => $this->denyConditions,
            'noOpinionConditions' => $this->noOpinionConditions,
        ]);
    }
}

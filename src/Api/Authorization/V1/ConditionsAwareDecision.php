<?php

declare(strict_types=1);

namespace K8Schema\Api\Authorization\V1;

use ArrayObject;
use JsonSerializable;

/**
 * ConditionsAwareDecision represents one authorizer's decision. It is an enum
 * type, with variants described in ConditionsAwareDecisionType, plus a reason and
 * error.
 */
class ConditionsAwareDecision implements JsonSerializable
{
    /**
     * allow represents an unconditional Allow decision. Must be non-null when type ==
     * "Allow", otherwise this field must be unset.
     */
    private UnconditionalDecision|null $allow = null;

    /**
     * conditionsMap represents a conditional decision, modelled as a map of
     * conditions. Must be non-null when type == "ConditionsMap", otherwise this field
     * must be unset.
     */
    private ConditionsMap|null $conditionsMap = null;

    /**
     * deny represents an unconditional Deny decision. Must be non-null when type ==
     * "Deny", otherwise this field must be unset.
     */
    private UnconditionalDecision|null $deny = null;

    /**
     * noOpinion represents an unconditional NoOpinion decision. Must be non-null when
     * type == "NoOpinion", otherwise this field must be unset.
     */
    private UnconditionalDecision|null $noOpinion = null;

    /**
     * type describes the type of the decision, and acts as an enum discriminator.
     */
    private string $type;

    /**
     * union forms an ordered tree of decisions, where the union decision is
     * represented by an internal node, and all other decision types are leaf nodes.
     * During evaluation, the leaf decisions are evaluated in depth-first order, until
     * an Allow or Deny decision is found. The order of the decisions should match the
     * order of the authorizers in the union authorizer for interpretability, but the
     * authorizerName is the map key. At least one of the leaves must be of type
     * ConditionsMap, as otherwise the union could be trivially reduced to just a
     * single Allow/Deny/NoOpinion.
     *
     * Must have at least one element when type == "Union", otherwise this field must
     * be unset.
     */
    private NamedConditionsAwareDecisionList $union;

    public function __construct(string $type)
    {
        $this->type = $type;
        $this->union = new NamedConditionsAwareDecisionList();
    }

    public function allow(): UnconditionalDecision
    {
        return $this->allow ??= new UnconditionalDecision();
    }

    public function conditionsMap(): ConditionsMap
    {
        return $this->conditionsMap ??= new ConditionsMap();
    }

    public function deny(): UnconditionalDecision
    {
        return $this->deny ??= new UnconditionalDecision();
    }

    public function getAllow(): UnconditionalDecision|null
    {
        return $this->allow;
    }

    public function getConditionsMap(): ConditionsMap|null
    {
        return $this->conditionsMap;
    }

    public function getDeny(): UnconditionalDecision|null
    {
        return $this->deny;
    }

    public function getNoOpinion(): UnconditionalDecision|null
    {
        return $this->noOpinion;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function noOpinion(): UnconditionalDecision
    {
        return $this->noOpinion ??= new UnconditionalDecision();
    }

    public function setAllow(UnconditionalDecision $allow): self
    {
        $this->allow = $allow;

        return $this;
    }

    public function setConditionsMap(ConditionsMap $conditionsMap): self
    {
        $this->conditionsMap = $conditionsMap;

        return $this;
    }

    public function setDeny(UnconditionalDecision $deny): self
    {
        $this->deny = $deny;

        return $this;
    }

    public function setNoOpinion(UnconditionalDecision $noOpinion): self
    {
        $this->noOpinion = $noOpinion;

        return $this;
    }

    public function setType(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function setUnion(NamedConditionsAwareDecisionList $union): self
    {
        $this->union = $union;

        return $this;
    }

    public function union(): NamedConditionsAwareDecisionList
    {
        return $this->union;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'allow' => $this->allow,
            'conditionsMap' => $this->conditionsMap,
            'deny' => $this->deny,
            'noOpinion' => $this->noOpinion,
            'type' => $this->type,
            'union' => $this->union,
        ]);
    }
}

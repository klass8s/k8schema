<?php

declare(strict_types=1);

namespace K8Schema\Api\Authorization\V1;

use ArrayObject;
use JsonSerializable;

/**
 * Condition represents a single authorization condition to be evaluated against
 * data available later in the request chain, e.g. objects available in admission.
 */
class Condition implements JsonSerializable
{
    /**
     * condition returns a string encoding of the condition to be evaluated. It is a
     * pure, deterministic function from ConditionsData to a boolean (or error). Might
     * or might not be human-readable. Optional, if the ID alone is enough for the
     * authorizer to know how to evaluate the condition.
     */
    private string|null $condition = null;

    /**
     * description is an optional human-friendly description that can be shown as an
     * error message or for debugging. Optional.
     */
    private string|null $description = null;

    /**
     * id uniquely identifies this condition within the scope of the authorizer that
     * authored it and ConditionsMap it is part of. Validated as a Kubernetes label
     * key. Any domain of form *.k8s.io or *.kubernetes.io is reserved for Kubernetes
     * use.
     */
    private string $id;

    /**
     * type describes the type of the condition, if there are multiple possibilities.
     * Should be formatted as a Kubernetes label key. Any domain of form *.k8s.io or
     * *.kubernetes.io is reserved for Kubernetes use. authorizer.kubernetes.io/cel is
     * a conditions type for CEL, handled by kube-apiserver. Optional. Can be omitted
     * if the authorizer already knows how to evaluate the condition.
     */
    private string|null $type = null;

    public function __construct(string $id)
    {
        $this->id = $id;
    }

    public function getCondition(): string|null
    {
        return $this->condition;
    }

    public function getDescription(): string|null
    {
        return $this->description;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getType(): string|null
    {
        return $this->type;
    }

    public function setCondition(string $condition): self
    {
        $this->condition = $condition;

        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function setId(string $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function setType(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'condition' => $this->condition,
            'description' => $this->description,
            'id' => $this->id,
            'type' => $this->type,
        ]);
    }
}

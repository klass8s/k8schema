<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * An empty preferred scheduling term matches all objects with implicit weight 0
 * (i.e. it's a no-op). A null preferred scheduling term matches no objects (i.e.
 * is also a no-op).
 */
class PreferredSchedulingTerm implements JsonSerializable
{
    /**
     * preference is a node selector term, associated with the corresponding weight.
     */
    private NodeSelectorTerm $preference;

    /**
     * weight is the weight associated with matching the corresponding
     * nodeSelectorTerm, in the range 1-100.
     */
    private int $weight;

    public function __construct(int $weight)
    {
        $this->preference = new NodeSelectorTerm();
        $this->weight = $weight;
    }

    public function getWeight(): int
    {
        return $this->weight;
    }

    public function preference(): NodeSelectorTerm
    {
        return $this->preference;
    }

    public function setPreference(NodeSelectorTerm $preference): self
    {
        $this->preference = $preference;

        return $this;
    }

    public function setWeight(int $weight): self
    {
        $this->weight = $weight;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'preference' => $this->preference,
            'weight' => $this->weight,
        ]);
    }
}

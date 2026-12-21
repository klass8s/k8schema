<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * A node selector represents the union of the results of one or more label queries
 * over a set of nodes; that is, it represents the OR of the selectors represented
 * by the node selector terms.
 */
class NodeSelector implements JsonSerializable
{
    /**
     * nodeSelectorTerms is a list of node selector terms. The terms are ORed.
     * Required. A list of node selector terms. The terms are ORed.
     */
    private NodeSelectorTermList $nodeSelectorTerms;

    public function __construct()
    {
        $this->nodeSelectorTerms = new NodeSelectorTermList();
    }

    public function nodeSelectorTerms(): NodeSelectorTermList
    {
        return $this->nodeSelectorTerms;
    }

    public function setNodeSelectorTerms(NodeSelectorTermList $nodeSelectorTerms): self
    {
        $this->nodeSelectorTerms = $nodeSelectorTerms;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'nodeSelectorTerms' => $this->nodeSelectorTerms,
        ]);
    }
}

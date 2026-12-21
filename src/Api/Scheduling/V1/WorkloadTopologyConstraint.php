<?php

declare(strict_types=1);

namespace K8Schema\Api\Scheduling\V1;

use ArrayObject;
use JsonSerializable;

/**
 * WorkloadTopologyConstraint defines a topology constraint for a group of pods
 * managed by a workload controller.
 */
class WorkloadTopologyConstraint implements JsonSerializable
{
    /**
     * key specifies the key of the node label representing the topology domain. All
     * pods within the PodGroup (or CompositePodGroup) must be colocated within the
     * same domain instance. Different groups can land on different domain instances
     * even if they derive from the same template. Nodes where this label is missing or
     * has an empty value do not belong to any domain instance, so pods within the
     * PodGroup/CompositePodGroup cannot be scheduled onto them. Examples:
     * "topology.kubernetes.io/rack"
     */
    private string $key;

    public function __construct(string $key)
    {
        $this->key = $key;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function setKey(string $key): self
    {
        $this->key = $key;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'key' => $this->key,
        ]);
    }
}

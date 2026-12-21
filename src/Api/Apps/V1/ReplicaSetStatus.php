<?php

declare(strict_types=1);

namespace K8Schema\Api\Apps\V1;

use ArrayObject;
use JsonSerializable;

/**
 * ReplicaSetStatus represents the current status of a ReplicaSet.
 */
class ReplicaSetStatus implements JsonSerializable
{
    /**
     * availableReplicas is the number of available non-terminating pods (ready for at
     * least minReadySeconds) for this ReplicaSet.
     */
    private int|null $availableReplicas = null;

    /**
     * conditions lists the latest available observations of a ReplicaSet's current
     * state.
     */
    private ReplicaSetConditionList $conditions;

    /**
     * fullyLabeledReplicas is the number of non-terminating pods that have labels
     * matching the labels of the pod template of the ReplicaSet.
     */
    private int|null $fullyLabeledReplicas = null;

    /**
     * observedGeneration reflects the generation of the most recently observed
     * ReplicaSet.
     */
    private int|null $observedGeneration = null;

    /**
     * readyReplicas is the number of non-terminating pods targeted by this ReplicaSet
     * with a Ready Condition.
     */
    private int|null $readyReplicas = null;

    /**
     * replicas is the most recently observed number of non-terminating pods. More
     * info: https://kubernetes.io/docs/concepts/workloads/controllers/replicaset
     */
    private int $replicas;

    /**
     * terminatingReplicas is the number of terminating pods for this ReplicaSet.
     * Terminating pods have a non-null .metadata.deletionTimestamp and have not yet
     * reached the Failed or Succeeded .status.phase.
     *
     * This is a beta field and requires enabling
     * DeploymentReplicaSetTerminatingReplicas feature (enabled by default).
     */
    private int|null $terminatingReplicas = null;

    public function __construct(int $replicas)
    {
        $this->conditions = new ReplicaSetConditionList();
        $this->replicas = $replicas;
    }

    public function conditions(): ReplicaSetConditionList
    {
        return $this->conditions;
    }

    public function getAvailableReplicas(): int|null
    {
        return $this->availableReplicas;
    }

    public function getFullyLabeledReplicas(): int|null
    {
        return $this->fullyLabeledReplicas;
    }

    public function getObservedGeneration(): int|null
    {
        return $this->observedGeneration;
    }

    public function getReadyReplicas(): int|null
    {
        return $this->readyReplicas;
    }

    public function getReplicas(): int
    {
        return $this->replicas;
    }

    public function getTerminatingReplicas(): int|null
    {
        return $this->terminatingReplicas;
    }

    public function setAvailableReplicas(int $availableReplicas): self
    {
        $this->availableReplicas = $availableReplicas;

        return $this;
    }

    public function setConditions(ReplicaSetConditionList $conditions): self
    {
        $this->conditions = $conditions;

        return $this;
    }

    public function setFullyLabeledReplicas(int $fullyLabeledReplicas): self
    {
        $this->fullyLabeledReplicas = $fullyLabeledReplicas;

        return $this;
    }

    public function setObservedGeneration(int $observedGeneration): self
    {
        $this->observedGeneration = $observedGeneration;

        return $this;
    }

    public function setReadyReplicas(int $readyReplicas): self
    {
        $this->readyReplicas = $readyReplicas;

        return $this;
    }

    public function setReplicas(int $replicas): self
    {
        $this->replicas = $replicas;

        return $this;
    }

    public function setTerminatingReplicas(int $terminatingReplicas): self
    {
        $this->terminatingReplicas = $terminatingReplicas;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'availableReplicas' => $this->availableReplicas,
            'conditions' => $this->conditions,
            'fullyLabeledReplicas' => $this->fullyLabeledReplicas,
            'observedGeneration' => $this->observedGeneration,
            'readyReplicas' => $this->readyReplicas,
            'replicas' => $this->replicas,
            'terminatingReplicas' => $this->terminatingReplicas,
        ]);
    }
}

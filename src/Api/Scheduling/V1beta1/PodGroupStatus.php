<?php

declare(strict_types=1);

namespace K8Schema\Api\Scheduling\V1beta1;

use ArrayObject;
use JsonSerializable;
use K8Schema\Apimachinery\Pkg\Apis\Meta\V1\ConditionList;

/**
 * PodGroupStatus represents information about the status of a pod group.
 */
class PodGroupStatus implements JsonSerializable
{
    /**
     * conditions represent the latest observations of the PodGroup's state.
     *
     * Known condition types: - "PodGroupInitiallyScheduled": Indicates whether the
     * scheduling requirement has been satisfied.
     *   Once this condition transitions to True, it serves as a terminal state and
     * will never revert to False,
     *   even if pods are subsequently evicted and group constraints are no longer met.
     * - "DisruptionTarget": Indicates whether the PodGroup is about to be terminated
     *   due to disruption such as preemption.
     *
     * Known reasons for the PodGroupInitiallyScheduled condition: - "Scheduled": All
     * required pods in the PodGroup have been successfully scheduled. -
     * "Unschedulable": The PodGroup cannot be scheduled due to resource constraints,
     *   affinity/anti-affinity rules, or insufficient capacity for the gang.
     * - "SchedulerError": The PodGroup cannot be scheduled due to some internal error
     *   that happened during scheduling, for example due to nodeAffinity parsing
     * errors.
     * - "PodGroupError": The PodGroup cannot be scheduled due to an invalid group
     * configuration
     *   detected during runtime validation (such as conflicting scheduler names, or
     * priority/preemption policy conflicts).
     *
     * Known reasons for the DisruptionTarget condition: - "PreemptionByScheduler": The
     * PodGroup was preempted by the scheduler to make room for
     *   higher-priority CompositePodGroups, PodGroups or Pods.
     */
    private ConditionList $conditions;

    /**
     * resourceClaimStatuses is status of resource claims.
     */
    private PodGroupResourceClaimStatusList $resourceClaimStatuses;

    public function __construct()
    {
        $this->conditions = new ConditionList();
        $this->resourceClaimStatuses = new PodGroupResourceClaimStatusList();
    }

    public function conditions(): ConditionList
    {
        return $this->conditions;
    }

    public function resourceClaimStatuses(): PodGroupResourceClaimStatusList
    {
        return $this->resourceClaimStatuses;
    }

    public function setConditions(ConditionList $conditions): self
    {
        $this->conditions = $conditions;

        return $this;
    }

    public function setResourceClaimStatuses(PodGroupResourceClaimStatusList $resourceClaimStatuses): self
    {
        $this->resourceClaimStatuses = $resourceClaimStatuses;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'conditions' => $this->conditions,
            'resourceClaimStatuses' => $this->resourceClaimStatuses,
        ]);
    }
}

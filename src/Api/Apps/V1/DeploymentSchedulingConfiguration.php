<?php

declare(strict_types=1);

namespace K8Schema\Api\Apps\V1;

use ArrayObject;
use JsonSerializable;
use K8Schema\Api\Scheduling\V1\WorkloadPodGroupDisruptionMode;
use K8Schema\Api\Scheduling\V1\WorkloadPodGroupResourceClaimList;
use K8Schema\Api\Scheduling\V1\WorkloadPodGroupSchedulingConstraints;
use K8Schema\Api\Scheduling\V1\WorkloadPodGroupSchedulingPolicy;

/**
 * DeploymentSchedulingConfiguration composes the reusable scheduling building
 * blocks from scheduling.k8s.io for use on a Deployment.
 */
class DeploymentSchedulingConfiguration implements JsonSerializable
{
    /**
     * disruptionMode defines the mode in which the Deployment's pods can be disrupted.
     * One of Single or All. If omitted, standard per-pod disruption behavior is used.
     * The All mode requires a gang schedulingPolicy. disruptionMode affects scheduler
     * preemption only. It does not affect eviction or PodDisruptionBudgets.
     */
    private WorkloadPodGroupDisruptionMode|null $disruptionMode = null;

    /**
     * resourceClaims defines which ResourceClaims may be shared among Pods in the
     * Deployment. Pods consume the devices allocated to a PodGroup's claim by defining
     * a claim in its own Spec.ResourceClaims that matches the PodGroup's claim
     * exactly. The claim must have the same name and refer to the same ResourceClaim
     * or ResourceClaimTemplate. At most 4 claims may be set, matching the limit on the
     * resulting PodGroup.
     */
    private WorkloadPodGroupResourceClaimList $resourceClaims;

    /**
     * schedulingConstraints defines optional scheduling constraints (e.g. topology)
     * for the Deployment's pods.
     */
    private WorkloadPodGroupSchedulingConstraints|null $schedulingConstraints = null;

    /**
     * schedulingPolicy defines the scheduling policy for this Deployment. If
     * spec.scheduling.schedulingPolicy is omitted, the Basic policy is used.
     * Otherwise, exactly one of Basic or Gang must be set. For Gang, minCount may be
     * omitted to derive it from replicas.
     */
    private WorkloadPodGroupSchedulingPolicy|null $schedulingPolicy = null;

    public function __construct()
    {
        $this->resourceClaims = new WorkloadPodGroupResourceClaimList();
    }

    public function disruptionMode(): WorkloadPodGroupDisruptionMode
    {
        return $this->disruptionMode ??= new WorkloadPodGroupDisruptionMode();
    }

    public function getDisruptionMode(): WorkloadPodGroupDisruptionMode|null
    {
        return $this->disruptionMode;
    }

    public function getSchedulingConstraints(): WorkloadPodGroupSchedulingConstraints|null
    {
        return $this->schedulingConstraints;
    }

    public function getSchedulingPolicy(): WorkloadPodGroupSchedulingPolicy|null
    {
        return $this->schedulingPolicy;
    }

    public function resourceClaims(): WorkloadPodGroupResourceClaimList
    {
        return $this->resourceClaims;
    }

    public function schedulingConstraints(): WorkloadPodGroupSchedulingConstraints
    {
        return $this->schedulingConstraints ??= new WorkloadPodGroupSchedulingConstraints();
    }

    public function schedulingPolicy(): WorkloadPodGroupSchedulingPolicy
    {
        return $this->schedulingPolicy ??= new WorkloadPodGroupSchedulingPolicy();
    }

    public function setDisruptionMode(WorkloadPodGroupDisruptionMode $disruptionMode): self
    {
        $this->disruptionMode = $disruptionMode;

        return $this;
    }

    public function setResourceClaims(WorkloadPodGroupResourceClaimList $resourceClaims): self
    {
        $this->resourceClaims = $resourceClaims;

        return $this;
    }

    public function setSchedulingConstraints(WorkloadPodGroupSchedulingConstraints $schedulingConstraints): self
    {
        $this->schedulingConstraints = $schedulingConstraints;

        return $this;
    }

    public function setSchedulingPolicy(WorkloadPodGroupSchedulingPolicy $schedulingPolicy): self
    {
        $this->schedulingPolicy = $schedulingPolicy;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'disruptionMode' => $this->disruptionMode,
            'resourceClaims' => $this->resourceClaims,
            'schedulingConstraints' => $this->schedulingConstraints,
            'schedulingPolicy' => $this->schedulingPolicy,
        ]);
    }
}

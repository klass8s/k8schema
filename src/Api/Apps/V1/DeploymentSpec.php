<?php

declare(strict_types=1);

namespace K8Schema\Api\Apps\V1;

use ArrayObject;
use JsonSerializable;
use K8Schema\Api\Core\V1\PodTemplateSpec;
use K8Schema\Apimachinery\Pkg\Apis\Meta\V1\LabelSelector;

/**
 * DeploymentSpec is the specification of the desired behavior of the Deployment.
 */
class DeploymentSpec implements JsonSerializable
{
    /**
     * minReadySeconds is the minimum number of seconds for which a newly created pod
     * should be ready without any of its container crashing, for it to be considered
     * available. Defaults to 0 (pod will be considered available as soon as it is
     * ready).
     */
    private int|null $minReadySeconds = null;

    /**
     * paused indicates that the deployment is paused.
     */
    private bool|null $paused = null;

    /**
     * progressDeadlineSeconds is the maximum time in seconds for a deployment to make
     * progress before it is considered to be failed. The deployment controller will
     * continue to process failed deployments and a condition with a
     * ProgressDeadlineExceeded reason will be surfaced in the deployment status. Note
     * that progress will not be estimated during the time a deployment is paused.
     * Defaults to 600s.
     */
    private int|null $progressDeadlineSeconds = null;

    /**
     * replicas is the desired number of pods. This is a pointer to distinguish between
     * explicit zero and not specified. Defaults to 1.
     */
    private int|null $replicas = null;

    /**
     * revisionHistoryLimit is the maximum number of old ReplicaSets to retain to allow
     * rollback. This is a pointer to distinguish between explicit zero and not
     * specified. Defaults to 10.
     */
    private int|null $revisionHistoryLimit = null;

    /**
     * scheduling defines the Workload-aware Scheduling configuration for this
     * Deployment. When set, it specifies the scheduling policy (basic or gang),
     * topology constraints, disruption mode, and shared resource claims. When
     * spec.scheduling is omitted, no Workload or PodGroup is created and the
     * Deployment uses standard pod-by-pod scheduling. This field is gated by the
     * WorkloadWithDeployment feature gate. Once set, this field is immutable except
     * for schedulingPolicy.gang.minCount.
     *
     * - The scheduling field can only be set when the Deployment is created. - A gang
     * schedulingPolicy requires strategy.type Recreate. - When
     * schedulingPolicy.gang.minCount is set, replicas must be 0 or at least minCount.
     * - template.spec.schedulingGroup must be unset.
     */
    private DeploymentSchedulingConfiguration|null $scheduling = null;

    /**
     * selector is a label selector for pods. Existing ReplicaSets whose pods are
     * selected by this will be the ones affected by this deployment. It must match the
     * pod template's labels.
     */
    private LabelSelector $selector;

    /**
     * strategy to use to replace existing Deployment pods with new ones.
     */
    private DeploymentStrategy|null $strategy = null;

    /**
     * template describes the pods that will be created. The only allowed
     * template.spec.restartPolicy value is "Always".
     */
    private PodTemplateSpec $template;

    public function __construct()
    {
        $this->selector = new LabelSelector();
        $this->template = new PodTemplateSpec();
    }

    public function getMinReadySeconds(): int|null
    {
        return $this->minReadySeconds;
    }

    public function getPaused(): bool|null
    {
        return $this->paused;
    }

    public function getProgressDeadlineSeconds(): int|null
    {
        return $this->progressDeadlineSeconds;
    }

    public function getReplicas(): int|null
    {
        return $this->replicas;
    }

    public function getRevisionHistoryLimit(): int|null
    {
        return $this->revisionHistoryLimit;
    }

    public function getScheduling(): DeploymentSchedulingConfiguration|null
    {
        return $this->scheduling;
    }

    public function getStrategy(): DeploymentStrategy|null
    {
        return $this->strategy;
    }

    public function scheduling(): DeploymentSchedulingConfiguration
    {
        return $this->scheduling ??= new DeploymentSchedulingConfiguration();
    }

    public function selector(): LabelSelector
    {
        return $this->selector;
    }

    public function setMinReadySeconds(int $minReadySeconds): self
    {
        $this->minReadySeconds = $minReadySeconds;

        return $this;
    }

    public function setPaused(bool $paused): self
    {
        $this->paused = $paused;

        return $this;
    }

    public function setProgressDeadlineSeconds(int $progressDeadlineSeconds): self
    {
        $this->progressDeadlineSeconds = $progressDeadlineSeconds;

        return $this;
    }

    public function setReplicas(int $replicas): self
    {
        $this->replicas = $replicas;

        return $this;
    }

    public function setRevisionHistoryLimit(int $revisionHistoryLimit): self
    {
        $this->revisionHistoryLimit = $revisionHistoryLimit;

        return $this;
    }

    public function setScheduling(DeploymentSchedulingConfiguration $scheduling): self
    {
        $this->scheduling = $scheduling;

        return $this;
    }

    public function setSelector(LabelSelector $selector): self
    {
        $this->selector = $selector;

        return $this;
    }

    public function setStrategy(DeploymentStrategy $strategy): self
    {
        $this->strategy = $strategy;

        return $this;
    }

    public function setTemplate(PodTemplateSpec $template): self
    {
        $this->template = $template;

        return $this;
    }

    public function strategy(): DeploymentStrategy
    {
        return $this->strategy ??= new DeploymentStrategy();
    }

    public function template(): PodTemplateSpec
    {
        return $this->template;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'minReadySeconds' => $this->minReadySeconds,
            'paused' => $this->paused,
            'progressDeadlineSeconds' => $this->progressDeadlineSeconds,
            'replicas' => $this->replicas,
            'revisionHistoryLimit' => $this->revisionHistoryLimit,
            'scheduling' => $this->scheduling,
            'selector' => $this->selector,
            'strategy' => $this->strategy,
            'template' => $this->template,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;
use K8Schema\DateTimeInterface;

/**
 * VolumeHealthStatus contains health information for a volume reported by a CSI
 * controller or node plugin.
 */
class VolumeHealthStatus implements JsonSerializable
{
    /**
     * healthConditions is the set of health conditions reported by a CSI plugin. At
     * most 16 conditions may be reported. An empty list means the CSI driver either
     * does not support volume health or has not reported it yet. If the driver
     * supports volume health and the volume is healthy, a Healthy condition is
     * reported.
     */
    private VolumeHealthConditionList $healthConditions;

    /**
     * lastTransitionTime is when the current set of (status, reason) pairs first
     * appeared. lastTransitionTime remains unchanged when only message associated with
     * healthConditions change.
     */
    private DateTimeInterface|null $lastTransitionTime = null;

    public function __construct()
    {
        $this->healthConditions = new VolumeHealthConditionList();
    }

    public function getLastTransitionTime(): DateTimeInterface|null
    {
        return $this->lastTransitionTime;
    }

    public function healthConditions(): VolumeHealthConditionList
    {
        return $this->healthConditions;
    }

    public function setHealthConditions(VolumeHealthConditionList $healthConditions): self
    {
        $this->healthConditions = $healthConditions;

        return $this;
    }

    public function setLastTransitionTime(DateTimeInterface $lastTransitionTime): self
    {
        $this->lastTransitionTime = $lastTransitionTime;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'healthConditions' => $this->healthConditions,
            'lastTransitionTime' => $this->lastTransitionTime,
        ]);
    }
}

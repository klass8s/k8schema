<?php

declare(strict_types=1);

namespace K8Schema\Api\Apps\V1;

use ArrayObject;
use JsonSerializable;

/**
 * RollingUpdateStatefulSetStrategy is used to communicate parameter for
 * RollingUpdateStatefulSetStrategyType.
 */
class RollingUpdateStatefulSetStrategy implements JsonSerializable
{
    /**
     * maxUnavailable is the maximum number of pods that can be unavailable during the
     * update. Value can be an absolute number (ex: 5) or a percentage of pods in the
     * update range (ex: 10%). Absolute number is calculated from percentage by
     * rounding down. This can not be 0. Defaults to 1. This field is beta-level and is
     * enabled by default. The field applies only to pods in the update range (ordinals
     * greater than or equal to Partition, up to Replicas-1). Unavailable pods below
     * Partition are not counted towards MaxUnavailable. When MaxUnavailable is a
     * percentage, it is calculated from the number of pods in that update range
     * (Replicas - Partition), not from all replicas. This setting might not be
     * effective for the OrderedReady podManagementPolicy. That policy ensures pods are
     * created and become ready one at a time.
     */
    private string|int|null $maxUnavailable = null;

    /**
     * partition indicates the ordinal at which the StatefulSet should be partitioned
     * for updates. During a rolling update, all pods from ordinal Replicas-1 to
     * Partition are updated. All pods from ordinal Partition-1 to 0 remain untouched.
     * This is helpful in being able to do a canary based deployment. The default value
     * is 0.
     */
    private int|null $partition = null;

    public function __construct()
    {
    }

    public function getMaxUnavailable(): string|int|null
    {
        return $this->maxUnavailable;
    }

    public function getPartition(): int|null
    {
        return $this->partition;
    }

    public function setMaxUnavailable(string|int $maxUnavailable): self
    {
        $this->maxUnavailable = $maxUnavailable;

        return $this;
    }

    public function setPartition(int $partition): self
    {
        $this->partition = $partition;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'maxUnavailable' => $this->maxUnavailable,
            'partition' => $this->partition,
        ]);
    }
}

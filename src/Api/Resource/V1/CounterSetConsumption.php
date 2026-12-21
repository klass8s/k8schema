<?php

declare(strict_types=1);

namespace K8Schema\Api\Resource\V1;

use ArrayObject;
use JsonSerializable;
use K8Schema\Collection\StringOrFloatMap;

/**
 * CounterSetConsumption records one allocation's resolved valueFrom consumption
 * from one counter set. The containing DeviceRequestAllocationResult identifies
 * the allocated device and its pool.
 *
 * For example, two allocations sharing a device may consume 2Gi and 3Gi from a
 * "memory" counter. Each result records only its own amount; together they consume
 * 5Gi. Releasing the first allocation leaves 3Gi charged. If the device also
 * consumes one fixed "slots" counter, that charge is accounted for separately from
 * current ResourceSlices. With unchanged slice definitions, the fixed charge
 * remains until the last non-admin allocation is released.
 */
class CounterSetConsumption implements JsonSerializable
{
    /**
     * counterSet identifies a counter set in the pool named by the containing
     * allocation result.
     */
    private string $counterSet;

    /**
     * counters records this allocation's resolved quantity for each counter in the
     * set. The map contains at most 32 counters; each quantity must be non-negative.
     */
    private StringOrFloatMap $counters;

    public function __construct(string $counterSet)
    {
        $this->counterSet = $counterSet;
        $this->counters = new StringOrFloatMap();
    }

    public function counters(): StringOrFloatMap
    {
        return $this->counters;
    }

    public function getCounterSet(): string
    {
        return $this->counterSet;
    }

    public function setCounterSet(string $counterSet): self
    {
        $this->counterSet = $counterSet;

        return $this;
    }

    public function setCounters(StringOrFloatMap $counters): self
    {
        $this->counters = $counters;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'counterSet' => $this->counterSet,
            'counters' => $this->counters,
        ]);
    }
}

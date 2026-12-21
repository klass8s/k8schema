<?php

declare(strict_types=1);

namespace K8Schema\Api\Scheduling\V1beta1;

use ArrayObject;
use JsonSerializable;

/**
 * CompositeGangSchedulingPolicy indicates that the groups belonging to the
 * composite group should be scheduled using all-or-nothing semantics.
 */
class CompositeGangSchedulingPolicy implements JsonSerializable
{
    /**
     * minGroupCount is the minimum number of child groups that must be schedulable or
     * scheduled at the same time for the scheduler to admit the entire group. It must
     * be a positive integer. This field is mutable to support workload scaling.
     *
     * Note that the scheduler operates on an eventually consistent model. Updates to
     * minGroupCount may not be immediately reflected in scheduling decisions due to
     * propagation delays. If minGroupCount is updated while a scheduling cycle is in
     * progress for that group, the new value may not take effect until the next cycle.
     * Moreover, minGroupCount is only enforced during scheduling, meaning that
     * modifications to this field do not affect already-scheduled pods, applying only
     * to those evaluated in future cycles.
     */
    private int $minGroupCount;

    public function __construct(int $minGroupCount)
    {
        $this->minGroupCount = $minGroupCount;
    }

    public function getMinGroupCount(): int
    {
        return $this->minGroupCount;
    }

    public function setMinGroupCount(int $minGroupCount): self
    {
        $this->minGroupCount = $minGroupCount;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'minGroupCount' => $this->minGroupCount,
        ]);
    }
}

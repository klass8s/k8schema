<?php

declare(strict_types=1);

namespace K8Schema\Api\Resource\V1;

use ArrayObject;
use JsonSerializable;

/**
 * Counter describes a quantity that is available in a counter set.
 */
class Counter implements JsonSerializable
{
    /**
     * consumptionPolicy defines how devices consume this counter. The consumed amount
     * is rounded up according to the policy and must satisfy its limits.
     *
     * If unset, devices can consume any amount up to the available counter value. If
     * and only if the required amount is unspecified, then the policy default is used
     * (if set) or the full counter value (if not set).
     *
     * Fixed consumption of already allocated devices is resolved using the current
     * policy and counted even if it violates the policy's limits.
     */
    private CapacityRequestPolicy|null $consumptionPolicy = null;

    /**
     * value defines how much of a certain device counter is available.
     */
    private string|float $value;

    public function __construct(string|float $value)
    {
        $this->value = $value;
    }

    public function consumptionPolicy(): CapacityRequestPolicy
    {
        return $this->consumptionPolicy ??= new CapacityRequestPolicy();
    }

    public function getConsumptionPolicy(): CapacityRequestPolicy|null
    {
        return $this->consumptionPolicy;
    }

    public function getValue(): string|float
    {
        return $this->value;
    }

    public function setConsumptionPolicy(CapacityRequestPolicy $consumptionPolicy): self
    {
        $this->consumptionPolicy = $consumptionPolicy;

        return $this;
    }

    public function setValue(string|float $value): self
    {
        $this->value = $value;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'consumptionPolicy' => $this->consumptionPolicy,
            'value' => $this->value,
        ]);
    }
}

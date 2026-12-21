<?php

declare(strict_types=1);

namespace K8Schema\Api\Resource\V1;

use ArrayObject;
use JsonSerializable;

/**
 * CounterRequirement describes how much of a counter a device consumes.
 */
class CounterRequirement implements JsonSerializable
{
    /**
     * value defines the statically consumed amount.
     *
     * Exactly one of value or valueFrom must be specified.
     */
    private string|float|null $value = null;

    /**
     * valueFrom looks up the requested capacity value in a ResourceClaim via the
     * capacity name. That value is then consumed from the counter instead of using a
     * static value defined by the driver.
     *
     * Exactly one of value or valueFrom must be specified.
     */
    private CounterValueFrom|null $valueFrom = null;

    public function __construct()
    {
    }

    public function getValue(): string|float|null
    {
        return $this->value;
    }

    public function getValueFrom(): CounterValueFrom|null
    {
        return $this->valueFrom;
    }

    public function setValue(string|float $value): self
    {
        $this->value = $value;

        return $this;
    }

    public function setValueFrom(CounterValueFrom $valueFrom): self
    {
        $this->valueFrom = $valueFrom;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'value' => $this->value,
            'valueFrom' => $this->valueFrom,
        ]);
    }
}

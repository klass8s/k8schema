<?php

declare(strict_types=1);

namespace K8Schema\Api\Resource\V1;

use ArrayObject;
use JsonSerializable;
use K8Schema\DateTimeInterface;

/**
 * The device this taint is attached to has the "effect" on any claim which does
 * not tolerate the taint and, through the claim, to pods using the claim.
 */
class DeviceTaint implements JsonSerializable
{
    /**
     * effect is the effect of the taint on claims that do not tolerate the taint and
     * through such claims on the pods using them.
     *
     * Valid effects are None, NoSchedule and NoExecute. PreferNoSchedule as used for
     * nodes is not valid here. More effects may get added in the future. Consumers
     * must treat unknown effects like None.
     */
    private string $effect;

    /**
     * key is the taint key to be applied to a device. Must be a label name.
     */
    private string $key;

    /**
     * timeAdded represents the time at which the taint was added or (only in a
     * DeviceTaintRule) the effect was modified. Added automatically during create or
     * update if not set.
     *
     * In addition, in a DeviceTaintRule a value provided during an update gets
     * replaced with the current time if the provided value is the same as the old one
     * and the new effect is different. Changing the key and/or value while keeping the
     * effect unchanged is possible and does not update the time stamp because the
     * eviction which uses it is either already started (NoExecute) or not started yet
     * (NoEffect, NoSchedule).
     */
    private DateTimeInterface|null $timeAdded = null;

    /**
     * value is the taint value corresponding to the taint key. Must be a label value.
     */
    private string|null $value = null;

    public function __construct(string $effect, string $key)
    {
        $this->effect = $effect;
        $this->key = $key;
    }

    public function getEffect(): string
    {
        return $this->effect;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getTimeAdded(): DateTimeInterface|null
    {
        return $this->timeAdded;
    }

    public function getValue(): string|null
    {
        return $this->value;
    }

    public function setEffect(string $effect): self
    {
        $this->effect = $effect;

        return $this;
    }

    public function setKey(string $key): self
    {
        $this->key = $key;

        return $this;
    }

    public function setTimeAdded(DateTimeInterface $timeAdded): self
    {
        $this->timeAdded = $timeAdded;

        return $this;
    }

    public function setValue(string $value): self
    {
        $this->value = $value;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'effect' => $this->effect,
            'key' => $this->key,
            'timeAdded' => $this->timeAdded,
            'value' => $this->value,
        ]);
    }
}

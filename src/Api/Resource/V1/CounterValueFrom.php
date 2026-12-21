<?php

declare(strict_types=1);

namespace K8Schema\Api\Resource\V1;

use ArrayObject;
use JsonSerializable;

/**
 * CounterValueFrom looks up the requested capacity value in a ResourceClaim via
 * the capacity name.
 */
class CounterValueFrom implements JsonSerializable
{
    /**
     * capacityName is the name of a capacity that can be requested in a ResourceClaim.
     * The counter value then defines a capacity that is shared between devices, in
     * contrast to the per-device capacity defined in the device's capacity map.
     * Typically a capacity is either shared or per-device, but it is also valid to use
     * the same capacity name in both places. Requests then need to be satisfied by
     * both.
     *
     * If this name has no domain prefix, the driver name from the ResourceSlice is
     * used as the domain when matching against capacity requests.
     */
    private string $capacityName;

    public function __construct(string $capacityName)
    {
        $this->capacityName = $capacityName;
    }

    public function getCapacityName(): string
    {
        return $this->capacityName;
    }

    public function setCapacityName(string $capacityName): self
    {
        $this->capacityName = $capacityName;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'capacityName' => $this->capacityName,
        ]);
    }
}

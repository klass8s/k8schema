<?php

declare(strict_types=1);

namespace K8Schema\Api\Resource\V1;

use ArrayObject;
use JsonSerializable;

/**
 * ExtendedResourceRequest defines fields which the scheduler copies onto the
 * device request it synthesizes for an extended resource.
 */
class ExtendedResourceRequest implements JsonSerializable
{
    /**
     * capacity defines the fixed capacity amounts that the scheduler requests on every
     * ResourceClaim it synthesizes to satisfy the extended resource of this class.
     *
     * The value is copied, unmodified, onto the capacity of each device request
     * synthesized for this class, so it has the same semantics as
     * DeviceRequest.capacity: it applies to each device allocation. A pod requesting
     * more than one device through the extended resource gets that capacity once per
     * device, not once per pod.
     *
     * The devices selected by this class must advertise the referenced capacities.
     * Otherwise the extended resource requests cannot be satisfied, the same way as
     * with a selector that matches no devices.
     */
    private CapacityRequirements|null $capacity = null;

    public function __construct()
    {
    }

    public function capacity(): CapacityRequirements
    {
        return $this->capacity ??= new CapacityRequirements();
    }

    public function getCapacity(): CapacityRequirements|null
    {
        return $this->capacity;
    }

    public function setCapacity(CapacityRequirements $capacity): self
    {
        $this->capacity = $capacity;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'capacity' => $this->capacity,
        ]);
    }
}

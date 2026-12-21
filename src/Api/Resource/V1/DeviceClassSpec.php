<?php

declare(strict_types=1);

namespace K8Schema\Api\Resource\V1;

use ArrayObject;
use JsonSerializable;

/**
 * DeviceClassSpec is used in a [DeviceClass] to define what can be allocated and
 * how to configure it.
 */
class DeviceClassSpec implements JsonSerializable
{
    /**
     * config defines configuration parameters that apply to each device that is
     * claimed via this class. Some classses may potentially be satisfied by multiple
     * drivers, so each instance of a vendor configuration applies to exactly one
     * driver.
     *
     * They are passed to the driver, but are not considered while allocating the
     * claim.
     */
    private DeviceClassConfigurationList $config;

    /**
     * extendedResourceName is the extended resource name for the devices of this
     * class. The devices of this class can be used to satisfy a pod's extended
     * resource requests. It has the same format as the name of a pod's extended
     * resource. It should be unique among all the device classes in a cluster. If two
     * device classes have the same name, then the class created later is picked to
     * satisfy a pod's extended resource requests. If two classes are created at the
     * same time, then the name of the class lexicographically sorted first is picked.
     */
    private string|null $extendedResourceName = null;

    /**
     * extendedResourceRequest defines how the scheduler populates the device request
     * of each ResourceClaim it synthesizes to satisfy the extended resource of this
     * class.
     *
     * This is an alpha field and requires enabling the DRAExtendedResourceCapacity
     * feature gate, which depends on DRAConsumableCapacity.
     */
    private ExtendedResourceRequest|null $extendedResourceRequest = null;

    /**
     * selectors is the list of device selectors. Each selector must be satisfied by a
     * device which is claimed via this class.
     */
    private DeviceSelectorList $selectors;

    public function __construct()
    {
        $this->config = new DeviceClassConfigurationList();
        $this->selectors = new DeviceSelectorList();
    }

    public function config(): DeviceClassConfigurationList
    {
        return $this->config;
    }

    public function extendedResourceRequest(): ExtendedResourceRequest
    {
        return $this->extendedResourceRequest ??= new ExtendedResourceRequest();
    }

    public function getExtendedResourceName(): string|null
    {
        return $this->extendedResourceName;
    }

    public function getExtendedResourceRequest(): ExtendedResourceRequest|null
    {
        return $this->extendedResourceRequest;
    }

    public function selectors(): DeviceSelectorList
    {
        return $this->selectors;
    }

    public function setConfig(DeviceClassConfigurationList $config): self
    {
        $this->config = $config;

        return $this;
    }

    public function setExtendedResourceName(string $extendedResourceName): self
    {
        $this->extendedResourceName = $extendedResourceName;

        return $this;
    }

    public function setExtendedResourceRequest(ExtendedResourceRequest $extendedResourceRequest): self
    {
        $this->extendedResourceRequest = $extendedResourceRequest;

        return $this;
    }

    public function setSelectors(DeviceSelectorList $selectors): self
    {
        $this->selectors = $selectors;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'config' => $this->config,
            'extendedResourceName' => $this->extendedResourceName,
            'extendedResourceRequest' => $this->extendedResourceRequest,
            'selectors' => $this->selectors,
        ]);
    }
}

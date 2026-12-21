<?php

declare(strict_types=1);

namespace K8Schema\Api\Resource\V1;

use ArrayObject;
use JsonSerializable;
use K8Schema\Collection\StringList;
use K8Schema\Collection\StringOrFloatMap;

/**
 * DeviceRequestAllocationResult contains the allocation result for one request.
 */
class DeviceRequestAllocationResult implements JsonSerializable
{
    /**
     * adminAccess indicates that this device was allocated for administrative access.
     * See the corresponding request field for a definition of mode.
     *
     * Admin access is disabled if this field is unset or set to false, otherwise it is
     * enabled.
     */
    private bool|null $adminAccess = null;

    /**
     * bindingConditions contains a copy of the BindingConditions from the
     * corresponding ResourceSlice at the time of allocation.
     */
    private StringList $bindingConditions;

    /**
     * bindingFailureConditions contains a copy of the BindingFailureConditions from
     * the corresponding ResourceSlice at the time of allocation.
     */
    private StringList $bindingFailureConditions;

    /**
     * consumedCapacity tracks the amount of capacity consumed per device as part of
     * the claim request. The consumed amount may differ from the requested amount: it
     * is rounded up to the nearest valid value based on the device’s requestPolicy
     * if applicable (i.e., may not be less than the requested amount).
     *
     * The total consumed capacity for each device must not exceed the DeviceCapacity's
     * Value.
     *
     * This field is populated only for devices that allow multiple allocations. All
     * capacity entries are included, even if the consumed amount is zero. The domain
     * prefix in the capacity name may be omitted if it is the same as the driver name.
     *
     * ConsumedCapacity may have at most 32 entries. The values must not be negative.
     */
    private StringOrFloatMap $consumedCapacity;

    /**
     * consumedCounters records resolved valueFrom consumption for the single device
     * identified by this allocation result, grouped by counter set in that device's
     * pool. Each result records only its own request-dependent amounts. The scheduler
     * sums these amounts across non-admin allocation results, including multiple
     * shares of the same device. Releasing one allocation releases its recorded
     * amounts without changing those of other allocations.
     *
     * Quantities are resolved at allocation time from the matching claim capacity
     * requests, including consumptionPolicy rounding. They may therefore be greater
     * than the requested amounts. If the claim omits a mapped capacity request,
     * consumption uses the shared counter's policy default, or its full value when no
     * default is defined. All resolved valueFrom counters are included, even when
     * their quantity is zero.
     *
     * The recorded amounts and counter set references remain authoritative if
     * ResourceSlice mappings, defaults, or policies change. A mapping change does not
     * move an existing allocation's consumption to a different counter set. DRA
     * drivers can use these amounts without access to ResourceSlices.
     *
     * Fixed counter consumption is not recorded here. The scheduler determines fixed
     * consumption from current ResourceSlices, including consumptionPolicy rounding,
     * and counts it once per (driver, pool, device) with at least one non-admin
     * allocation. If the device definition is missing, its fixed consumption is not
     * counted. Current fixed consumption is added to the recorded request-dependent
     * consumption; changing a counter from valueFrom to value does not replace the
     * recorded amounts.
     *
     * Current counter values still define the total budget. Reducing a counter below
     * its recorded consumption prevents further counter consumption; existing
     * allocation results are not changed. Recorded amounts are still counted if the
     * allocated device is no longer present in current ResourceSlices. Amounts that
     * refer to a missing counter set or counter are ignored.
     *
     * ResourceSlice updates do not resize or revoke existing allocations. Drivers must
     * ensure that updates remain compatible with existing allocations, or arrange for
     * affected allocations to be released first.
     *
     * This field is populated only for non-admin allocations when
     * DRASharedConsumableCapacity is enabled. An absent field means that no
     * request-dependent consumption was recorded, including for allocations made
     * before the feature was enabled. If this field is absent, the scheduler counts
     * this allocation's request-dependent counter consumption as zero. It does not
     * reconstruct that consumption from the device's current valueFrom mappings.
     *
     * The list contains at most 2 counter sets (the maximum a device may consume in a
     * ResourceSlice), keyed by counter set name. Its order has no correspondence to
     * the order of counter sets or devices in ResourceSlices.
     */
    private CounterSetConsumptionList $consumedCounters;

    /**
     * device references one device instance via its name in the driver's resource
     * pool. It must be a DNS label.
     */
    private string $device;

    /**
     * driver specifies the name of the DRA driver whose kubelet plugin should be
     * invoked to process the allocation once the claim is needed on a node.
     *
     * Must be a DNS subdomain and should end with a DNS domain owned by the vendor of
     * the driver. It should use only lower case characters.
     */
    private string $driver;

    /**
     * pool specifies the name together with the driver name and the device name field
     * identify which device was allocated (`<driver name>/<pool name>/<device name>`).
     *
     * Must not be longer than 253 characters and may contain one or more DNS
     * sub-domains separated by slashes.
     */
    private string $pool;

    /**
     * request is the name of the request in the claim which caused this device to be
     * allocated. If it references a subrequest in the firstAvailable list on a
     * DeviceRequest, this field must include both the name of the main request and the
     * subrequest using the format <main request>/<subrequest>.
     *
     * Multiple devices may have been allocated per request.
     */
    private string $request;

    /**
     * shareID uniquely identifies an individual allocation share of the device, used
     * when the device supports multiple simultaneous allocations. It serves as an
     * additional map key to differentiate concurrent shares of the same device.
     */
    private string|null $shareID = null;

    /**
     * skipNodeOperations lists node-local resource operations (gRPC calls) that will
     * be skipped for this allocated device when determining whether operations are
     * necessary on the node. If all allocated devices for a driver in a claim skip an
     * operation, that gRPC call will be skipped. It is a copy of the
     * ResourceSlice.spec.skipNodeOperations value at the time when the device was
     * allocated.
     */
    private StringList $skipNodeOperations;

    /**
     * tolerations is a copy of all tolerations specified in the request at the time
     * when the device got allocated.
     *
     * The maximum number of tolerations is 16.
     *
     * This is a beta field and requires enabling the DRADeviceTaints feature gate.
     */
    private DeviceTolerationList $tolerations;

    public function __construct(string $device, string $driver, string $pool, string $request)
    {
        $this->bindingConditions = new StringList();
        $this->bindingFailureConditions = new StringList();
        $this->consumedCapacity = new StringOrFloatMap();
        $this->consumedCounters = new CounterSetConsumptionList();
        $this->device = $device;
        $this->driver = $driver;
        $this->pool = $pool;
        $this->request = $request;
        $this->skipNodeOperations = new StringList();
        $this->tolerations = new DeviceTolerationList();
    }

    public function bindingConditions(): StringList
    {
        return $this->bindingConditions;
    }

    public function bindingFailureConditions(): StringList
    {
        return $this->bindingFailureConditions;
    }

    public function consumedCapacity(): StringOrFloatMap
    {
        return $this->consumedCapacity;
    }

    public function consumedCounters(): CounterSetConsumptionList
    {
        return $this->consumedCounters;
    }

    public function getAdminAccess(): bool|null
    {
        return $this->adminAccess;
    }

    public function getDevice(): string
    {
        return $this->device;
    }

    public function getDriver(): string
    {
        return $this->driver;
    }

    public function getPool(): string
    {
        return $this->pool;
    }

    public function getRequest(): string
    {
        return $this->request;
    }

    public function getShareID(): string|null
    {
        return $this->shareID;
    }

    public function setAdminAccess(bool $adminAccess): self
    {
        $this->adminAccess = $adminAccess;

        return $this;
    }

    public function setBindingConditions(StringList $bindingConditions): self
    {
        $this->bindingConditions = $bindingConditions;

        return $this;
    }

    public function setBindingFailureConditions(StringList $bindingFailureConditions): self
    {
        $this->bindingFailureConditions = $bindingFailureConditions;

        return $this;
    }

    public function setConsumedCapacity(StringOrFloatMap $consumedCapacity): self
    {
        $this->consumedCapacity = $consumedCapacity;

        return $this;
    }

    public function setConsumedCounters(CounterSetConsumptionList $consumedCounters): self
    {
        $this->consumedCounters = $consumedCounters;

        return $this;
    }

    public function setDevice(string $device): self
    {
        $this->device = $device;

        return $this;
    }

    public function setDriver(string $driver): self
    {
        $this->driver = $driver;

        return $this;
    }

    public function setPool(string $pool): self
    {
        $this->pool = $pool;

        return $this;
    }

    public function setRequest(string $request): self
    {
        $this->request = $request;

        return $this;
    }

    public function setShareID(string $shareID): self
    {
        $this->shareID = $shareID;

        return $this;
    }

    public function setSkipNodeOperations(StringList $skipNodeOperations): self
    {
        $this->skipNodeOperations = $skipNodeOperations;

        return $this;
    }

    public function setTolerations(DeviceTolerationList $tolerations): self
    {
        $this->tolerations = $tolerations;

        return $this;
    }

    public function skipNodeOperations(): StringList
    {
        return $this->skipNodeOperations;
    }

    public function tolerations(): DeviceTolerationList
    {
        return $this->tolerations;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'adminAccess' => $this->adminAccess,
            'bindingConditions' => $this->bindingConditions,
            'bindingFailureConditions' => $this->bindingFailureConditions,
            'consumedCapacity' => $this->consumedCapacity,
            'consumedCounters' => $this->consumedCounters,
            'device' => $this->device,
            'driver' => $this->driver,
            'pool' => $this->pool,
            'request' => $this->request,
            'shareID' => $this->shareID,
            'skipNodeOperations' => $this->skipNodeOperations,
            'tolerations' => $this->tolerations,
        ]);
    }
}

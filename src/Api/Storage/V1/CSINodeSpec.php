<?php

declare(strict_types=1);

namespace K8Schema\Api\Storage\V1;

use ArrayObject;
use JsonSerializable;

/**
 * CSINodeSpec holds information about the specification of all CSI drivers
 * installed on a node
 */
class CSINodeSpec implements JsonSerializable
{
    /**
     * driverRegistrations lists CSI drivers on this node whose topology and volume
     * attachment limit are reported by the CSI controller instead of the node. kubelet
     * adds an entry with the node ID returned by the driver's NodeGetInfo call, and
     * external-attacher then adds the driver to drivers using ControllerGetNodeInfo.
     * An entry's nodeID must match the nodeID of the drivers entry with the same name,
     * if one exists. This is an alpha field and requires enabling the
     * CSIControllerGetNodeInfo feature gate.
     */
    private CSINodeDriverRegistrationList $driverRegistrations;

    /**
     * drivers is a list of information of all CSI Drivers existing on a node. If all
     * drivers in the list are uninstalled, this can become empty. A driver in
     * driverRegistrations may be missing from this list until external-attacher adds
     * it.
     */
    private CSINodeDriverList $drivers;

    public function __construct()
    {
        $this->driverRegistrations = new CSINodeDriverRegistrationList();
        $this->drivers = new CSINodeDriverList();
    }

    public function driverRegistrations(): CSINodeDriverRegistrationList
    {
        return $this->driverRegistrations;
    }

    public function drivers(): CSINodeDriverList
    {
        return $this->drivers;
    }

    public function setDriverRegistrations(CSINodeDriverRegistrationList $driverRegistrations): self
    {
        $this->driverRegistrations = $driverRegistrations;

        return $this;
    }

    public function setDrivers(CSINodeDriverList $drivers): self
    {
        $this->drivers = $drivers;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'driverRegistrations' => $this->driverRegistrations,
            'drivers' => $this->drivers,
        ]);
    }
}

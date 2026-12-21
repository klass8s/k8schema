<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * AttachedVolume describes a volume attached to a node
 */
class AttachedVolume implements JsonSerializable
{
    /**
     * devicePath represents the path where the attached volume is available on the
     * node. On Linux nodes, this is the host block-device node (e.g. /dev/xvdX) that
     * the kubelet uses to mount and format the volume. On Windows nodes there is no
     * /dev device tree, so this carries the CSI VolumeID (the attach identity reported
     * by the CSI driver) instead of a device path.
     */
    private string $devicePath;

    /**
     * name of the attached volume
     */
    private string $name;

    public function __construct(string $devicePath, string $name)
    {
        $this->devicePath = $devicePath;
        $this->name = $name;
    }

    public function getDevicePath(): string
    {
        return $this->devicePath;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setDevicePath(string $devicePath): self
    {
        $this->devicePath = $devicePath;

        return $this;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'devicePath' => $this->devicePath,
            'name' => $this->name,
        ]);
    }
}

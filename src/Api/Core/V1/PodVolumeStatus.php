<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * PodVolumeStatus represents the status of an individual volume used by a pod.
 */
class PodVolumeStatus implements JsonSerializable
{
    /**
     * healthStatus contains health reported by the CSI node plugin for this volume on
     * the pod's node. Populated by the kubelet. This is an alpha field and requires
     * enabling the CSIVolumeHealth feature gate.
     */
    private VolumeHealthStatus|null $healthStatus = null;

    /**
     * hostPhase represents the host-level preparation phase of the volume: Pending,
     * HostMounted, Unmounting. Currently populated only for node-local ephemeral
     * volume types supported for dynamic updates (configMap, secret, projected,
     * emptyDir, and image). This is an alpha field and requires enabling the
     * DynamicNodeLocalEphemeralVolumes feature gate.
     */
    private string|null $hostPhase = null;

    /**
     * name matches an entry in pod.spec.volumes, or the name of a dynamically removed
     * volume that is still unmounting on the node.
     */
    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function getHealthStatus(): VolumeHealthStatus|null
    {
        return $this->healthStatus;
    }

    public function getHostPhase(): string|null
    {
        return $this->hostPhase;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function healthStatus(): VolumeHealthStatus
    {
        return $this->healthStatus ??= new VolumeHealthStatus();
    }

    public function setHealthStatus(VolumeHealthStatus $healthStatus): self
    {
        $this->healthStatus = $healthStatus;

        return $this;
    }

    public function setHostPhase(string $hostPhase): self
    {
        $this->hostPhase = $hostPhase;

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
            'healthStatus' => $this->healthStatus,
            'hostPhase' => $this->hostPhase,
            'name' => $this->name,
        ]);
    }
}

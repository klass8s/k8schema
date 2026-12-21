<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * CgroupOptions defines options for cgroup filesystem access.
 */
class CgroupOptions implements JsonSerializable
{
    /**
     * mountMode controls how the cgroup filesystem is mounted in the container. Valid
     * values are "ReadOnly" and "ReadWrite". If not specified, the container runtime's
     * default mount mode is used. The kubelet refuses to create a container with an
     * unrecognized value. "ReadOnly" cannot be set when the container's privileged
     * field is true. "ReadWrite" cannot be set when spec.hostNetwork is true and
     * spec.hostUsers is false.
     */
    private string|null $mountMode = null;

    public function __construct()
    {
    }

    public function getMountMode(): string|null
    {
        return $this->mountMode;
    }

    public function setMountMode(string $mountMode): self
    {
        $this->mountMode = $mountMode;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'mountMode' => $this->mountMode,
        ]);
    }
}

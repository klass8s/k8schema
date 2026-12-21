<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * NodeRuntimeHandlerFeatures is a set of features implemented by the runtime
 * handler.
 */
class NodeRuntimeHandlerFeatures implements JsonSerializable
{
    /**
     * cgroupNamespaces is set to true if the runtime handler supports specifying
     * whether to use the host cgroup namespace for privileged and non-privileged
     * containers.
     */
    private bool|null $cgroupNamespaces = null;

    /**
     * recursiveReadOnlyMounts is set to true if the runtime handler supports
     * RecursiveReadOnlyMounts.
     */
    private bool|null $recursiveReadOnlyMounts = null;

    /**
     * userNamespaces is set to true if the runtime handler supports UserNamespaces,
     * including for volumes.
     */
    private bool|null $userNamespaces = null;

    public function __construct()
    {
    }

    public function getCgroupNamespaces(): bool|null
    {
        return $this->cgroupNamespaces;
    }

    public function getRecursiveReadOnlyMounts(): bool|null
    {
        return $this->recursiveReadOnlyMounts;
    }

    public function getUserNamespaces(): bool|null
    {
        return $this->userNamespaces;
    }

    public function setCgroupNamespaces(bool $cgroupNamespaces): self
    {
        $this->cgroupNamespaces = $cgroupNamespaces;

        return $this;
    }

    public function setRecursiveReadOnlyMounts(bool $recursiveReadOnlyMounts): self
    {
        $this->recursiveReadOnlyMounts = $recursiveReadOnlyMounts;

        return $this;
    }

    public function setUserNamespaces(bool $userNamespaces): self
    {
        $this->userNamespaces = $userNamespaces;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'cgroupNamespaces' => $this->cgroupNamespaces,
            'recursiveReadOnlyMounts' => $this->recursiveReadOnlyMounts,
            'userNamespaces' => $this->userNamespaces,
        ]);
    }
}

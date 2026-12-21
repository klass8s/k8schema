<?php

declare(strict_types=1);

namespace K8Schema\Api\Storage\V1;

use ArrayObject;
use JsonSerializable;

/**
 * CSINodeDriverRegistration holds the node ID of a CSI driver whose topology and
 * volume attachment limit are reported by the CSI controller.
 */
class CSINodeDriverRegistration implements JsonSerializable
{
    /**
     * name is the name of the CSI driver. This MUST be the same name returned by the
     * CSI GetPluginInfo() call for that driver. This field is required.
     */
    private string $name;

    /**
     * nodeID is the ID of the node from the driver's point of view, as returned by the
     * driver's NodeGetInfo call. This field is required.
     */
    private string $nodeID;

    public function __construct(string $name, string $nodeID)
    {
        $this->name = $name;
        $this->nodeID = $nodeID;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getNodeID(): string
    {
        return $this->nodeID;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function setNodeID(string $nodeID): self
    {
        $this->nodeID = $nodeID;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'name' => $this->name,
            'nodeID' => $this->nodeID,
        ]);
    }
}

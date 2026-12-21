<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * ResourceFieldSelector represents container resources (cpu, memory) and their
 * output format
 */
class ResourceFieldSelector implements JsonSerializable
{
    /**
     * containerName is the name of the container: required for volumes, optional for
     * env vars
     */
    private string|null $containerName = null;

    /**
     * divisor optionally indicates how the resource from the container should be
     * scaled. If unset or 0, the resource is not scaled (divisor is treated as 1).
     */
    private string|float|null $divisor = null;

    /**
     * resource is the resource to select
     */
    private string $resource;

    public function __construct(string $resource)
    {
        $this->resource = $resource;
    }

    public function getContainerName(): string|null
    {
        return $this->containerName;
    }

    public function getDivisor(): string|float|null
    {
        return $this->divisor;
    }

    public function getResource(): string
    {
        return $this->resource;
    }

    public function setContainerName(string $containerName): self
    {
        $this->containerName = $containerName;

        return $this;
    }

    public function setDivisor(string|float $divisor): self
    {
        $this->divisor = $divisor;

        return $this;
    }

    public function setResource(string $resource): self
    {
        $this->resource = $resource;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'containerName' => $this->containerName,
            'divisor' => $this->divisor,
            'resource' => $this->resource,
        ]);
    }
}

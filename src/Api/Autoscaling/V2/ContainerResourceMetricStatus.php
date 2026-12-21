<?php

declare(strict_types=1);

namespace K8Schema\Api\Autoscaling\V2;

use ArrayObject;
use JsonSerializable;

/**
 * ContainerResourceMetricStatus indicates the current value of a resource metric
 * known to Kubernetes, as specified in requests and limits, describing a single
 * container in each pod in the current scale target (e.g. CPU or memory).  Such
 * metrics are built in to Kubernetes, and have special scaling options on top of
 * those available to normal per-pod metrics using the "pods" source.
 */
class ContainerResourceMetricStatus implements JsonSerializable
{
    /**
     * container is the name of the container in the pods of the scaling target
     */
    private string|null $container = null;

    /**
     * current contains the current value for the given metric
     */
    private MetricValueStatus|null $current = null;

    /**
     * name is the name of the resource in question.
     */
    private string|null $name = null;

    public function __construct()
    {
    }

    public function current(): MetricValueStatus
    {
        return $this->current ??= new MetricValueStatus();
    }

    public function getContainer(): string|null
    {
        return $this->container;
    }

    public function getCurrent(): MetricValueStatus|null
    {
        return $this->current;
    }

    public function getName(): string|null
    {
        return $this->name;
    }

    public function setContainer(string $container): self
    {
        $this->container = $container;

        return $this;
    }

    public function setCurrent(MetricValueStatus $current): self
    {
        $this->current = $current;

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
            'container' => $this->container,
            'current' => $this->current,
            'name' => $this->name,
        ]);
    }
}

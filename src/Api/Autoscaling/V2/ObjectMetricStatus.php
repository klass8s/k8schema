<?php

declare(strict_types=1);

namespace K8Schema\Api\Autoscaling\V2;

use ArrayObject;
use JsonSerializable;

/**
 * ObjectMetricStatus indicates the current value of a metric describing a
 * kubernetes object (for example, hits-per-second on an Ingress object).
 */
class ObjectMetricStatus implements JsonSerializable
{
    /**
     * current contains the current value for the given metric
     */
    private MetricValueStatus|null $current = null;

    /**
     * describedObject specifies the descriptions of a object,such as kind,name
     * apiVersion
     */
    private CrossVersionObjectReference|null $describedObject = null;

    /**
     * metric identifies the target metric by name and selector
     */
    private MetricIdentifier|null $metric = null;

    public function __construct()
    {
    }

    public function current(): MetricValueStatus
    {
        return $this->current ??= new MetricValueStatus();
    }

    public function getCurrent(): MetricValueStatus|null
    {
        return $this->current;
    }

    public function getDescribedObject(): CrossVersionObjectReference|null
    {
        return $this->describedObject;
    }

    public function getMetric(): MetricIdentifier|null
    {
        return $this->metric;
    }

    public function setCurrent(MetricValueStatus $current): self
    {
        $this->current = $current;

        return $this;
    }

    public function setDescribedObject(CrossVersionObjectReference $describedObject): self
    {
        $this->describedObject = $describedObject;

        return $this;
    }

    public function setMetric(MetricIdentifier $metric): self
    {
        $this->metric = $metric;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'current' => $this->current,
            'describedObject' => $this->describedObject,
            'metric' => $this->metric,
        ]);
    }
}

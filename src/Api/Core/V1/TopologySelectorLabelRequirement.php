<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;
use K8Schema\Collection\StringList;

/**
 * A topology selector requirement is a selector that matches given label. This is
 * an alpha feature and may change in the future.
 */
class TopologySelectorLabelRequirement implements JsonSerializable
{
    /**
     * key is the label key that the selector applies to.
     */
    private string $key;

    /**
     * values is an array of string values. One value must match the label to be
     * selected. Each entry in values is ORed.
     */
    private StringList $values;

    public function __construct(string $key)
    {
        $this->key = $key;
        $this->values = new StringList();
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function setKey(string $key): self
    {
        $this->key = $key;

        return $this;
    }

    public function setValues(StringList $values): self
    {
        $this->values = $values;

        return $this;
    }

    public function values(): StringList
    {
        return $this->values;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'key' => $this->key,
            'values' => $this->values,
        ]);
    }
}

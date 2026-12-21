<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;
use K8Schema\Collection\StringList;

/**
 * A scoped-resource selector requirement is a selector that contains values, a
 * scope name, and an operator that relates the scope name and values.
 */
class ScopedResourceSelectorRequirement implements JsonSerializable
{
    /**
     * operator represents a scope's relationship to a set of values. Valid operators
     * are In, NotIn, Exists, DoesNotExist.
     */
    private string $operator;

    /**
     * scopeName is the name of the scope that the selector applies to.
     */
    private string $scopeName;

    /**
     * values is an array of string values. If the operator is In or NotIn, the values
     * array must be non-empty. If the operator is Exists or DoesNotExist, the values
     * array must be empty. This array is replaced during a strategic merge patch.
     */
    private StringList $values;

    public function __construct(string $operator, string $scopeName)
    {
        $this->operator = $operator;
        $this->scopeName = $scopeName;
        $this->values = new StringList();
    }

    public function getOperator(): string
    {
        return $this->operator;
    }

    public function getScopeName(): string
    {
        return $this->scopeName;
    }

    public function setOperator(string $operator): self
    {
        $this->operator = $operator;

        return $this;
    }

    public function setScopeName(string $scopeName): self
    {
        $this->scopeName = $scopeName;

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
            'operator' => $this->operator,
            'scopeName' => $this->scopeName,
            'values' => $this->values,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * ObjectFieldSelector selects an APIVersioned field of an object.
 */
class ObjectFieldSelector implements JsonSerializable
{
    /**
     * apiVersion is the version of the schema the FieldPath is written in terms of,
     * defaults to "v1".
     */
    private string|null $apiVersion = null;

    /**
     * fieldPath is the path of the field to select in the specified API version.
     */
    private string $fieldPath;

    public function __construct(string $fieldPath)
    {
        $this->fieldPath = $fieldPath;
    }

    public function getApiVersion(): string|null
    {
        return $this->apiVersion;
    }

    public function getFieldPath(): string
    {
        return $this->fieldPath;
    }

    public function setApiVersion(string $apiVersion): self
    {
        $this->apiVersion = $apiVersion;

        return $this;
    }

    public function setFieldPath(string $fieldPath): self
    {
        $this->fieldPath = $fieldPath;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'apiVersion' => $this->apiVersion,
            'fieldPath' => $this->fieldPath,
        ]);
    }
}

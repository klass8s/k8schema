<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * Selects a key from a ConfigMap.
 */
class ConfigMapKeySelector implements JsonSerializable
{
    /**
     * key is the key to select from the ConfigMap's Data field. Keys in the BinaryData
     * field are not currently propagated to container env vars.
     */
    private string $key;

    /**
     * name of the referent. This field is effectively required, but due to backwards
     * compatibility is allowed to be empty. Instances of this type with an empty value
     * here are almost certainly wrong. More info:
     * https://kubernetes.io/docs/concepts/overview/working-with-objects/names/#names
     */
    private string|null $name = null;

    /**
     * optional specifies whether the ConfigMap or its key must be defined
     */
    private bool|null $optional = null;

    public function __construct(string $key)
    {
        $this->key = $key;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getName(): string|null
    {
        return $this->name;
    }

    public function getOptional(): bool|null
    {
        return $this->optional;
    }

    public function setKey(string $key): self
    {
        $this->key = $key;

        return $this;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function setOptional(bool $optional): self
    {
        $this->optional = $optional;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'key' => $this->key,
            'name' => $this->name,
            'optional' => $this->optional,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use K8Schema\APIResourceInterface;
use K8Schema\Apimachinery\Pkg\Apis\Meta\V1\ObjectMeta;

/**
 * Binding assigns a pod to a node.
 */
class Binding implements APIResourceInterface
{
    public const string API_VERSION = 'v1';
    public const string KIND = 'Binding';

    /**
     * metadata is the standard object's metadata. More info:
     * https://git.k8s.io/community/contributors/devel/sig-architecture/api-conventions.md#metadata
     */
    private ObjectMeta|null $metadata = null;

    /**
     * target is the node that you want to bind the pod to.
     */
    private ObjectReference $target;

    public function __construct()
    {
        $this->target = new ObjectReference();
    }

    public function getMetadata(): ObjectMeta|null
    {
        return $this->metadata;
    }

    public function metadata(): ObjectMeta
    {
        return $this->metadata ??= new ObjectMeta();
    }

    public function setMetadata(ObjectMeta $metadata): self
    {
        $this->metadata = $metadata;

        return $this;
    }

    public function setTarget(ObjectReference $target): self
    {
        $this->target = $target;

        return $this;
    }

    public function target(): ObjectReference
    {
        return $this->target;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'apiVersion' => self::API_VERSION,
            'kind' => self::KIND,
            'metadata' => $this->metadata,
            'target' => $this->target,
        ]);
    }
}

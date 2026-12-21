<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use K8Schema\APIResourceInterface;
use K8Schema\Apimachinery\Pkg\Apis\Meta\V1\ObjectMeta;

/**
 * Node is a worker node in Kubernetes. Each node will have a unique identifier in
 * the cache (i.e. in etcd).
 */
class Node implements APIResourceInterface
{
    public const string API_VERSION = 'v1';
    public const string KIND = 'Node';

    /**
     * metadata is the standard object's metadata. More info:
     * https://git.k8s.io/community/contributors/devel/sig-architecture/api-conventions.md#metadata
     */
    private ObjectMeta $metadata;

    /**
     * spec defines the behavior of a node.
     * https://git.k8s.io/community/contributors/devel/sig-architecture/api-conventions.md#spec-and-status
     */
    private NodeSpec $spec;

    /**
     * status is the most recently observed status of the node. Populated by the
     * system. Read-only. More info:
     * https://git.k8s.io/community/contributors/devel/sig-architecture/api-conventions.md#spec-and-status
     */
    private NodeStatus|null $status = null;

    public function __construct()
    {
        $this->metadata = new ObjectMeta();
        $this->spec = new NodeSpec();
    }

    public function getStatus(): NodeStatus|null
    {
        return $this->status;
    }

    public function metadata(): ObjectMeta
    {
        return $this->metadata;
    }

    public function setMetadata(ObjectMeta $metadata): self
    {
        $this->metadata = $metadata;

        return $this;
    }

    public function setSpec(NodeSpec $spec): self
    {
        $this->spec = $spec;

        return $this;
    }

    public function setStatus(NodeStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function spec(): NodeSpec
    {
        return $this->spec;
    }

    public function status(): NodeStatus
    {
        return $this->status ??= new NodeStatus();
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'apiVersion' => self::API_VERSION,
            'kind' => self::KIND,
            'metadata' => $this->metadata,
            'spec' => $this->spec,
            'status' => $this->status,
        ]);
    }
}

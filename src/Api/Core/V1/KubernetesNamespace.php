<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use K8Schema\APIResourceInterface;
use K8Schema\Apimachinery\Pkg\Apis\Meta\V1\ObjectMeta;

/**
 * Namespace provides a scope for Names. Use of multiple namespaces is optional.
 */
class KubernetesNamespace implements APIResourceInterface
{
    public const string API_VERSION = 'v1';
    public const string KIND = 'Namespace';

    /**
     * metadata is the standard object's metadata. More info:
     * https://git.k8s.io/community/contributors/devel/sig-architecture/api-conventions.md#metadata
     */
    private ObjectMeta $metadata;

    /**
     * spec defines the behavior of the Namespace. More info:
     * https://git.k8s.io/community/contributors/devel/sig-architecture/api-conventions.md#spec-and-status
     */
    private NamespaceSpec $spec;

    /**
     * status describes the current status of a Namespace. More info:
     * https://git.k8s.io/community/contributors/devel/sig-architecture/api-conventions.md#spec-and-status
     */
    private NamespaceStatus|null $status = null;

    public function __construct()
    {
        $this->metadata = new ObjectMeta();
        $this->spec = new NamespaceSpec();
    }

    public function getStatus(): NamespaceStatus|null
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

    public function setSpec(NamespaceSpec $spec): self
    {
        $this->spec = $spec;

        return $this;
    }

    public function setStatus(NamespaceStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function spec(): NamespaceSpec
    {
        return $this->spec;
    }

    public function status(): NamespaceStatus
    {
        return $this->status ??= new NamespaceStatus();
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

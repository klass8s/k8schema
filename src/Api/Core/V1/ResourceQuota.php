<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use K8Schema\APIResourceInterface;
use K8Schema\Apimachinery\Pkg\Apis\Meta\V1\ObjectMeta;

/**
 * ResourceQuota sets aggregate quota restrictions enforced per namespace
 */
class ResourceQuota implements APIResourceInterface
{
    public const string API_VERSION = 'v1';
    public const string KIND = 'ResourceQuota';

    /**
     * metadata is the standard object's metadata. More info:
     * https://git.k8s.io/community/contributors/devel/sig-architecture/api-conventions.md#metadata
     */
    private ObjectMeta $metadata;

    /**
     * spec defines the desired quota.
     * https://git.k8s.io/community/contributors/devel/sig-architecture/api-conventions.md#spec-and-status
     */
    private ResourceQuotaSpec $spec;

    /**
     * status defines the actual enforced quota and its current usage.
     * https://git.k8s.io/community/contributors/devel/sig-architecture/api-conventions.md#spec-and-status
     */
    private ResourceQuotaStatus|null $status = null;

    public function __construct()
    {
        $this->metadata = new ObjectMeta();
        $this->spec = new ResourceQuotaSpec();
    }

    public function getStatus(): ResourceQuotaStatus|null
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

    public function setSpec(ResourceQuotaSpec $spec): self
    {
        $this->spec = $spec;

        return $this;
    }

    public function setStatus(ResourceQuotaStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function spec(): ResourceQuotaSpec
    {
        return $this->spec;
    }

    public function status(): ResourceQuotaStatus
    {
        return $this->status ??= new ResourceQuotaStatus();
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

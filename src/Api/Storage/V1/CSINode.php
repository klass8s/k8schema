<?php

declare(strict_types=1);

namespace K8Schema\Api\Storage\V1;

use ArrayObject;
use K8Schema\APIResourceInterface;
use K8Schema\Apimachinery\Pkg\Apis\Meta\V1\ObjectMeta;

/**
 * CSINode holds information about all CSI drivers installed on a node. CSI drivers
 * do not need to create the CSINode object directly. As long as they use the
 * node-driver-registrar sidecar container, the kubelet will automatically populate
 * the CSINode object for the CSI driver as part of kubelet plugin registration.
 * For a driver in spec.driverRegistrations, the kubelet only adds the
 * registration, and external-attacher populates its spec.drivers entry. CSINode
 * has the same name as a node. If the object is missing, it means either there are
 * no CSI Drivers available on the node, or the Kubelet version is low enough that
 * it doesn't create this object. CSINode has an OwnerReference that points to the
 * corresponding node object.
 */
class CSINode implements APIResourceInterface
{
    public const string API_VERSION = 'storage.k8s.io/v1';
    public const string KIND = 'CSINode';

    /**
     * metadata is the standard object metadata. metadata.name must be the Kubernetes
     * node name.
     */
    private ObjectMeta $metadata;

    /**
     * spec is the specification of CSINode
     */
    private CSINodeSpec $spec;

    /**
     * status contains health and status information for the node's storage.
     */
    private CSINodeStatus|null $status = null;

    public function __construct()
    {
        $this->metadata = new ObjectMeta();
        $this->spec = new CSINodeSpec();
    }

    public function getStatus(): CSINodeStatus|null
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

    public function setSpec(CSINodeSpec $spec): self
    {
        $this->spec = $spec;

        return $this;
    }

    public function setStatus(CSINodeStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function spec(): CSINodeSpec
    {
        return $this->spec;
    }

    public function status(): CSINodeStatus
    {
        return $this->status ??= new CSINodeStatus();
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

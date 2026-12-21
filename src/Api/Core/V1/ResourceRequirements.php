<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;
use K8Schema\Collection\StringOrFloatMap;

/**
 * ResourceRequirements describes the compute resource requirements.
 */
class ResourceRequirements implements JsonSerializable
{
    /**
     * claims lists the names of resources, defined in spec.resourceClaims, that are
     * used by this container.
     *
     * This field is immutable. It can only be set for containers.
     */
    private ResourceClaimList $claims;

    /**
     * limits describes the maximum amount of compute resources allowed. For kubelet
     * cgroup enforcement: - cpu and memory: a limit of 0 is treated the same as an
     * unspecified limit. If
     *   neither the container nor the pod specifies a limit, the resource is not
     * limited.
     * - hugepages: an unspecified limit is treated the same as a limit of 0. More
     * details:
     * https://kubernetes.io/docs/concepts/configuration/manage-resources-containers/
     */
    private StringOrFloatMap $limits;

    /**
     * requests describes the minimum amount of compute resources required. If Requests
     * is omitted for a container, it defaults to Limits if that is explicitly
     * specified, otherwise to an implementation-defined value. Requests cannot exceed
     * Limits. More info:
     * https://kubernetes.io/docs/concepts/configuration/manage-resources-containers/
     */
    private StringOrFloatMap $requests;

    public function __construct()
    {
        $this->claims = new ResourceClaimList();
        $this->limits = new StringOrFloatMap();
        $this->requests = new StringOrFloatMap();
    }

    public function claims(): ResourceClaimList
    {
        return $this->claims;
    }

    public function limits(): StringOrFloatMap
    {
        return $this->limits;
    }

    public function requests(): StringOrFloatMap
    {
        return $this->requests;
    }

    public function setClaims(ResourceClaimList $claims): self
    {
        $this->claims = $claims;

        return $this;
    }

    public function setLimits(StringOrFloatMap $limits): self
    {
        $this->limits = $limits;

        return $this;
    }

    public function setRequests(StringOrFloatMap $requests): self
    {
        $this->requests = $requests;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'claims' => $this->claims,
            'limits' => $this->limits,
            'requests' => $this->requests,
        ]);
    }
}

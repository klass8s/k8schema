<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * SeccompProfile defines a pod/container's seccomp profile settings. Only one
 * profile source may be set.
 */
class SeccompProfile implements JsonSerializable
{
    /**
     * localhostProfile indicates a profile defined in a file on the node should be
     * used. The profile must be preconfigured on the node to work. Must be a
     * descending path, relative to the kubelet's configured seccomp profile location.
     * Must be set if type is "Localhost". Must NOT be set for any other type.
     */
    private string|null $localhostProfile = null;

    /**
     * oci specifies a seccomp profile stored as an artifact in an OCI registry. The
     * container runtime merges the profile with a base profile, so the effective
     * profile permits an operation only if both permit it. Must be set if type is
     * "OCI". Must NOT be set for any other type. This is an alpha field and requires
     * enabling the SecurityProfileOCI feature gate.
     */
    private SecurityProfileOCI|null $oci = null;

    /**
     * type indicates which kind of seccomp profile will be applied. Valid options are:
     *
     * Localhost - a profile defined in a file on the node should be used.
     * RuntimeDefault - the container runtime default profile should be used.
     * Unconfined - no profile should be applied. OCI - a profile pulled from an OCI
     * registry should be used, merged with a base profile (see oci.baseProfile).
     * Privileged containers cannot use it, whether it is set on the container or
     * inherited from the pod. This is an alpha value and requires enabling the
     * SecurityProfileOCI feature gate.
     */
    private string $type;

    public function __construct(string $type)
    {
        $this->type = $type;
    }

    public function getLocalhostProfile(): string|null
    {
        return $this->localhostProfile;
    }

    public function getOci(): SecurityProfileOCI|null
    {
        return $this->oci;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setLocalhostProfile(string $localhostProfile): self
    {
        $this->localhostProfile = $localhostProfile;

        return $this;
    }

    public function setOci(SecurityProfileOCI $oci): self
    {
        $this->oci = $oci;

        return $this;
    }

    public function setType(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'localhostProfile' => $this->localhostProfile,
            'oci' => $this->oci,
            'type' => $this->type,
        ]);
    }
}

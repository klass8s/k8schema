<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * SecurityProfileOCIBase specifies the base profile of an OCI security profile.
 */
class SecurityProfileOCIBase implements JsonSerializable
{
    /**
     * localhostProfile indicates a base profile defined in a file on the node should
     * be used. The profile must be preconfigured on the node to work. Must be a
     * non-empty descending path, relative to the kubelet's configured seccomp profile
     * location, of at most 4096 characters. Must be set if type is "Localhost". Must
     * NOT be set for any other type.
     */
    private string|null $localhostProfile = null;

    /**
     * type indicates which kind of base profile will be applied. Valid options are:
     *
     * Localhost - a profile defined in a file on the node should be used.
     * RuntimeDefault - the container runtime default profile should be used.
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

    public function getType(): string
    {
        return $this->type;
    }

    public function setLocalhostProfile(string $localhostProfile): self
    {
        $this->localhostProfile = $localhostProfile;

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
            'type' => $this->type,
        ]);
    }
}

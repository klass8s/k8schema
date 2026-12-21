<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * ImageVolumeSource represents a image volume resource.
 */
class ImageVolumeSource implements JsonSerializable
{
    /**
     * pullPolicy is the policy for pulling OCI objects. Possible values are: Always:
     * the kubelet always attempts to pull the reference. Container creation will fail
     * If the pull fails. Never: the kubelet never pulls the reference and only uses a
     * local image or artifact. Container creation will fail if the reference isn't
     * present. IfNotPresent: the kubelet pulls if the reference isn't already present
     * on disk. Container creation will fail if the reference isn't present and the
     * pull fails. Defaults to Always if :latest tag is specified, or IfNotPresent
     * otherwise.
     */
    private string|null $pullPolicy = null;

    /**
     * reference is required: Image or artifact reference to be used. Behaves in the
     * same way as pod.spec.containers[*].image. Pull secrets will be assembled in the
     * same way as for the container image by looking up node credentials, SA image
     * pull secrets, and pod spec image pull secrets. More info:
     * https://kubernetes.io/docs/concepts/containers/images This field is optional to
     * allow higher level config management to default or override container images in
     * workload controllers like Deployments and StatefulSets.
     */
    private string|null $reference = null;

    public function __construct()
    {
    }

    public function getPullPolicy(): string|null
    {
        return $this->pullPolicy;
    }

    public function getReference(): string|null
    {
        return $this->reference;
    }

    public function setPullPolicy(string $pullPolicy): self
    {
        $this->pullPolicy = $pullPolicy;

        return $this;
    }

    public function setReference(string $reference): self
    {
        $this->reference = $reference;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'pullPolicy' => $this->pullPolicy,
            'reference' => $this->reference,
        ]);
    }
}

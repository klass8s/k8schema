<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * EnvVarSource represents a source for the value of an EnvVar.
 */
class EnvVarSource implements JsonSerializable
{
    /**
     * configMapKeyRef selects a key of a ConfigMap.
     */
    private ConfigMapKeySelector|null $configMapKeyRef = null;

    /**
     * fieldRef selects a field of the pod: supports metadata.name, metadata.namespace,
     * `metadata.labels['<KEY>']`, `metadata.annotations['<KEY>']`, spec.nodeName,
     * spec.serviceAccountName, status.hostIP, status.podIP, status.podIPs.
     */
    private ObjectFieldSelector|null $fieldRef = null;

    /**
     * fileKeyRef selects a key of the env file. Requires the EnvFiles feature gate to
     * be enabled.
     */
    private FileKeySelector|null $fileKeyRef = null;

    /**
     * resourceFieldRef selects a resource of the container: only resources limits and
     * requests (limits.cpu, limits.memory, limits.ephemeral-storage, requests.cpu,
     * requests.memory and requests.ephemeral-storage) are currently supported.
     */
    private ResourceFieldSelector|null $resourceFieldRef = null;

    /**
     * secretKeyRef selects a key of a secret in the pod's namespace
     */
    private SecretKeySelector|null $secretKeyRef = null;

    public function __construct()
    {
    }

    public function getConfigMapKeyRef(): ConfigMapKeySelector|null
    {
        return $this->configMapKeyRef;
    }

    public function getFieldRef(): ObjectFieldSelector|null
    {
        return $this->fieldRef;
    }

    public function getFileKeyRef(): FileKeySelector|null
    {
        return $this->fileKeyRef;
    }

    public function getResourceFieldRef(): ResourceFieldSelector|null
    {
        return $this->resourceFieldRef;
    }

    public function getSecretKeyRef(): SecretKeySelector|null
    {
        return $this->secretKeyRef;
    }

    public function setConfigMapKeyRef(ConfigMapKeySelector $configMapKeyRef): self
    {
        $this->configMapKeyRef = $configMapKeyRef;

        return $this;
    }

    public function setFieldRef(ObjectFieldSelector $fieldRef): self
    {
        $this->fieldRef = $fieldRef;

        return $this;
    }

    public function setFileKeyRef(FileKeySelector $fileKeyRef): self
    {
        $this->fileKeyRef = $fileKeyRef;

        return $this;
    }

    public function setResourceFieldRef(ResourceFieldSelector $resourceFieldRef): self
    {
        $this->resourceFieldRef = $resourceFieldRef;

        return $this;
    }

    public function setSecretKeyRef(SecretKeySelector $secretKeyRef): self
    {
        $this->secretKeyRef = $secretKeyRef;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'configMapKeyRef' => $this->configMapKeyRef,
            'fieldRef' => $this->fieldRef,
            'fileKeyRef' => $this->fileKeyRef,
            'resourceFieldRef' => $this->resourceFieldRef,
            'secretKeyRef' => $this->secretKeyRef,
        ]);
    }
}

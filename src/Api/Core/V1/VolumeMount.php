<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;
use K8Schema\Collection\StringList;

/**
 * VolumeMount describes a mounting of a Volume within a container.
 */
class VolumeMount implements JsonSerializable
{
    /**
     * bindMountOptions is the list of additional bind mount options to apply when
     * mounting this volume into the container. Allowed values are noexec, nodev, and
     * nosuid. These are Linux mount options and have no effect on Windows nodes. This
     * field is not supported with image volumes. This is an alpha field and requires
     * enabling the VolumeBindMountOptions feature gate.
     */
    private StringList $bindMountOptions;

    /**
     * mountPath is the path within the container at which the volume should be
     * mounted.
     */
    private string $mountPath;

    /**
     * mountPropagation determines how mounts are propagated from the host to container
     * and the other way around. When not set, MountPropagationNone is used. This field
     * is beta in 1.10. When RecursiveReadOnly is set to IfPossible or to Enabled,
     * MountPropagation must be None or unspecified (which defaults to None).
     */
    private string|null $mountPropagation = null;

    /**
     * name must match the Name of a Volume.
     */
    private string $name;

    /**
     * readOnly mounted read-only if true, read-write otherwise (false or unspecified).
     * Defaults to false.
     */
    private bool|null $readOnly = null;

    /**
     * recursiveReadOnly specifies whether read-only mounts should be handled
     * recursively.
     *
     * If ReadOnly is false, this field has no meaning and must be unspecified.
     *
     * If ReadOnly is true, and this field is set to Disabled, the mount is not made
     * recursively read-only.  If this field is set to IfPossible, the mount is made
     * recursively read-only, if it is supported by the container runtime.  If this
     * field is set to Enabled, the mount is made recursively read-only if it is
     * supported by the container runtime, otherwise the pod will not be started and an
     * error will be generated to indicate the reason.
     *
     * If this field is set to IfPossible or Enabled, MountPropagation must be set to
     * None (or be unspecified, which defaults to None).
     *
     * If this field is not specified, it is treated as an equivalent of Disabled.
     */
    private string|null $recursiveReadOnly = null;

    /**
     * subPath is the path within the volume from which the container's volume should
     * be mounted. Defaults to "" (volume's root).
     */
    private string|null $subPath = null;

    /**
     * subPathExpr is the expanded path within the volume from which the container's
     * volume should be mounted. Behaves similarly to SubPath but environment variable
     * references $(VAR_NAME) are expanded using the container's environment. Defaults
     * to "" (volume's root). SubPathExpr and SubPath are mutually exclusive.
     */
    private string|null $subPathExpr = null;

    public function __construct(string $mountPath, string $name)
    {
        $this->bindMountOptions = new StringList();
        $this->mountPath = $mountPath;
        $this->name = $name;
    }

    public function bindMountOptions(): StringList
    {
        return $this->bindMountOptions;
    }

    public function getMountPath(): string
    {
        return $this->mountPath;
    }

    public function getMountPropagation(): string|null
    {
        return $this->mountPropagation;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getReadOnly(): bool|null
    {
        return $this->readOnly;
    }

    public function getRecursiveReadOnly(): string|null
    {
        return $this->recursiveReadOnly;
    }

    public function getSubPath(): string|null
    {
        return $this->subPath;
    }

    public function getSubPathExpr(): string|null
    {
        return $this->subPathExpr;
    }

    public function setBindMountOptions(StringList $bindMountOptions): self
    {
        $this->bindMountOptions = $bindMountOptions;

        return $this;
    }

    public function setMountPath(string $mountPath): self
    {
        $this->mountPath = $mountPath;

        return $this;
    }

    public function setMountPropagation(string $mountPropagation): self
    {
        $this->mountPropagation = $mountPropagation;

        return $this;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function setReadOnly(bool $readOnly): self
    {
        $this->readOnly = $readOnly;

        return $this;
    }

    public function setRecursiveReadOnly(string $recursiveReadOnly): self
    {
        $this->recursiveReadOnly = $recursiveReadOnly;

        return $this;
    }

    public function setSubPath(string $subPath): self
    {
        $this->subPath = $subPath;

        return $this;
    }

    public function setSubPathExpr(string $subPathExpr): self
    {
        $this->subPathExpr = $subPathExpr;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'bindMountOptions' => $this->bindMountOptions,
            'mountPath' => $this->mountPath,
            'mountPropagation' => $this->mountPropagation,
            'name' => $this->name,
            'readOnly' => $this->readOnly,
            'recursiveReadOnly' => $this->recursiveReadOnly,
            'subPath' => $this->subPath,
            'subPathExpr' => $this->subPathExpr,
        ]);
    }
}

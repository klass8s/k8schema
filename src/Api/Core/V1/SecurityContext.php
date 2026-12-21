<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * SecurityContext holds security configuration that will be applied to a
 * container. Some fields are present in both SecurityContext and
 * PodSecurityContext.  When both are set, the values in SecurityContext take
 * precedence.
 */
class SecurityContext implements JsonSerializable
{
    /**
     * allowPrivilegeEscalation controls whether a process can gain more privileges
     * than its parent process. This bool directly controls if the no_new_privs flag
     * will be set on the container process. AllowPrivilegeEscalation is true always
     * when the container is: 1) run as Privileged 2) has CAP_SYS_ADMIN Note that this
     * field cannot be set when spec.os.name is windows.
     */
    private bool|null $allowPrivilegeEscalation = null;

    /**
     * appArmorProfile is the AppArmor options to use by this container. If set, this
     * profile overrides the pod's appArmorProfile. Note that this field cannot be set
     * when spec.os.name is windows.
     */
    private AppArmorProfile|null $appArmorProfile = null;

    /**
     * capabilities is the capabilities to add/drop when running containers. Defaults
     * to the default set of capabilities granted by the container runtime. Note that
     * this field cannot be set when spec.os.name is windows.
     */
    private Capabilities|null $capabilities = null;

    /**
     * cgroupOptions holds the cgroup options for this container. If mountMode is
     * specified, the scheduler only places the pod on a node whose
     * status.declaredFeatures includes CgroupOptions. (Alpha) This field requires the
     * CgroupOptions feature gate to be enabled. This field cannot be set for ephemeral
     * containers or when spec.os.name is windows.
     */
    private CgroupOptions|null $cgroupOptions = null;

    /**
     * privileged indicates whether to run container in privileged mode. Processes in
     * privileged containers are essentially equivalent to root on the host. Defaults
     * to false. Note that this field cannot be set when spec.os.name is windows.
     */
    private bool|null $privileged = null;

    /**
     * procMount denotes the type of proc mount to use for the containers. The default
     * value is Default which uses the container runtime defaults for readonly paths
     * and masked paths. Note that this field cannot be set when spec.os.name is
     * windows.
     */
    private string|null $procMount = null;

    /**
     * readOnlyRootFilesystem indicates whether this container has a read-only root
     * filesystem. Default is false. Note that this field cannot be set when
     * spec.os.name is windows.
     */
    private bool|null $readOnlyRootFilesystem = null;

    /**
     * runAsGroup is the GID to run the entrypoint of the container process. Uses
     * runtime default if unset. May also be set in PodSecurityContext.  If set in both
     * SecurityContext and PodSecurityContext, the value specified in SecurityContext
     * takes precedence. Note that this field cannot be set when spec.os.name is
     * windows.
     */
    private int|null $runAsGroup = null;

    /**
     * runAsNonRoot indicates that the container must run as a non-root user. If true,
     * the Kubelet will validate the image at runtime to ensure that it does not run as
     * UID 0 (root) and fail to start the container if it does. If unset or false, no
     * such validation will be performed. May also be set in PodSecurityContext.  If
     * set in both SecurityContext and PodSecurityContext, the value specified in
     * SecurityContext takes precedence.
     */
    private bool|null $runAsNonRoot = null;

    /**
     * runAsUser is the UID to run the entrypoint of the container process. Defaults to
     * user specified in image metadata if unspecified. May also be set in
     * PodSecurityContext.  If set in both SecurityContext and PodSecurityContext, the
     * value specified in SecurityContext takes precedence. Note that this field cannot
     * be set when spec.os.name is windows.
     */
    private int|null $runAsUser = null;

    /**
     * seLinuxOptions is the SELinux context to be applied to the container. If
     * unspecified, the container runtime will allocate a random SELinux context for
     * each container.  May also be set in PodSecurityContext.  If set in both
     * SecurityContext and PodSecurityContext, the value specified in SecurityContext
     * takes precedence. Note that this field cannot be set when spec.os.name is
     * windows.
     */
    private SELinuxOptions|null $seLinuxOptions = null;

    /**
     * seccompProfile is the seccomp options to use by this container. If seccomp
     * options are provided at both the pod & container level, the container options
     * override the pod options. Note that this field cannot be set when spec.os.name
     * is windows.
     */
    private SeccompProfile|null $seccompProfile = null;

    /**
     * windowsOptions is the Windows specific settings applied to all containers. If
     * unspecified, the options from the PodSecurityContext will be used. If set in
     * both SecurityContext and PodSecurityContext, the value specified in
     * SecurityContext takes precedence. Note that this field cannot be set when
     * spec.os.name is linux.
     */
    private WindowsSecurityContextOptions|null $windowsOptions = null;

    public function __construct()
    {
    }

    public function capabilities(): Capabilities
    {
        return $this->capabilities ??= new Capabilities();
    }

    public function cgroupOptions(): CgroupOptions
    {
        return $this->cgroupOptions ??= new CgroupOptions();
    }

    public function getAllowPrivilegeEscalation(): bool|null
    {
        return $this->allowPrivilegeEscalation;
    }

    public function getAppArmorProfile(): AppArmorProfile|null
    {
        return $this->appArmorProfile;
    }

    public function getCapabilities(): Capabilities|null
    {
        return $this->capabilities;
    }

    public function getCgroupOptions(): CgroupOptions|null
    {
        return $this->cgroupOptions;
    }

    public function getPrivileged(): bool|null
    {
        return $this->privileged;
    }

    public function getProcMount(): string|null
    {
        return $this->procMount;
    }

    public function getReadOnlyRootFilesystem(): bool|null
    {
        return $this->readOnlyRootFilesystem;
    }

    public function getRunAsGroup(): int|null
    {
        return $this->runAsGroup;
    }

    public function getRunAsNonRoot(): bool|null
    {
        return $this->runAsNonRoot;
    }

    public function getRunAsUser(): int|null
    {
        return $this->runAsUser;
    }

    public function getSeLinuxOptions(): SELinuxOptions|null
    {
        return $this->seLinuxOptions;
    }

    public function getSeccompProfile(): SeccompProfile|null
    {
        return $this->seccompProfile;
    }

    public function getWindowsOptions(): WindowsSecurityContextOptions|null
    {
        return $this->windowsOptions;
    }

    public function seLinuxOptions(): SELinuxOptions
    {
        return $this->seLinuxOptions ??= new SELinuxOptions();
    }

    public function setAllowPrivilegeEscalation(bool $allowPrivilegeEscalation): self
    {
        $this->allowPrivilegeEscalation = $allowPrivilegeEscalation;

        return $this;
    }

    public function setAppArmorProfile(AppArmorProfile $appArmorProfile): self
    {
        $this->appArmorProfile = $appArmorProfile;

        return $this;
    }

    public function setCapabilities(Capabilities $capabilities): self
    {
        $this->capabilities = $capabilities;

        return $this;
    }

    public function setCgroupOptions(CgroupOptions $cgroupOptions): self
    {
        $this->cgroupOptions = $cgroupOptions;

        return $this;
    }

    public function setPrivileged(bool $privileged): self
    {
        $this->privileged = $privileged;

        return $this;
    }

    public function setProcMount(string $procMount): self
    {
        $this->procMount = $procMount;

        return $this;
    }

    public function setReadOnlyRootFilesystem(bool $readOnlyRootFilesystem): self
    {
        $this->readOnlyRootFilesystem = $readOnlyRootFilesystem;

        return $this;
    }

    public function setRunAsGroup(int $runAsGroup): self
    {
        $this->runAsGroup = $runAsGroup;

        return $this;
    }

    public function setRunAsNonRoot(bool $runAsNonRoot): self
    {
        $this->runAsNonRoot = $runAsNonRoot;

        return $this;
    }

    public function setRunAsUser(int $runAsUser): self
    {
        $this->runAsUser = $runAsUser;

        return $this;
    }

    public function setSeLinuxOptions(SELinuxOptions $seLinuxOptions): self
    {
        $this->seLinuxOptions = $seLinuxOptions;

        return $this;
    }

    public function setSeccompProfile(SeccompProfile $seccompProfile): self
    {
        $this->seccompProfile = $seccompProfile;

        return $this;
    }

    public function setWindowsOptions(WindowsSecurityContextOptions $windowsOptions): self
    {
        $this->windowsOptions = $windowsOptions;

        return $this;
    }

    public function windowsOptions(): WindowsSecurityContextOptions
    {
        return $this->windowsOptions ??= new WindowsSecurityContextOptions();
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'allowPrivilegeEscalation' => $this->allowPrivilegeEscalation,
            'appArmorProfile' => $this->appArmorProfile,
            'capabilities' => $this->capabilities,
            'cgroupOptions' => $this->cgroupOptions,
            'privileged' => $this->privileged,
            'procMount' => $this->procMount,
            'readOnlyRootFilesystem' => $this->readOnlyRootFilesystem,
            'runAsGroup' => $this->runAsGroup,
            'runAsNonRoot' => $this->runAsNonRoot,
            'runAsUser' => $this->runAsUser,
            'seLinuxOptions' => $this->seLinuxOptions,
            'seccompProfile' => $this->seccompProfile,
            'windowsOptions' => $this->windowsOptions,
        ]);
    }
}

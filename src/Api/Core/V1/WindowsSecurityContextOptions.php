<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * WindowsSecurityContextOptions contain Windows-specific options and credentials.
 */
class WindowsSecurityContextOptions implements JsonSerializable
{
    /**
     * gmsaCredentialSpec is where the GMSA admission webhook
     * (https://github.com/kubernetes-sigs/windows-gmsa) inlines the contents of the
     * GMSA credential spec named by the GMSACredentialSpecName field.
     */
    private string|null $gmsaCredentialSpec = null;

    /**
     * gmsaCredentialSpecName is the name of the GMSA credential spec to use.
     */
    private string|null $gmsaCredentialSpecName = null;

    /**
     * hostProcess determines if a container should be run as a 'Host Process'
     * container. All of a Pod's containers must have the same effective HostProcess
     * value (it is not allowed to have a mix of HostProcess containers and
     * non-HostProcess containers). In addition, if HostProcess is true then
     * HostNetwork must also be set to true.
     */
    private bool|null $hostProcess = null;

    /**
     * runAsUserName is the UserName in Windows to run the entrypoint of the container
     * process. Defaults to the user specified in image metadata if unspecified. May
     * also be set in PodSecurityContext. If set in both SecurityContext and
     * PodSecurityContext, the value specified in SecurityContext takes precedence.
     */
    private string|null $runAsUserName = null;

    public function __construct()
    {
    }

    public function getGmsaCredentialSpec(): string|null
    {
        return $this->gmsaCredentialSpec;
    }

    public function getGmsaCredentialSpecName(): string|null
    {
        return $this->gmsaCredentialSpecName;
    }

    public function getHostProcess(): bool|null
    {
        return $this->hostProcess;
    }

    public function getRunAsUserName(): string|null
    {
        return $this->runAsUserName;
    }

    public function setGmsaCredentialSpec(string $gmsaCredentialSpec): self
    {
        $this->gmsaCredentialSpec = $gmsaCredentialSpec;

        return $this;
    }

    public function setGmsaCredentialSpecName(string $gmsaCredentialSpecName): self
    {
        $this->gmsaCredentialSpecName = $gmsaCredentialSpecName;

        return $this;
    }

    public function setHostProcess(bool $hostProcess): self
    {
        $this->hostProcess = $hostProcess;

        return $this;
    }

    public function setRunAsUserName(string $runAsUserName): self
    {
        $this->runAsUserName = $runAsUserName;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'gmsaCredentialSpec' => $this->gmsaCredentialSpec,
            'gmsaCredentialSpecName' => $this->gmsaCredentialSpecName,
            'hostProcess' => $this->hostProcess,
            'runAsUserName' => $this->runAsUserName,
        ]);
    }
}

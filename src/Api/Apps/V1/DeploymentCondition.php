<?php

declare(strict_types=1);

namespace K8Schema\Api\Apps\V1;

use ArrayObject;
use JsonSerializable;
use K8Schema\DateTimeInterface;

/**
 * DeploymentCondition describes the state of a deployment at a certain point.
 */
class DeploymentCondition implements JsonSerializable
{
    /**
     * lastTransitionTime is the last time the condition transitioned from one status
     * to another.
     */
    private DateTimeInterface|null $lastTransitionTime = null;

    /**
     * lastUpdateTime is the last time this condition was updated.
     */
    private DateTimeInterface|null $lastUpdateTime = null;

    /**
     * message is a human readable string indicating details about the transition.
     */
    private string|null $message = null;

    /**
     * reason for the condition's last transition.
     */
    private string|null $reason = null;

    /**
     * status of the condition, one of True, False, Unknown.
     */
    private string|null $status = null;

    /**
     * type of deployment condition.
     */
    private string|null $type = null;

    public function __construct()
    {
    }

    public function getLastTransitionTime(): DateTimeInterface|null
    {
        return $this->lastTransitionTime;
    }

    public function getLastUpdateTime(): DateTimeInterface|null
    {
        return $this->lastUpdateTime;
    }

    public function getMessage(): string|null
    {
        return $this->message;
    }

    public function getReason(): string|null
    {
        return $this->reason;
    }

    public function getStatus(): string|null
    {
        return $this->status;
    }

    public function getType(): string|null
    {
        return $this->type;
    }

    public function setLastTransitionTime(DateTimeInterface $lastTransitionTime): self
    {
        $this->lastTransitionTime = $lastTransitionTime;

        return $this;
    }

    public function setLastUpdateTime(DateTimeInterface $lastUpdateTime): self
    {
        $this->lastUpdateTime = $lastUpdateTime;

        return $this;
    }

    public function setMessage(string $message): self
    {
        $this->message = $message;

        return $this;
    }

    public function setReason(string $reason): self
    {
        $this->reason = $reason;

        return $this;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;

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
            'lastTransitionTime' => $this->lastTransitionTime,
            'lastUpdateTime' => $this->lastUpdateTime,
            'message' => $this->message,
            'reason' => $this->reason,
            'status' => $this->status,
            'type' => $this->type,
        ]);
    }
}

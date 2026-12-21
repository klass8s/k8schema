<?php

declare(strict_types=1);

namespace K8Schema\Api\Authorization\V1;

use ArrayObject;
use JsonSerializable;

/**
 * SelfSubjectAccessReviewSpec is a description of the access request.  Exactly one
 * of resourceAttributes and nonResourceAttributes must be set
 */
class SelfSubjectAccessReviewSpec implements JsonSerializable
{
    /**
     * authorizationOptions contains options for specifying the client's authorization
     * abilities. If unset, only unconditional authorization is supported, for
     * backwards-compatibility. Requires the ConditionalAuthorization feature to be
     * enabled.
     */
    private AuthorizationOptions|null $authorizationOptions = null;

    /**
     * nonResourceAttributes describes information for a non-resource access request
     */
    private NonResourceAttributes|null $nonResourceAttributes = null;

    /**
     * resourceAttributes describes information for a resource access request
     */
    private ResourceAttributes|null $resourceAttributes = null;

    public function __construct()
    {
    }

    public function authorizationOptions(): AuthorizationOptions
    {
        return $this->authorizationOptions ??= new AuthorizationOptions();
    }

    public function getAuthorizationOptions(): AuthorizationOptions|null
    {
        return $this->authorizationOptions;
    }

    public function getNonResourceAttributes(): NonResourceAttributes|null
    {
        return $this->nonResourceAttributes;
    }

    public function getResourceAttributes(): ResourceAttributes|null
    {
        return $this->resourceAttributes;
    }

    public function nonResourceAttributes(): NonResourceAttributes
    {
        return $this->nonResourceAttributes ??= new NonResourceAttributes();
    }

    public function resourceAttributes(): ResourceAttributes
    {
        return $this->resourceAttributes ??= new ResourceAttributes();
    }

    public function setAuthorizationOptions(AuthorizationOptions $authorizationOptions): self
    {
        $this->authorizationOptions = $authorizationOptions;

        return $this;
    }

    public function setNonResourceAttributes(NonResourceAttributes $nonResourceAttributes): self
    {
        $this->nonResourceAttributes = $nonResourceAttributes;

        return $this;
    }

    public function setResourceAttributes(ResourceAttributes $resourceAttributes): self
    {
        $this->resourceAttributes = $resourceAttributes;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'authorizationOptions' => $this->authorizationOptions,
            'nonResourceAttributes' => $this->nonResourceAttributes,
            'resourceAttributes' => $this->resourceAttributes,
        ]);
    }
}

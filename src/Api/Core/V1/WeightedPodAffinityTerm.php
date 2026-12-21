<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * The weights of all of the matched WeightedPodAffinityTerm fields are added
 * per-node to find the most preferred node(s)
 */
class WeightedPodAffinityTerm implements JsonSerializable
{
    /**
     * podAffinityTerm is a pod affinity term, associated with the corresponding
     * weight. required.
     */
    private PodAffinityTerm $podAffinityTerm;

    /**
     * weight associated with matching the corresponding podAffinityTerm, in the range
     * 1-100.
     */
    private int $weight;

    public function __construct(PodAffinityTerm $podAffinityTerm, int $weight)
    {
        $this->podAffinityTerm = $podAffinityTerm;
        $this->weight = $weight;
    }

    public function getPodAffinityTerm(): PodAffinityTerm
    {
        return $this->podAffinityTerm;
    }

    public function getWeight(): int
    {
        return $this->weight;
    }

    public function setPodAffinityTerm(PodAffinityTerm $podAffinityTerm): self
    {
        $this->podAffinityTerm = $podAffinityTerm;

        return $this;
    }

    public function setWeight(int $weight): self
    {
        $this->weight = $weight;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'podAffinityTerm' => $this->podAffinityTerm,
            'weight' => $this->weight,
        ]);
    }
}

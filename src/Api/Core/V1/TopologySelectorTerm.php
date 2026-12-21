<?php

declare(strict_types=1);

namespace K8Schema\Api\Core\V1;

use ArrayObject;
use JsonSerializable;

/**
 * A topology selector term represents the result of label queries. A null or empty
 * topology selector term matches no objects. The requirements of them are ANDed.
 * It provides a subset of functionality as NodeSelectorTerm. This is an alpha
 * feature and may change in the future.
 */
class TopologySelectorTerm implements JsonSerializable
{
    /**
     * matchLabelExpressions is a list of topology selector requirements by labels.
     * Usage: Fields of type []TopologySelectorTerm must be listType=atomic. A list of
     * topology selector requirements by labels.
     */
    private TopologySelectorLabelRequirementList $matchLabelExpressions;

    public function __construct()
    {
        $this->matchLabelExpressions = new TopologySelectorLabelRequirementList();
    }

    public function matchLabelExpressions(): TopologySelectorLabelRequirementList
    {
        return $this->matchLabelExpressions;
    }

    public function setMatchLabelExpressions(TopologySelectorLabelRequirementList $matchLabelExpressions): self
    {
        $this->matchLabelExpressions = $matchLabelExpressions;

        return $this;
    }

    public function jsonSerialize(): ArrayObject
    {
        return new ArrayObject([
            'matchLabelExpressions' => $this->matchLabelExpressions,
        ]);
    }
}

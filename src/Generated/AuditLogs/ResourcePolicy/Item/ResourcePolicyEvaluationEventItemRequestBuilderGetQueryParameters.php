<?php

namespace Microsoft\Graph\Beta\Generated\AuditLogs\ResourcePolicy\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Get a resourcePolicyEvaluationEvent object that represents an Entra Resource Policy (ERP) evaluation audit event. Events are retained for seven days with Microsoft Entra ID Free and 30 days with Microsoft Entra ID P1 or P2.
*/
class ResourcePolicyEvaluationEventItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("%24expand")
     * @var array<string>|null $expand Expand related entities
    */
    public ?array $expand = null;
    
    /**
     * @QueryParameter("%24select")
     * @var array<string>|null $select Select properties to be returned
    */
    public ?array $select = null;
    
    /**
     * Instantiates a new ResourcePolicyEvaluationEventItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<string>|null $expand Expand related entities
     * @param array<string>|null $select Select properties to be returned
    */
    public function __construct(?array $expand = null, ?array $select = null) {
        $this->expand = $expand;
        $this->select = $select;
    }

}

<?php

namespace Microsoft\Graph\Beta\Generated\Users\Item\Communications;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * The user's communications settings on Teams. The userCloudCommunication resource is deprecated and will stop returning data on December 31, 2026. For administrative scenarios, use Get-CsUserCallingSettings to view delegates and delegators instead.
*/
class CommunicationsRequestBuilderGetQueryParameters 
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
     * Instantiates a new CommunicationsRequestBuilderGetQueryParameters and sets the default values.
     * @param array<string>|null $expand Expand related entities
     * @param array<string>|null $select Select properties to be returned
    */
    public function __construct(?array $expand = null, ?array $select = null) {
        $this->expand = $expand;
        $this->select = $select;
    }

}

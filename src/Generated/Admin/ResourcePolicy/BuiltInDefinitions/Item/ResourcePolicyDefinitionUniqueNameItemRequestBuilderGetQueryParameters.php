<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ResourcePolicy\BuiltInDefinitions\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * The read-only Microsoft-authored policy definitions available to the tenant. Built-in definitions and their previous versions can't be created, updated, or deleted by callers.
*/
class ResourcePolicyDefinitionUniqueNameItemRequestBuilderGetQueryParameters 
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
     * Instantiates a new ResourcePolicyDefinitionUniqueNameItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<string>|null $expand Expand related entities
     * @param array<string>|null $select Select properties to be returned
    */
    public function __construct(?array $expand = null, ?array $select = null) {
        $this->expand = $expand;
        $this->select = $select;
    }

}

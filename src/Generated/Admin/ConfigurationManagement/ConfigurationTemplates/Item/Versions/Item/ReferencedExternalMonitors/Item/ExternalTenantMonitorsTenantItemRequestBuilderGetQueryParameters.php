<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ConfigurationTemplates\Item\Versions\Item\ReferencedExternalMonitors\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Read-only references to monitors in other tenants, grouped by tenant. Supports $expand. To include monitor identifiers, use $expand=referencedExternalMonitors($expand=monitors($select=id)). Only the monitor id is available in this nested expansion.
*/
class ExternalTenantMonitorsTenantItemRequestBuilderGetQueryParameters 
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
     * Instantiates a new ExternalTenantMonitorsTenantItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<string>|null $expand Expand related entities
     * @param array<string>|null $select Select properties to be returned
    */
    public function __construct(?array $expand = null, ?array $select = null) {
        $this->expand = $expand;
        $this->select = $select;
    }

}

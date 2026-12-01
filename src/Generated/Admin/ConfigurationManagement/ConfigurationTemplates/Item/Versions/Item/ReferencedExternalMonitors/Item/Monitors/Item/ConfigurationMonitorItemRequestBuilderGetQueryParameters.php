<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ConfigurationTemplates\Item\Versions\Item\ReferencedExternalMonitors\Item\Monitors\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * The monitors in the external tenant that reference the template version. Read-only. When expanded through referencedExternalMonitors, only $select=id is supported.
*/
class ConfigurationMonitorItemRequestBuilderGetQueryParameters 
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
     * Instantiates a new ConfigurationMonitorItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<string>|null $expand Expand related entities
     * @param array<string>|null $select Select properties to be returned
    */
    public function __construct(?array $expand = null, ?array $select = null) {
        $this->expand = $expand;
        $this->select = $select;
    }

}

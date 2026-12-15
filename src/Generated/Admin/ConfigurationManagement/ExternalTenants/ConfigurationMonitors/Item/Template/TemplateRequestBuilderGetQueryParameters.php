<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ExternalTenants\ConfigurationMonitors\Item\Template;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * The template version referenced by the monitor. Supply templateId and version inline when creating a template-linked monitor. Supports $expand; cross-tenant expansion requires $select=version,templateId. Direct writes to the /template navigation endpoint aren't supported.
*/
class TemplateRequestBuilderGetQueryParameters 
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
     * Instantiates a new TemplateRequestBuilderGetQueryParameters and sets the default values.
     * @param array<string>|null $expand Expand related entities
     * @param array<string>|null $select Select properties to be returned
    */
    public function __construct(?array $expand = null, ?array $select = null) {
        $this->expand = $expand;
        $this->select = $select;
    }

}

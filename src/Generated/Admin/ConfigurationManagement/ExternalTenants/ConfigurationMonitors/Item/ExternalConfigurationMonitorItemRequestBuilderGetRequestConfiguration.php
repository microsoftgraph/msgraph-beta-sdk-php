<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ExternalTenants\ConfigurationMonitors\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ExternalConfigurationMonitorItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ExternalConfigurationMonitorItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ExternalConfigurationMonitorItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ExternalConfigurationMonitorItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ExternalConfigurationMonitorItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ExternalConfigurationMonitorItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ExternalConfigurationMonitorItemRequestBuilderGetQueryParameters.
     * @param array<string>|null $expand Expand related entities
     * @param array<string>|null $select Select properties to be returned
     * @return ExternalConfigurationMonitorItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $expand = null, ?array $select = null): ExternalConfigurationMonitorItemRequestBuilderGetQueryParameters {
        return new ExternalConfigurationMonitorItemRequestBuilderGetQueryParameters($expand, $select);
    }

}

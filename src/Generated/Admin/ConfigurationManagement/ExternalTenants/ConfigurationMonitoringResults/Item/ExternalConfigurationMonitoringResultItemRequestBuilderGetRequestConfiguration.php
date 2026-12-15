<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ExternalTenants\ConfigurationMonitoringResults\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ExternalConfigurationMonitoringResultItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ExternalConfigurationMonitoringResultItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ExternalConfigurationMonitoringResultItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ExternalConfigurationMonitoringResultItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ExternalConfigurationMonitoringResultItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ExternalConfigurationMonitoringResultItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ExternalConfigurationMonitoringResultItemRequestBuilderGetQueryParameters.
     * @param array<string>|null $expand Expand related entities
     * @param array<string>|null $select Select properties to be returned
     * @return ExternalConfigurationMonitoringResultItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $expand = null, ?array $select = null): ExternalConfigurationMonitoringResultItemRequestBuilderGetQueryParameters {
        return new ExternalConfigurationMonitoringResultItemRequestBuilderGetQueryParameters($expand, $select);
    }

}

<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ExternalTenants;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class ExternalTenantsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var ExternalTenantsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?ExternalTenantsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new ExternalTenantsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param ExternalTenantsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?ExternalTenantsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new ExternalTenantsRequestBuilderGetQueryParameters.
     * @param array<string>|null $expand Expand related entities
     * @param array<string>|null $select Select properties to be returned
     * @return ExternalTenantsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $expand = null, ?array $select = null): ExternalTenantsRequestBuilderGetQueryParameters {
        return new ExternalTenantsRequestBuilderGetQueryParameters($expand, $select);
    }

}

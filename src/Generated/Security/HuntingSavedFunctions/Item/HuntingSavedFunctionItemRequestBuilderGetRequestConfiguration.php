<?php

namespace Microsoft\Graph\Beta\Generated\Security\HuntingSavedFunctions\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class HuntingSavedFunctionItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var HuntingSavedFunctionItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?HuntingSavedFunctionItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new HuntingSavedFunctionItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param HuntingSavedFunctionItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?HuntingSavedFunctionItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new HuntingSavedFunctionItemRequestBuilderGetQueryParameters.
     * @param array<string>|null $expand Expand related entities
     * @param array<string>|null $select Select properties to be returned
     * @return HuntingSavedFunctionItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $expand = null, ?array $select = null): HuntingSavedFunctionItemRequestBuilderGetQueryParameters {
        return new HuntingSavedFunctionItemRequestBuilderGetQueryParameters($expand, $select);
    }

}

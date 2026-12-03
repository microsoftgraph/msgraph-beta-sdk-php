<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ConfigurationTemplates\Item\Versions\Item\ReferencedExternalMonitors\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ConfigurationTemplates\Item\Versions\Item\ReferencedExternalMonitors\Item\Monitors\MonitorsRequestBuilder;
use Microsoft\Graph\Beta\Generated\Models\ExternalTenantMonitors;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to manage the referencedExternalMonitors property of the microsoft.graph.configurationTemplateVersion entity.
*/
class ExternalTenantMonitorsTenantItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Provides operations to manage the monitors property of the microsoft.graph.externalTenantMonitors entity.
    */
    public function monitors(): MonitorsRequestBuilder {
        return new MonitorsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new ExternalTenantMonitorsTenantItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/admin/configurationManagement/configurationTemplates/{configurationTemplate%2Did}/versions/{configurationTemplateVersion%2Dversion}/referencedExternalMonitors/{externalTenantMonitors%2DtenantId}{?%24expand,%24select}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Read-only references to monitors in other tenants, grouped by tenant. Supports $expand. To include monitor identifiers, use $expand=referencedExternalMonitors($expand=monitors($select=id)). Only the monitor id is available in this nested expansion.
     * @param ExternalTenantMonitorsTenantItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ExternalTenantMonitors|null>
     * @throws Exception
    */
    public function get(?ExternalTenantMonitorsTenantItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ExternalTenantMonitors::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Read-only references to monitors in other tenants, grouped by tenant. Supports $expand. To include monitor identifiers, use $expand=referencedExternalMonitors($expand=monitors($select=id)). Only the monitor id is available in this nested expansion.
     * @param ExternalTenantMonitorsTenantItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ExternalTenantMonitorsTenantItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return ExternalTenantMonitorsTenantItemRequestBuilder
    */
    public function withUrl(string $rawUrl): ExternalTenantMonitorsTenantItemRequestBuilder {
        return new ExternalTenantMonitorsTenantItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

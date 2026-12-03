<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ConfigurationTemplates\Item\Versions\Item\ReferencedInternalMonitors;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ConfigurationTemplates\Item\Versions\Item\ReferencedInternalMonitors\Count\CountRequestBuilder;
use Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ConfigurationTemplates\Item\Versions\Item\ReferencedInternalMonitors\Item\ConfigurationMonitorItemRequestBuilder;
use Microsoft\Graph\Beta\Generated\Models\ConfigurationMonitorCollectionResponse;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to manage the referencedInternalMonitors property of the microsoft.graph.configurationTemplateVersion entity.
*/
class ReferencedInternalMonitorsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Provides operations to count the resources in the collection.
    */
    public function count(): CountRequestBuilder {
        return new CountRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Provides operations to manage the referencedInternalMonitors property of the microsoft.graph.configurationTemplateVersion entity.
     * @param string $configurationMonitorId The unique identifier of configurationMonitor
     * @return ConfigurationMonitorItemRequestBuilder
    */
    public function byConfigurationMonitorId(string $configurationMonitorId): ConfigurationMonitorItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['configurationMonitor%2Did'] = $configurationMonitorId;
        return new ConfigurationMonitorItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ReferencedInternalMonitorsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/admin/configurationManagement/configurationTemplates/{configurationTemplate%2Did}/versions/{configurationTemplateVersion%2Dversion}/referencedInternalMonitors{?%24count,%24expand,%24filter,%24orderby,%24search,%24select,%24skip,%24top}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * The monitors in the template's tenant that reference this version. Read-only; end users can't add or remove references directly. Supports $expand.
     * @param ReferencedInternalMonitorsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ConfigurationMonitorCollectionResponse|null>
     * @throws Exception
    */
    public function get(?ReferencedInternalMonitorsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ConfigurationMonitorCollectionResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * The monitors in the template's tenant that reference this version. Read-only; end users can't add or remove references directly. Supports $expand.
     * @param ReferencedInternalMonitorsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ReferencedInternalMonitorsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ReferencedInternalMonitorsRequestBuilder
    */
    public function withUrl(string $rawUrl): ReferencedInternalMonitorsRequestBuilder {
        return new ReferencedInternalMonitorsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

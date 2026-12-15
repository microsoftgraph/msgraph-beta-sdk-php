<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ExternalTenants\ConfigurationDrifts;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ExternalTenants\ConfigurationDrifts\Count\CountRequestBuilder;
use Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ExternalTenants\ConfigurationDrifts\Item\ExternalConfigurationDriftItemRequestBuilder;
use Microsoft\Graph\Beta\Generated\Models\ExternalConfigurationDriftCollectionResponse;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to manage the configurationDrifts property of the microsoft.graph.externalTenants entity.
*/
class ConfigurationDriftsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Provides operations to count the resources in the collection.
    */
    public function count(): CountRequestBuilder {
        return new CountRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Provides operations to manage the configurationDrifts property of the microsoft.graph.externalTenants entity.
     * @param string $externalConfigurationDriftId The unique identifier of externalConfigurationDrift
     * @return ExternalConfigurationDriftItemRequestBuilder
    */
    public function byExternalConfigurationDriftId(string $externalConfigurationDriftId): ExternalConfigurationDriftItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['externalConfigurationDrift%2Did'] = $externalConfigurationDriftId;
        return new ExternalConfigurationDriftItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ConfigurationDriftsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/admin/configurationManagement/externalTenants/configurationDrifts{?%24count,%24expand,%24filter,%24orderby,%24search,%24select,%24skip,%24top}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Get configurationDrifts from admin
     * @param ConfigurationDriftsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ExternalConfigurationDriftCollectionResponse|null>
     * @throws Exception
    */
    public function get(?ConfigurationDriftsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ExternalConfigurationDriftCollectionResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Get configurationDrifts from admin
     * @param ConfigurationDriftsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ConfigurationDriftsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ConfigurationDriftsRequestBuilder
    */
    public function withUrl(string $rawUrl): ConfigurationDriftsRequestBuilder {
        return new ConfigurationDriftsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

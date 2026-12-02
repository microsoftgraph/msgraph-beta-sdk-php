<?php

namespace Microsoft\Graph\Beta\Generated\AuditLogs\ResourcePolicy;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\AuditLogs\ResourcePolicy\Count\CountRequestBuilder;
use Microsoft\Graph\Beta\Generated\AuditLogs\ResourcePolicy\Item\ResourcePolicyEvaluationEventItemRequestBuilder;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Graph\Beta\Generated\Models\ResourcePolicyEvaluationEventCollectionResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to manage the resourcePolicy property of the microsoft.graph.auditLogRoot entity.
*/
class ResourcePolicyRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Provides operations to count the resources in the collection.
    */
    public function count(): CountRequestBuilder {
        return new CountRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Provides operations to manage the resourcePolicy property of the microsoft.graph.auditLogRoot entity.
     * @param string $resourcePolicyEvaluationEventId The unique identifier of resourcePolicyEvaluationEvent
     * @return ResourcePolicyEvaluationEventItemRequestBuilder
    */
    public function byResourcePolicyEvaluationEventId(string $resourcePolicyEvaluationEventId): ResourcePolicyEvaluationEventItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['resourcePolicyEvaluationEvent%2Did'] = $resourcePolicyEvaluationEventId;
        return new ResourcePolicyEvaluationEventItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ResourcePolicyRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/auditLogs/resourcePolicy{?%24count,%24expand,%24filter,%24orderby,%24search,%24select,%24skip,%24top}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Get a list of resourcePolicyEvaluationEvent objects that represent Entra Resource Policy (ERP) evaluation audit events for Microsoft Graph requests. Events are retained for seven days with Microsoft Entra ID Free and 30 days with Microsoft Entra ID P1 or P2.
     * @param ResourcePolicyRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ResourcePolicyEvaluationEventCollectionResponse|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/auditlogroot-list-resourcepolicy?view=graph-rest-beta Find more info here
    */
    public function get(?ResourcePolicyRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ResourcePolicyEvaluationEventCollectionResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Get a list of resourcePolicyEvaluationEvent objects that represent Entra Resource Policy (ERP) evaluation audit events for Microsoft Graph requests. Events are retained for seven days with Microsoft Entra ID Free and 30 days with Microsoft Entra ID P1 or P2.
     * @param ResourcePolicyRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ResourcePolicyRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ResourcePolicyRequestBuilder
    */
    public function withUrl(string $rawUrl): ResourcePolicyRequestBuilder {
        return new ResourcePolicyRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

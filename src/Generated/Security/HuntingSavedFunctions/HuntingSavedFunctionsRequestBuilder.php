<?php

namespace Microsoft\Graph\Beta\Generated\Security\HuntingSavedFunctions;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Graph\Beta\Generated\Models\Security\HuntingSavedFunction;
use Microsoft\Graph\Beta\Generated\Models\Security\HuntingSavedFunctionCollectionResponse;
use Microsoft\Graph\Beta\Generated\Security\HuntingSavedFunctions\Count\CountRequestBuilder;
use Microsoft\Graph\Beta\Generated\Security\HuntingSavedFunctions\Item\HuntingSavedFunctionItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to manage the huntingSavedFunctions property of the microsoft.graph.security entity.
*/
class HuntingSavedFunctionsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Provides operations to count the resources in the collection.
    */
    public function count(): CountRequestBuilder {
        return new CountRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Provides operations to manage the huntingSavedFunctions property of the microsoft.graph.security entity.
     * @param string $huntingSavedFunctionId The unique identifier of huntingSavedFunction
     * @return HuntingSavedFunctionItemRequestBuilder
    */
    public function byHuntingSavedFunctionId(string $huntingSavedFunctionId): HuntingSavedFunctionItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['huntingSavedFunction%2Did'] = $huntingSavedFunctionId;
        return new HuntingSavedFunctionItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new HuntingSavedFunctionsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/security/huntingSavedFunctions{?%24count,%24expand,%24filter,%24orderby,%24search,%24select,%24skip,%24top}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Get the huntingSavedFunction objects accessible to the caller. The collection contains saved-function metadata without body. To retrieve a function's Kusto Query Language (KQL) body before editing, get the function by ID. Delegated calls respect the signed-in user's existing Defender hunting access. Application-only callers can retrieve only shared organizational functions.
     * @param HuntingSavedFunctionsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<HuntingSavedFunctionCollectionResponse|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/security-list-huntingsavedfunctions?view=graph-rest-beta Find more info here
    */
    public function get(?HuntingSavedFunctionsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [HuntingSavedFunctionCollectionResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Create a huntingSavedFunction with a caller-provided, immutable ID. Delegated calls respect the signed-in user's existing Defender hunting access. Application-only callers can create only shared organizational functions and must set isShared to true.
     * @param HuntingSavedFunction $body The request body
     * @param HuntingSavedFunctionsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<HuntingSavedFunction|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/security-post-huntingsavedfunctions?view=graph-rest-beta Find more info here
    */
    public function post(HuntingSavedFunction $body, ?HuntingSavedFunctionsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [HuntingSavedFunction::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Get the huntingSavedFunction objects accessible to the caller. The collection contains saved-function metadata without body. To retrieve a function's Kusto Query Language (KQL) body before editing, get the function by ID. Delegated calls respect the signed-in user's existing Defender hunting access. Application-only callers can retrieve only shared organizational functions.
     * @param HuntingSavedFunctionsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?HuntingSavedFunctionsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Create a huntingSavedFunction with a caller-provided, immutable ID. Delegated calls respect the signed-in user's existing Defender hunting access. Application-only callers can create only shared organizational functions and must set isShared to true.
     * @param HuntingSavedFunction $body The request body
     * @param HuntingSavedFunctionsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(HuntingSavedFunction $body, ?HuntingSavedFunctionsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return HuntingSavedFunctionsRequestBuilder
    */
    public function withUrl(string $rawUrl): HuntingSavedFunctionsRequestBuilder {
        return new HuntingSavedFunctionsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

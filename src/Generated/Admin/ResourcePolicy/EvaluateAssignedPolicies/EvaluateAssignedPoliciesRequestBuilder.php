<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ResourcePolicy\EvaluateAssignedPolicies;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Graph\Beta\Generated\Models\PoliciesEvaluationResult;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to call the evaluateAssignedPolicies method.
*/
class EvaluateAssignedPoliciesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new EvaluateAssignedPoliciesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/admin/resourcePolicy/evaluateAssignedPolicies');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Evaluate the applicable assigned policies for a supplied API request using resourcePolicyRoot. This action doesn't perform the simulated API request. The reported effect and whether the request would be blocked are returned separately. Policy loading or evaluation errors can appear in the errorDetails property of entries in the details collection even when isResultDetailed is false.
     * @param EvaluateAssignedPoliciesPostRequestBody $body The request body
     * @param EvaluateAssignedPoliciesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PoliciesEvaluationResult|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/resourcepolicyroot-evaluateassignedpolicies?view=graph-rest-beta Find more info here
    */
    public function post(EvaluateAssignedPoliciesPostRequestBody $body, ?EvaluateAssignedPoliciesRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [PoliciesEvaluationResult::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Evaluate the applicable assigned policies for a supplied API request using resourcePolicyRoot. This action doesn't perform the simulated API request. The reported effect and whether the request would be blocked are returned separately. Policy loading or evaluation errors can appear in the errorDetails property of entries in the details collection even when isResultDetailed is false.
     * @param EvaluateAssignedPoliciesPostRequestBody $body The request body
     * @param EvaluateAssignedPoliciesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(EvaluateAssignedPoliciesPostRequestBody $body, ?EvaluateAssignedPoliciesRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return EvaluateAssignedPoliciesRequestBuilder
    */
    public function withUrl(string $rawUrl): EvaluateAssignedPoliciesRequestBuilder {
        return new EvaluateAssignedPoliciesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

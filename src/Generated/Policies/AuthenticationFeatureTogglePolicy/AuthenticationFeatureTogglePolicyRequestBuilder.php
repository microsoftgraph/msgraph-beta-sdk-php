<?php

namespace Microsoft\Graph\Beta\Generated\Policies\AuthenticationFeatureTogglePolicy;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\Models\AuthenticationFeatureTogglePolicy;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to manage the authenticationFeatureTogglePolicy property of the microsoft.graph.policyRoot entity.
*/
class AuthenticationFeatureTogglePolicyRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new AuthenticationFeatureTogglePolicyRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/policies/authenticationFeatureTogglePolicy{?%24expand,%24select}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Read the authenticationFeatureTogglePolicy for the authenticated tenant. This method returns one policy object, not a collection. The kerberosChannelBinding setting is returned by default. When no tenant override exists, its value is notConfigured.
     * @param AuthenticationFeatureTogglePolicyRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<AuthenticationFeatureTogglePolicy|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/authenticationfeaturetogglepolicy-get?view=graph-rest-beta Find more info here
    */
    public function get(?AuthenticationFeatureTogglePolicyRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [AuthenticationFeatureTogglePolicy::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Update the kerberosChannelBinding setting of the authenticationFeatureTogglePolicy for the authenticated tenant. This method updates the existing singleton policy; it doesn't create a policy or support upsert. Settings are scalar properties, not child resources.
     * @param AuthenticationFeatureTogglePolicy $body The request body
     * @param AuthenticationFeatureTogglePolicyRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<AuthenticationFeatureTogglePolicy|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/authenticationfeaturetogglepolicy-update?view=graph-rest-beta Find more info here
    */
    public function patch(AuthenticationFeatureTogglePolicy $body, ?AuthenticationFeatureTogglePolicyRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPatchRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [AuthenticationFeatureTogglePolicy::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Read the authenticationFeatureTogglePolicy for the authenticated tenant. This method returns one policy object, not a collection. The kerberosChannelBinding setting is returned by default. When no tenant override exists, its value is notConfigured.
     * @param AuthenticationFeatureTogglePolicyRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?AuthenticationFeatureTogglePolicyRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Update the kerberosChannelBinding setting of the authenticationFeatureTogglePolicy for the authenticated tenant. This method updates the existing singleton policy; it doesn't create a policy or support upsert. Settings are scalar properties, not child resources.
     * @param AuthenticationFeatureTogglePolicy $body The request body
     * @param AuthenticationFeatureTogglePolicyRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(AuthenticationFeatureTogglePolicy $body, ?AuthenticationFeatureTogglePolicyRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::PATCH;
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
     * @return AuthenticationFeatureTogglePolicyRequestBuilder
    */
    public function withUrl(string $rawUrl): AuthenticationFeatureTogglePolicyRequestBuilder {
        return new AuthenticationFeatureTogglePolicyRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

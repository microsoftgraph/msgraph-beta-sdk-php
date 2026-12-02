<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ResourcePolicy\Configuration\GetFederatedIdentityCredentialSubjectWithAppId;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to call the getFederatedIdentityCredentialSubject method.
*/
class GetFederatedIdentityCredentialSubjectWithAppIdRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new GetFederatedIdentityCredentialSubjectWithAppIdRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
     * @param string|null $appId Usage: appId='{appId}'
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter, ?string $appId = null) {
        parent::__construct($requestAdapter, [], '{+baseurl}/admin/resourcePolicy/configuration/getFederatedIdentityCredentialSubject(appId=\'{appId}\')');
        if (is_array($pathParametersOrRawUrl)) {
            $urlTplParams = $pathParametersOrRawUrl;
            $urlTplParams['appId'] = $appId;
            $this->pathParameters = $urlTplParams;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Compute the federated identity credential subject for a candidate application. This function is side-effect-free. It doesn't set the configured application ID, activate privileged reads, or persist or enumerate applications. Configure the application's federated identity credential with the returned subject, then update privilegedReadSetting.appId separately to activate it.
     * @param GetFederatedIdentityCredentialSubjectWithAppIdRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<GetFederatedIdentityCredentialSubjectWithAppIdGetResponse|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/resourcepolicyconfiguration-getfederatedidentitycredentialsubject?view=graph-rest-beta Find more info here
    */
    public function get(?GetFederatedIdentityCredentialSubjectWithAppIdRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [GetFederatedIdentityCredentialSubjectWithAppIdGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Compute the federated identity credential subject for a candidate application. This function is side-effect-free. It doesn't set the configured application ID, activate privileged reads, or persist or enumerate applications. Configure the application's federated identity credential with the returned subject, then update privilegedReadSetting.appId separately to activate it.
     * @param GetFederatedIdentityCredentialSubjectWithAppIdRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?GetFederatedIdentityCredentialSubjectWithAppIdRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return GetFederatedIdentityCredentialSubjectWithAppIdRequestBuilder
    */
    public function withUrl(string $rawUrl): GetFederatedIdentityCredentialSubjectWithAppIdRequestBuilder {
        return new GetFederatedIdentityCredentialSubjectWithAppIdRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

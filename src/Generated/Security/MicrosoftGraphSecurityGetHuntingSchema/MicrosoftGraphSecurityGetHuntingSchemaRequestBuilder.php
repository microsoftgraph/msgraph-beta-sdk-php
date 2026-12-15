<?php

namespace Microsoft\Graph\Beta\Generated\Security\MicrosoftGraphSecurityGetHuntingSchema;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Graph\Beta\Generated\Models\Security\HuntingSchemaResult;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to call the getHuntingSchema method.
*/
class MicrosoftGraphSecurityGetHuntingSchemaRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new MicrosoftGraphSecurityGetHuntingSchemaRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/security/microsoft.graph.security.getHuntingSchema()');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Retrieve the advanced hunting schema accessible to the caller, including tables and functions available for advanced hunting with Microsoft Defender XDR. This API supports delegated access on behalf of a signed-in user and application-only access without a signed-in user. For delegated access, the returned schema reflects the signed-in user's effective permissions. Each user within a tenant may have a different effective schema depending on their role and access level. For application-only access, the application must have the ThreatHunting.Read.All application permission granted for the tenant. The returned schema is evaluated in the tenant's application authorization context, rather than against a signed-in user's roles, and reflects the hunting tables and functions available to that context. Saved function metadata includes tenant-shared saved functions, not a user's private saved functions. This function returns both table and function metadata in a huntingSchemaResult. To retrieve only table metadata as a collection, use getHuntingSchemaTables. Common use cases include:
     * @param MicrosoftGraphSecurityGetHuntingSchemaRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<HuntingSchemaResult|null>
     * @throws Exception
    */
    public function get(?MicrosoftGraphSecurityGetHuntingSchemaRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [HuntingSchemaResult::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Retrieve the advanced hunting schema accessible to the caller, including tables and functions available for advanced hunting with Microsoft Defender XDR. This API supports delegated access on behalf of a signed-in user and application-only access without a signed-in user. For delegated access, the returned schema reflects the signed-in user's effective permissions. Each user within a tenant may have a different effective schema depending on their role and access level. For application-only access, the application must have the ThreatHunting.Read.All application permission granted for the tenant. The returned schema is evaluated in the tenant's application authorization context, rather than against a signed-in user's roles, and reflects the hunting tables and functions available to that context. Saved function metadata includes tenant-shared saved functions, not a user's private saved functions. This function returns both table and function metadata in a huntingSchemaResult. To retrieve only table metadata as a collection, use getHuntingSchemaTables. Common use cases include:
     * @param MicrosoftGraphSecurityGetHuntingSchemaRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?MicrosoftGraphSecurityGetHuntingSchemaRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return MicrosoftGraphSecurityGetHuntingSchemaRequestBuilder
    */
    public function withUrl(string $rawUrl): MicrosoftGraphSecurityGetHuntingSchemaRequestBuilder {
        return new MicrosoftGraphSecurityGetHuntingSchemaRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

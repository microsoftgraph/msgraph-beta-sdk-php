<?php

namespace Microsoft\Graph\Beta\Generated\TenantRelationships\DelegatedAdminCustomers\FilterByCurrentUser;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to call the filterByCurrentUser method.
*/
class FilterByCurrentUserRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new FilterByCurrentUserRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/tenantRelationships/delegatedAdminCustomers/filterByCurrentUser(){?%24count,%24expand,%24filter,%24orderby,%24search,%24select,%24skip,%24top}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Get the delegatedAdminCustomer objects that the signed-in organizational user can administer through Granular Delegated Admin Privileges (GDAP). Optionally select viewpoint to retrieve the user's distinct assigned role definition IDs for each customer. The function includes customers with qualifying active, unexpired GDAP relationships and active access assignments through the user's security-group membership. Each customer appears once, with its existing customer resource id, not a user-specific access ID. Results are eventually consistent discovery, not proof of authorization for a downstream customer operation. Changes to group membership, relationships, or assignments might not be reflected immediately. Results don't provide snapshot consistency or an immediate-revocation guarantee.
     * @param FilterByCurrentUserRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<FilterByCurrentUserGetResponse|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/delegatedadmincustomer-filterbycurrentuser?view=graph-rest-beta Find more info here
    */
    public function get(?FilterByCurrentUserRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [FilterByCurrentUserGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Get the delegatedAdminCustomer objects that the signed-in organizational user can administer through Granular Delegated Admin Privileges (GDAP). Optionally select viewpoint to retrieve the user's distinct assigned role definition IDs for each customer. The function includes customers with qualifying active, unexpired GDAP relationships and active access assignments through the user's security-group membership. Each customer appears once, with its existing customer resource id, not a user-specific access ID. Results are eventually consistent discovery, not proof of authorization for a downstream customer operation. Changes to group membership, relationships, or assignments might not be reflected immediately. Results don't provide snapshot consistency or an immediate-revocation guarantee.
     * @param FilterByCurrentUserRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?FilterByCurrentUserRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return FilterByCurrentUserRequestBuilder
    */
    public function withUrl(string $rawUrl): FilterByCurrentUserRequestBuilder {
        return new FilterByCurrentUserRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

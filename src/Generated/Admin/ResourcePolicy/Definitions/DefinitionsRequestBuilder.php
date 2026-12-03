<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ResourcePolicy\Definitions;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\Admin\ResourcePolicy\Definitions\Count\CountRequestBuilder;
use Microsoft\Graph\Beta\Generated\Admin\ResourcePolicy\Definitions\Item\ResourcePolicyDefinitionUniqueNameItemRequestBuilder;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Graph\Beta\Generated\Models\ResourcePolicyDefinition;
use Microsoft\Graph\Beta\Generated\Models\ResourcePolicyDefinitionCollectionResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to manage the definitions property of the microsoft.graph.resourcePolicyRoot entity.
*/
class DefinitionsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Provides operations to count the resources in the collection.
    */
    public function count(): CountRequestBuilder {
        return new CountRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Provides operations to manage the definitions property of the microsoft.graph.resourcePolicyRoot entity.
     * @param string $resourcePolicyDefinitionUniqueName The unique identifier of resourcePolicyDefinition
     * @return ResourcePolicyDefinitionUniqueNameItemRequestBuilder
    */
    public function byResourcePolicyDefinitionUniqueName(string $resourcePolicyDefinitionUniqueName): ResourcePolicyDefinitionUniqueNameItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['resourcePolicyDefinition%2DuniqueName'] = $resourcePolicyDefinitionUniqueName;
        return new ResourcePolicyDefinitionUniqueNameItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new DefinitionsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/admin/resourcePolicy/definitions{?%24count,%24expand,%24filter,%24orderby,%24search,%24select,%24skip,%24top}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Get the customer-authored resourcePolicyDefinition objects in the tenant.
     * @param DefinitionsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ResourcePolicyDefinitionCollectionResponse|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/resourcepolicyroot-list-definitions?view=graph-rest-beta Find more info here
    */
    public function get(?DefinitionsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ResourcePolicyDefinitionCollectionResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Create a new resourcePolicyDefinition object. Supply a customer-authored Rego policy as JSON or plain text. For JSON requests, supply uniqueName and the JSON-escaped Rego text in rule.policy. For plain-text create requests, supply the Rego policy as the entire body; the service derives uniqueName from the package name. The service extracts the definition's unique name and semantic version from the Rego package name, and its descriptive metadata, parameter schema, and applicability information from metadata. Microsoft-authored built-in definitions are read-only. Creating a definition doesn't activate it. To apply the policy, create a resourcePolicyAssignment that references a specific definition version and specifies parameter values, enabled status, and enforcement mode. For policy structure, metadata, parameters, and examples, see Author policies with Rego.
     * @param ResourcePolicyDefinition $body The request body
     * @param DefinitionsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ResourcePolicyDefinition|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/resourcepolicydefinition-create?view=graph-rest-beta Find more info here
    */
    public function post(ResourcePolicyDefinition $body, ?DefinitionsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ResourcePolicyDefinition::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Get the customer-authored resourcePolicyDefinition objects in the tenant.
     * @param DefinitionsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?DefinitionsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Create a new resourcePolicyDefinition object. Supply a customer-authored Rego policy as JSON or plain text. For JSON requests, supply uniqueName and the JSON-escaped Rego text in rule.policy. For plain-text create requests, supply the Rego policy as the entire body; the service derives uniqueName from the package name. The service extracts the definition's unique name and semantic version from the Rego package name, and its descriptive metadata, parameter schema, and applicability information from metadata. Microsoft-authored built-in definitions are read-only. Creating a definition doesn't activate it. To apply the policy, create a resourcePolicyAssignment that references a specific definition version and specifies parameter values, enabled status, and enforcement mode. For policy structure, metadata, parameters, and examples, see Author policies with Rego.
     * @param ResourcePolicyDefinition $body The request body
     * @param DefinitionsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(ResourcePolicyDefinition $body, ?DefinitionsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return DefinitionsRequestBuilder
    */
    public function withUrl(string $rawUrl): DefinitionsRequestBuilder {
        return new DefinitionsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

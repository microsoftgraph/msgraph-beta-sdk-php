<?php

namespace Microsoft\Graph\Beta\Generated\DeviceManagement\VirtualEndpoint\ManagedLicenses;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\DeviceManagement\VirtualEndpoint\ManagedLicenses\Count\CountRequestBuilder;
use Microsoft\Graph\Beta\Generated\DeviceManagement\VirtualEndpoint\ManagedLicenses\Item\CloudPcManagedLicenseItemRequestBuilder;
use Microsoft\Graph\Beta\Generated\DeviceManagement\VirtualEndpoint\ManagedLicenses\RetrieveManagedLicenseOperationWithOperationRequestId\RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilder;
use Microsoft\Graph\Beta\Generated\DeviceManagement\VirtualEndpoint\ManagedLicenses\SubmitManagedLicenseOperation\SubmitManagedLicenseOperationRequestBuilder;
use Microsoft\Graph\Beta\Generated\Models\CloudPcManagedLicense;
use Microsoft\Graph\Beta\Generated\Models\CloudPcManagedLicenseCollectionResponse;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to manage the managedLicenses property of the microsoft.graph.virtualEndpoint entity.
*/
class ManagedLicensesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Provides operations to count the resources in the collection.
    */
    public function count(): CountRequestBuilder {
        return new CountRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Provides operations to call the submitManagedLicenseOperation method.
    */
    public function submitManagedLicenseOperation(): SubmitManagedLicenseOperationRequestBuilder {
        return new SubmitManagedLicenseOperationRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Provides operations to manage the managedLicenses property of the microsoft.graph.virtualEndpoint entity.
     * @param string $cloudPcManagedLicenseId The unique identifier of cloudPcManagedLicense
     * @return CloudPcManagedLicenseItemRequestBuilder
    */
    public function byCloudPcManagedLicenseId(string $cloudPcManagedLicenseId): CloudPcManagedLicenseItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['cloudPcManagedLicense%2Did'] = $cloudPcManagedLicenseId;
        return new CloudPcManagedLicenseItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ManagedLicensesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/deviceManagement/virtualEndpoint/managedLicenses{?%24count,%24expand,%24filter,%24orderby,%24search,%24select,%24skip,%24top}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Get information about cloudPcManagedLicense objects that the Cloud PC service manages directly.
     * @param ManagedLicensesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CloudPcManagedLicenseCollectionResponse|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/virtualendpoint-list-managedlicenses?view=graph-rest-beta Find more info here
    */
    public function get(?ManagedLicensesRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [CloudPcManagedLicenseCollectionResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Create new navigation property to managedLicenses for deviceManagement
     * @param CloudPcManagedLicense $body The request body
     * @param ManagedLicensesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CloudPcManagedLicense|null>
     * @throws Exception
    */
    public function post(CloudPcManagedLicense $body, ?ManagedLicensesRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [CloudPcManagedLicense::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Provides operations to call the retrieveManagedLicenseOperation method.
     * @param string $operationRequestId Usage: operationRequestId='{operationRequestId}'
     * @return RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilder
    */
    public function retrieveManagedLicenseOperationWithOperationRequestId(string $operationRequestId): RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilder {
        return new RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilder($this->pathParameters, $this->requestAdapter, $operationRequestId);
    }

    /**
     * Get information about cloudPcManagedLicense objects that the Cloud PC service manages directly.
     * @param ManagedLicensesRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ManagedLicensesRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Create new navigation property to managedLicenses for deviceManagement
     * @param CloudPcManagedLicense $body The request body
     * @param ManagedLicensesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(CloudPcManagedLicense $body, ?ManagedLicensesRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ManagedLicensesRequestBuilder
    */
    public function withUrl(string $rawUrl): ManagedLicensesRequestBuilder {
        return new ManagedLicensesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

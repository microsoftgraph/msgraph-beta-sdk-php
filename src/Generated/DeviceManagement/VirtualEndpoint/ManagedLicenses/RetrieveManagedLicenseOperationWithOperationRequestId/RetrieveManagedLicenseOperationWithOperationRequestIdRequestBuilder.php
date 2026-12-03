<?php

namespace Microsoft\Graph\Beta\Generated\DeviceManagement\VirtualEndpoint\ManagedLicenses\RetrieveManagedLicenseOperationWithOperationRequestId;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\Models\CloudPcManagedLicenseOperation;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to call the retrieveManagedLicenseOperation method.
*/
class RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
     * @param string|null $operationRequestId Usage: operationRequestId='{operationRequestId}'
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter, ?string $operationRequestId = null) {
        parent::__construct($requestAdapter, [], '{+baseurl}/deviceManagement/virtualEndpoint/managedLicenses/retrieveManagedLicenseOperation(operationRequestId=\'{operationRequestId}\')');
        if (is_array($pathParametersOrRawUrl)) {
            $urlTplParams = $pathParametersOrRawUrl;
            $urlTplParams['operationRequestId'] = $operationRequestId;
            $this->pathParameters = $urlTplParams;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Retrieve the status and per-user results of a previously submitted operation on the cloudPcManagedLicense collection. Use the service-generated operationRequestId returned by the submitManagedLicenseOperation request. This function is bound to the managed-license collection and doesn't require an individual managed-license ID. It has no side effects. Submitted operations don't currently expire and aren't scheduled for deletion.
     * @param RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CloudPcManagedLicenseOperation|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/cloudpcmanagedlicense-retrievemanagedlicenseoperation?view=graph-rest-beta Find more info here
    */
    public function get(?RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [CloudPcManagedLicenseOperation::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Retrieve the status and per-user results of a previously submitted operation on the cloudPcManagedLicense collection. Use the service-generated operationRequestId returned by the submitManagedLicenseOperation request. This function is bound to the managed-license collection and doesn't require an individual managed-license ID. It has no side effects. Submitted operations don't currently expire and aren't scheduled for deletion.
     * @param RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilder
    */
    public function withUrl(string $rawUrl): RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilder {
        return new RetrieveManagedLicenseOperationWithOperationRequestIdRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

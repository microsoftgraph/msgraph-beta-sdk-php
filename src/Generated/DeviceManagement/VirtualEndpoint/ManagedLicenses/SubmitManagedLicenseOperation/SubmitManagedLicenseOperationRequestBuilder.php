<?php

namespace Microsoft\Graph\Beta\Generated\DeviceManagement\VirtualEndpoint\ManagedLicenses\SubmitManagedLicenseOperation;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Beta\Generated\Models\CloudPcManagedLicenseOperation;
use Microsoft\Graph\Beta\Generated\Models\ODataErrors\ODataError;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to call the submitManagedLicenseOperation method.
*/
class SubmitManagedLicenseOperationRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new SubmitManagedLicenseOperationRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/deviceManagement/virtualEndpoint/managedLicenses/submitManagedLicenseOperation');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Submit an asynchronous operation on the cloudPcManagedLicense collection to extend Windows 365 Reserve access for specified users. Currently, this action supports only the cloudPcManagedLicenseExtendAccess derived type that extends Windows 365 Reserve access for specified users. This action is bound to the managed-license collection and doesn't require an individual managed-license ID. The servicePlanId in the operation payload selects the target license SKU. The action isn't idempotent. Each accepted request starts a separate operation with a service-generated operationRequestId. Resubmitting the same payload starts another operation and, for each user whose operation succeeds, adds another 10 days of access.
     * @param SubmitManagedLicenseOperationPostRequestBody $body The request body
     * @param SubmitManagedLicenseOperationRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<CloudPcManagedLicenseOperation|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/cloudpcmanagedlicense-submitmanagedlicenseoperation?view=graph-rest-beta Find more info here
    */
    public function post(SubmitManagedLicenseOperationPostRequestBody $body, ?SubmitManagedLicenseOperationRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [CloudPcManagedLicenseOperation::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Submit an asynchronous operation on the cloudPcManagedLicense collection to extend Windows 365 Reserve access for specified users. Currently, this action supports only the cloudPcManagedLicenseExtendAccess derived type that extends Windows 365 Reserve access for specified users. This action is bound to the managed-license collection and doesn't require an individual managed-license ID. The servicePlanId in the operation payload selects the target license SKU. The action isn't idempotent. Each accepted request starts a separate operation with a service-generated operationRequestId. Resubmitting the same payload starts another operation and, for each user whose operation succeeds, adds another 10 days of access.
     * @param SubmitManagedLicenseOperationPostRequestBody $body The request body
     * @param SubmitManagedLicenseOperationRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(SubmitManagedLicenseOperationPostRequestBody $body, ?SubmitManagedLicenseOperationRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return SubmitManagedLicenseOperationRequestBuilder
    */
    public function withUrl(string $rawUrl): SubmitManagedLicenseOperationRequestBuilder {
        return new SubmitManagedLicenseOperationRequestBuilder($rawUrl, $this->requestAdapter);
    }

}

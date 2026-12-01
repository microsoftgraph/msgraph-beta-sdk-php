<?php

namespace Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ConfigurationTemplates\Item\Versions\Item\ReferencedExternalMonitors;

use Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ConfigurationTemplates\Item\Versions\Item\ReferencedExternalMonitors\Count\CountRequestBuilder;
use Microsoft\Graph\Beta\Generated\Admin\ConfigurationManagement\ConfigurationTemplates\Item\Versions\Item\ReferencedExternalMonitors\Item\ExternalTenantMonitorsTenantItemRequestBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;

/**
 * Builds and executes requests for operations under /admin/configurationManagement/configurationTemplates/{configurationTemplate-id}/versions/{configurationTemplateVersion-version}/referencedExternalMonitors
*/
class ReferencedExternalMonitorsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Provides operations to count the resources in the collection.
    */
    public function count(): CountRequestBuilder {
        return new CountRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Provides operations to manage the referencedExternalMonitors property of the microsoft.graph.configurationTemplateVersion entity.
     * @param string $externalTenantMonitorsTenantId The unique identifier of externalTenantMonitors
     * @return ExternalTenantMonitorsTenantItemRequestBuilder
    */
    public function byExternalTenantMonitorsTenantId(string $externalTenantMonitorsTenantId): ExternalTenantMonitorsTenantItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['externalTenantMonitors%2DtenantId'] = $externalTenantMonitorsTenantId;
        return new ExternalTenantMonitorsTenantItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ReferencedExternalMonitorsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/admin/configurationManagement/configurationTemplates/{configurationTemplate%2Did}/versions/{configurationTemplateVersion%2Dversion}/referencedExternalMonitors');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}

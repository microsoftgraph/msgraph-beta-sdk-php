<?php

namespace Microsoft\Graph\Beta\Generated\Policies\AuthenticationFeatureTogglePolicy;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Read the authenticationFeatureTogglePolicy for the authenticated tenant. This method returns one policy object, not a collection. The kerberosChannelBinding setting is returned by default. When no tenant override exists, its value is notConfigured.
*/
class AuthenticationFeatureTogglePolicyRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("%24expand")
     * @var array<string>|null $expand Expand related entities
    */
    public ?array $expand = null;
    
    /**
     * @QueryParameter("%24select")
     * @var array<string>|null $select Select properties to be returned
    */
    public ?array $select = null;
    
    /**
     * Instantiates a new AuthenticationFeatureTogglePolicyRequestBuilderGetQueryParameters and sets the default values.
     * @param array<string>|null $expand Expand related entities
     * @param array<string>|null $select Select properties to be returned
    */
    public function __construct(?array $expand = null, ?array $select = null) {
        $this->expand = $expand;
        $this->select = $select;
    }

}

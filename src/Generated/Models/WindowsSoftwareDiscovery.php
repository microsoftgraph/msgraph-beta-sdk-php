<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Represents the base entity for a contained discovery instance that matches a restricted-software definition to software installed on a Windows device. Use a derived type that corresponds to the software packaging technology.
*/
class WindowsSoftwareDiscovery extends Entity implements Parsable 
{
    /**
     * Instantiates a new WindowsSoftwareDiscovery and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WindowsSoftwareDiscovery
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WindowsSoftwareDiscovery {
        $mappingValueNode = $parseNode->getChildNode("@odata.type");
        if ($mappingValueNode !== null) {
            $mappingValue = $mappingValueNode->getStringValue();
            switch ($mappingValue) {
                case '#microsoft.graph.windowsMsiProductCodeDiscovery': return new WindowsMsiProductCodeDiscovery();
                case '#microsoft.graph.windowsPackageFullNameDiscovery': return new WindowsPackageFullNameDiscovery();
            }
        }
        return new WindowsSoftwareDiscovery();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
        ]);
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
    }

}

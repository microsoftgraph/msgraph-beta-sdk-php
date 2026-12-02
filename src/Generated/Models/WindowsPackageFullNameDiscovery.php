<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Represents a discovery identifier for an MSIX or AppX package. The device matches this discovery instance when an installed package has the configured package full name.
*/
class WindowsPackageFullNameDiscovery extends WindowsSoftwareDiscovery implements Parsable 
{
    /**
     * Instantiates a new WindowsPackageFullNameDiscovery and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.windowsPackageFullNameDiscovery');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WindowsPackageFullNameDiscovery
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WindowsPackageFullNameDiscovery {
        return new WindowsPackageFullNameDiscovery();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'packageFullName' => fn(ParseNode $n) => $o->setPackageFullName($n->getStringValue()),
        ]);
    }

    /**
     * Gets the packageFullName property value. Indicates the full name of an MSIX or AppX package. Used to match this discovery instance to an installed package. The value is the package full name reported by Windows inventory and includes the package identity name, version, architecture, resource identifier, and publisher identifier. For example: TestApp_1.0.0.0_x64__8wekyb3d8bbwe. Returned by default. $filter, $search, and $orderby aren't supported. Read/write. Not nullable.
     * @return string|null
    */
    public function getPackageFullName(): ?string {
        $val = $this->getBackingStore()->get('packageFullName');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'packageFullName'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeStringValue('packageFullName', $this->getPackageFullName());
    }

    /**
     * Sets the packageFullName property value. Indicates the full name of an MSIX or AppX package. Used to match this discovery instance to an installed package. The value is the package full name reported by Windows inventory and includes the package identity name, version, architecture, resource identifier, and publisher identifier. For example: TestApp_1.0.0.0_x64__8wekyb3d8bbwe. Returned by default. $filter, $search, and $orderby aren't supported. Read/write. Not nullable.
     * @param string|null $value Value to set for the packageFullName property.
    */
    public function setPackageFullName(?string $value): void {
        $this->getBackingStore()->set('packageFullName', $value);
    }

}

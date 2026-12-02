<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Represents a discovery identifier for software installed through Windows Installer. The device matches this discovery instance when the installed MSI product has the configured product code.
*/
class WindowsMsiProductCodeDiscovery extends WindowsSoftwareDiscovery implements Parsable 
{
    /**
     * Instantiates a new WindowsMsiProductCodeDiscovery and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.windowsMsiProductCodeDiscovery');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WindowsMsiProductCodeDiscovery
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WindowsMsiProductCodeDiscovery {
        return new WindowsMsiProductCodeDiscovery();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'productCode' => fn(ParseNode $n) => $o->setProductCode($n->getStringValue()),
        ]);
    }

    /**
     * Gets the productCode property value. Indicates the Windows Installer product code. Used to match this discovery instance to an installed MSI product. The value must use the 38-character braced GUID format. For example: {12345678-1234-1234-1234-1234567890AB}. Returned by default. $filter, $search, and $orderby aren't supported. Read/write. Not nullable.
     * @return string|null
    */
    public function getProductCode(): ?string {
        $val = $this->getBackingStore()->get('productCode');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'productCode'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeStringValue('productCode', $this->getProductCode());
    }

    /**
     * Sets the productCode property value. Indicates the Windows Installer product code. Used to match this discovery instance to an installed MSI product. The value must use the 38-character braced GUID format. For example: {12345678-1234-1234-1234-1234567890AB}. Returned by default. $filter, $search, and $orderby aren't supported. Read/write. Not nullable.
     * @param string|null $value Value to set for the productCode property.
    */
    public function setProductCode(?string $value): void {
        $this->getBackingStore()->set('productCode', $value);
    }

}

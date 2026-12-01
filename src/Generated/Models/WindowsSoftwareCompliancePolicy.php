<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Represents a Windows 10 and later compliance policy that identifies software that must not be installed. A device is noncompliant when installed software matches any MSI product code or package full name configured in the restrictedSoftwareItems collection.
*/
class WindowsSoftwareCompliancePolicy extends DeviceCompliancePolicy implements Parsable 
{
    /**
     * Instantiates a new WindowsSoftwareCompliancePolicy and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.windowsSoftwareCompliancePolicy');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WindowsSoftwareCompliancePolicy
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WindowsSoftwareCompliancePolicy {
        return new WindowsSoftwareCompliancePolicy();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'restrictedSoftwareItems' => fn(ParseNode $n) => $o->setRestrictedSoftwareItems($n->getCollectionOfObjectValues([WindowsRestrictedSoftware::class, 'createFromDiscriminatorValue'])),
        ]);
    }

    /**
     * Gets the restrictedSoftwareItems property value. Indicates the contained restricted-software definitions evaluated by this policy. Each definition is independently addressable within the policy. A device is noncompliant when any configured discovery identifier matches installed software on the device. Supports $expand. Read/write.
     * @return array<WindowsRestrictedSoftware>|null
    */
    public function getRestrictedSoftwareItems(): ?array {
        $val = $this->getBackingStore()->get('restrictedSoftwareItems');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, WindowsRestrictedSoftware::class);
            /** @var array<WindowsRestrictedSoftware>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'restrictedSoftwareItems'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeCollectionOfObjectValues('restrictedSoftwareItems', $this->getRestrictedSoftwareItems());
    }

    /**
     * Sets the restrictedSoftwareItems property value. Indicates the contained restricted-software definitions evaluated by this policy. Each definition is independently addressable within the policy. A device is noncompliant when any configured discovery identifier matches installed software on the device. Supports $expand. Read/write.
     * @param array<WindowsRestrictedSoftware>|null $value Value to set for the restrictedSoftwareItems property.
    */
    public function setRestrictedSoftwareItems(?array $value): void {
        $this->getBackingStore()->set('restrictedSoftwareItems', $value);
    }

}

<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Represents a contained software definition that must not be installed. The entity combines a server-generated identity, an administrator-provided label, and one or more identifiers used to match installed software.
*/
class WindowsRestrictedSoftware extends Entity implements Parsable 
{
    /**
     * Instantiates a new WindowsRestrictedSoftware and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WindowsRestrictedSoftware
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WindowsRestrictedSoftware {
        return new WindowsRestrictedSoftware();
    }

    /**
     * Gets the discoveryInstances property value. Indicates the contained discovery instances used to match this restricted-software definition against software installed on a device. The software is detected when any discovery instance matches. Supports $expand. Read/write.
     * @return array<WindowsSoftwareDiscovery>|null
    */
    public function getDiscoveryInstances(): ?array {
        $val = $this->getBackingStore()->get('discoveryInstances');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, WindowsSoftwareDiscovery::class);
            /** @var array<WindowsSoftwareDiscovery>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'discoveryInstances'");
    }

    /**
     * Gets the displayName property value. Indicates the administrator-provided label for the restricted software. Used to identify the software when managing the policy; this value does not participate in software matching. Maximum length is 1000 characters. For example: Contoso legacy desktop client. Returned by default. $filter, $search, and $orderby aren't supported. Read/write. Not nullable.
     * @return string|null
    */
    public function getDisplayName(): ?string {
        $val = $this->getBackingStore()->get('displayName');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'displayName'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'discoveryInstances' => fn(ParseNode $n) => $o->setDiscoveryInstances($n->getCollectionOfObjectValues([WindowsSoftwareDiscovery::class, 'createFromDiscriminatorValue'])),
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
        ]);
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeCollectionOfObjectValues('discoveryInstances', $this->getDiscoveryInstances());
        $writer->writeStringValue('displayName', $this->getDisplayName());
    }

    /**
     * Sets the discoveryInstances property value. Indicates the contained discovery instances used to match this restricted-software definition against software installed on a device. The software is detected when any discovery instance matches. Supports $expand. Read/write.
     * @param array<WindowsSoftwareDiscovery>|null $value Value to set for the discoveryInstances property.
    */
    public function setDiscoveryInstances(?array $value): void {
        $this->getBackingStore()->set('discoveryInstances', $value);
    }

    /**
     * Sets the displayName property value. Indicates the administrator-provided label for the restricted software. Used to identify the software when managing the policy; this value does not participate in software matching. Maximum length is 1000 characters. For example: Contoso legacy desktop client. Returned by default. $filter, $search, and $orderby aren't supported. Read/write. Not nullable.
     * @param string|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?string $value): void {
        $this->getBackingStore()->set('displayName', $value);
    }

}

<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Represents the eSIM status for a managed device, including all installed eSIM profiles.
*/
class DeviceESimStatus extends Entity implements Parsable 
{
    /**
     * Instantiates a new DeviceESimStatus and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeviceESimStatus
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeviceESimStatus {
        return new DeviceESimStatus();
    }

    /**
     * Gets the eSimProfiles property value. The eSIM profiles installed on the device. This property is read-only.
     * @return array<ESimProfile>|null
    */
    public function getESimProfiles(): ?array {
        $val = $this->getBackingStore()->get('eSimProfiles');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, ESimProfile::class);
            /** @var array<ESimProfile>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'eSimProfiles'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'eSimProfiles' => fn(ParseNode $n) => $o->setESimProfiles($n->getCollectionOfObjectValues([ESimProfile::class, 'createFromDiscriminatorValue'])),
            'lastSyncDateTime' => fn(ParseNode $n) => $o->setLastSyncDateTime($n->getDateTimeValue()),
        ]);
    }

    /**
     * Gets the lastSyncDateTime property value. The date and time that the eSIM status was last synced with Intune. This property is read-only.
     * @return DateTime|null
    */
    public function getLastSyncDateTime(): ?DateTime {
        $val = $this->getBackingStore()->get('lastSyncDateTime');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'lastSyncDateTime'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeCollectionOfObjectValues('eSimProfiles', $this->getESimProfiles());
    }

    /**
     * Sets the eSimProfiles property value. The eSIM profiles installed on the device. This property is read-only.
     * @param array<ESimProfile>|null $value Value to set for the eSimProfiles property.
    */
    public function setESimProfiles(?array $value): void {
        $this->getBackingStore()->set('eSimProfiles', $value);
    }

    /**
     * Sets the lastSyncDateTime property value. The date and time that the eSIM status was last synced with Intune. This property is read-only.
     * @param DateTime|null $value Value to set for the lastSyncDateTime property.
    */
    public function setLastSyncDateTime(?DateTime $value): void {
        $this->getBackingStore()->set('lastSyncDateTime', $value);
    }

}

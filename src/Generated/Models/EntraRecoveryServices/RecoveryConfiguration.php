<?php

namespace Microsoft\Graph\Beta\Generated\Models\EntraRecoveryServices;

use DateTime;
use Microsoft\Graph\Beta\Generated\Models\Entity;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Represents the tenant's Microsoft Entra Backup and Recovery configuration.
*/
class RecoveryConfiguration extends Entity implements Parsable 
{
    /**
     * Instantiates a new RecoveryConfiguration and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RecoveryConfiguration
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RecoveryConfiguration {
        return new RecoveryConfiguration();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'lastModifiedDateTime' => fn(ParseNode $n) => $o->setLastModifiedDateTime($n->getDateTimeValue()),
            'premiumPlan' => fn(ParseNode $n) => $o->setPremiumPlan($n->getObjectValue([PremiumPlanConfiguration::class, 'createFromDiscriminatorValue'])),
        ]);
    }

    /**
     * Gets the lastModifiedDateTime property value. The lastModifiedDateTime property
     * @return DateTime|null
    */
    public function getLastModifiedDateTime(): ?DateTime {
        $val = $this->getBackingStore()->get('lastModifiedDateTime');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'lastModifiedDateTime'");
    }

    /**
     * Gets the premiumPlan property value. Represents the tenant's Microsoft Entra Backup Premium plan configuration.
     * @return PremiumPlanConfiguration|null
    */
    public function getPremiumPlan(): ?PremiumPlanConfiguration {
        $val = $this->getBackingStore()->get('premiumPlan');
        if (is_null($val) || $val instanceof PremiumPlanConfiguration) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'premiumPlan'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeObjectValue('premiumPlan', $this->getPremiumPlan());
    }

    /**
     * Sets the lastModifiedDateTime property value. The lastModifiedDateTime property
     * @param DateTime|null $value Value to set for the lastModifiedDateTime property.
    */
    public function setLastModifiedDateTime(?DateTime $value): void {
        $this->getBackingStore()->set('lastModifiedDateTime', $value);
    }

    /**
     * Sets the premiumPlan property value. Represents the tenant's Microsoft Entra Backup Premium plan configuration.
     * @param PremiumPlanConfiguration|null $value Value to set for the premiumPlan property.
    */
    public function setPremiumPlan(?PremiumPlanConfiguration $value): void {
        $this->getBackingStore()->set('premiumPlan', $value);
    }

}

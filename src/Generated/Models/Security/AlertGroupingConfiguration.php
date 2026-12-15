<?php

namespace Microsoft\Graph\Beta\Generated\Models\Security;

use DateInterval;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class AlertGroupingConfiguration implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AlertGroupingConfiguration and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AlertGroupingConfiguration
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AlertGroupingConfiguration {
        return new AlertGroupingConfiguration();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        $val = $this->getBackingStore()->get('additionalData');
        if (is_null($val) || is_array($val)) {
            /** @var array<string, mixed>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'additionalData'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'groupByAlertFields' => fn(ParseNode $n) => $o->setGroupByAlertFields($n->getEnumValue(AlertGroupingFields::class)),
            'groupByCustomFields' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setGroupByCustomFields($val);
            },
            'groupByEntities' => fn(ParseNode $n) => $o->setGroupByEntities($n->getEnumValue(IncidentGroupingEntityTypes::class)),
            'isEnabled' => fn(ParseNode $n) => $o->setIsEnabled($n->getBooleanValue()),
            'lookbackDuration' => fn(ParseNode $n) => $o->setLookbackDuration($n->getDateIntervalValue()),
            'matchingMethod' => fn(ParseNode $n) => $o->setMatchingMethod($n->getEnumValue(AlertGroupingMatchingMethod::class)),
            '@odata.type' => fn(ParseNode $n) => $o->setOdataType($n->getStringValue()),
        ];
    }

    /**
     * Gets the groupByAlertFields property value. The groupByAlertFields property
     * @return AlertGroupingFields|null
    */
    public function getGroupByAlertFields(): ?AlertGroupingFields {
        $val = $this->getBackingStore()->get('groupByAlertFields');
        if (is_null($val) || $val instanceof AlertGroupingFields) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'groupByAlertFields'");
    }

    /**
     * Gets the groupByCustomFields property value. The names of custom fields used to group alerts when matchingMethod is selected.
     * @return array<string>|null
    */
    public function getGroupByCustomFields(): ?array {
        $val = $this->getBackingStore()->get('groupByCustomFields');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, 'string');
            /** @var array<string>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'groupByCustomFields'");
    }

    /**
     * Gets the groupByEntities property value. The groupByEntities property
     * @return IncidentGroupingEntityTypes|null
    */
    public function getGroupByEntities(): ?IncidentGroupingEntityTypes {
        $val = $this->getBackingStore()->get('groupByEntities');
        if (is_null($val) || $val instanceof IncidentGroupingEntityTypes) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'groupByEntities'");
    }

    /**
     * Gets the isEnabled property value. Indicates whether custom alert grouping is enabled. The default is false. This setting doesn't affect automatic incident correlation.
     * @return bool|null
    */
    public function getIsEnabled(): ?bool {
        $val = $this->getBackingStore()->get('isEnabled');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'isEnabled'");
    }

    /**
     * Gets the lookbackDuration property value. The period during which alerts are considered for custom grouping. The default is five hours (PT5H). When custom grouping is enabled, the duration must be from five minutes through seven days.
     * @return DateInterval|null
    */
    public function getLookbackDuration(): ?DateInterval {
        $val = $this->getBackingStore()->get('lookbackDuration');
        if (is_null($val) || $val instanceof DateInterval) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'lookbackDuration'");
    }

    /**
     * Gets the matchingMethod property value. The matchingMethod property
     * @return AlertGroupingMatchingMethod|null
    */
    public function getMatchingMethod(): ?AlertGroupingMatchingMethod {
        $val = $this->getBackingStore()->get('matchingMethod');
        if (is_null($val) || $val instanceof AlertGroupingMatchingMethod) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'matchingMethod'");
    }

    /**
     * Gets the @odata.type property value. The OdataType property
     * @return string|null
    */
    public function getOdataType(): ?string {
        $val = $this->getBackingStore()->get('odataType');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'odataType'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('groupByAlertFields', $this->getGroupByAlertFields());
        $writer->writeCollectionOfPrimitiveValues('groupByCustomFields', $this->getGroupByCustomFields());
        $writer->writeEnumValue('groupByEntities', $this->getGroupByEntities());
        $writer->writeBooleanValue('isEnabled', $this->getIsEnabled());
        $writer->writeDateIntervalValue('lookbackDuration', $this->getLookbackDuration());
        $writer->writeEnumValue('matchingMethod', $this->getMatchingMethod());
        $writer->writeStringValue('@odata.type', $this->getOdataType());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->getBackingStore()->set('additionalData', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the groupByAlertFields property value. The groupByAlertFields property
     * @param AlertGroupingFields|null $value Value to set for the groupByAlertFields property.
    */
    public function setGroupByAlertFields(?AlertGroupingFields $value): void {
        $this->getBackingStore()->set('groupByAlertFields', $value);
    }

    /**
     * Sets the groupByCustomFields property value. The names of custom fields used to group alerts when matchingMethod is selected.
     * @param array<string>|null $value Value to set for the groupByCustomFields property.
    */
    public function setGroupByCustomFields(?array $value): void {
        $this->getBackingStore()->set('groupByCustomFields', $value);
    }

    /**
     * Sets the groupByEntities property value. The groupByEntities property
     * @param IncidentGroupingEntityTypes|null $value Value to set for the groupByEntities property.
    */
    public function setGroupByEntities(?IncidentGroupingEntityTypes $value): void {
        $this->getBackingStore()->set('groupByEntities', $value);
    }

    /**
     * Sets the isEnabled property value. Indicates whether custom alert grouping is enabled. The default is false. This setting doesn't affect automatic incident correlation.
     * @param bool|null $value Value to set for the isEnabled property.
    */
    public function setIsEnabled(?bool $value): void {
        $this->getBackingStore()->set('isEnabled', $value);
    }

    /**
     * Sets the lookbackDuration property value. The period during which alerts are considered for custom grouping. The default is five hours (PT5H). When custom grouping is enabled, the duration must be from five minutes through seven days.
     * @param DateInterval|null $value Value to set for the lookbackDuration property.
    */
    public function setLookbackDuration(?DateInterval $value): void {
        $this->getBackingStore()->set('lookbackDuration', $value);
    }

    /**
     * Sets the matchingMethod property value. The matchingMethod property
     * @param AlertGroupingMatchingMethod|null $value Value to set for the matchingMethod property.
    */
    public function setMatchingMethod(?AlertGroupingMatchingMethod $value): void {
        $this->getBackingStore()->set('matchingMethod', $value);
    }

    /**
     * Sets the @odata.type property value. The OdataType property
     * @param string|null $value Value to set for the @odata.type property.
    */
    public function setOdataType(?string $value): void {
        $this->getBackingStore()->set('odataType', $value);
    }

}

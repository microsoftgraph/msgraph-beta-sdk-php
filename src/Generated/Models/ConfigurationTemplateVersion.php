<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ConfigurationTemplateVersion implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new ConfigurationTemplateVersion and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConfigurationTemplateVersion
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConfigurationTemplateVersion {
        return new ConfigurationTemplateVersion();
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
     * Gets the baseline property value. The baseline property
     * @return ConfigurationBaseline|null
    */
    public function getBaseline(): ?ConfigurationBaseline {
        $val = $this->getBackingStore()->get('baseline');
        if (is_null($val) || $val instanceof ConfigurationBaseline) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'baseline'");
    }

    /**
     * Gets the createdBy property value. The createdBy property
     * @return IdentitySet|null
    */
    public function getCreatedBy(): ?IdentitySet {
        $val = $this->getBackingStore()->get('createdBy');
        if (is_null($val) || $val instanceof IdentitySet) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'createdBy'");
    }

    /**
     * Gets the createdDateTime property value. The date and time in ISO 8601 format and UTC. Identifies when the version was created. Read-only. Supports $filter and $orderby.
     * @return DateTime|null
    */
    public function getCreatedDateTime(): ?DateTime {
        $val = $this->getBackingStore()->get('createdDateTime');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'createdDateTime'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'baseline' => fn(ParseNode $n) => $o->setBaseline($n->getObjectValue([ConfigurationBaseline::class, 'createFromDiscriminatorValue'])),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getObjectValue([IdentitySet::class, 'createFromDiscriminatorValue'])),
            'createdDateTime' => fn(ParseNode $n) => $o->setCreatedDateTime($n->getDateTimeValue()),
            '@odata.type' => fn(ParseNode $n) => $o->setOdataType($n->getStringValue()),
            'referencedExternalMonitors' => fn(ParseNode $n) => $o->setReferencedExternalMonitors($n->getCollectionOfObjectValues([ExternalTenantMonitors::class, 'createFromDiscriminatorValue'])),
            'referencedInternalMonitors' => fn(ParseNode $n) => $o->setReferencedInternalMonitors($n->getCollectionOfObjectValues([ConfigurationMonitor::class, 'createFromDiscriminatorValue'])),
            'templateId' => fn(ParseNode $n) => $o->setTemplateId($n->getStringValue()),
            'version' => fn(ParseNode $n) => $o->setVersion($n->getStringValue()),
        ];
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
     * Gets the referencedExternalMonitors property value. Read-only references to monitors in other tenants, grouped by tenant. Supports $expand. To include monitor identifiers, use $expand=referencedExternalMonitors($expand=monitors($select=id)). Only the monitor id is available in this nested expansion.
     * @return array<ExternalTenantMonitors>|null
    */
    public function getReferencedExternalMonitors(): ?array {
        $val = $this->getBackingStore()->get('referencedExternalMonitors');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, ExternalTenantMonitors::class);
            /** @var array<ExternalTenantMonitors>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'referencedExternalMonitors'");
    }

    /**
     * Gets the referencedInternalMonitors property value. The monitors in the template's tenant that reference this version. Read-only; end users can't add or remove references directly. Supports $expand.
     * @return array<ConfigurationMonitor>|null
    */
    public function getReferencedInternalMonitors(): ?array {
        $val = $this->getBackingStore()->get('referencedInternalMonitors');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, ConfigurationMonitor::class);
            /** @var array<ConfigurationMonitor>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'referencedInternalMonitors'");
    }

    /**
     * Gets the templateId property value. The identifier of the parent configuration template. Read-only.
     * @return string|null
    */
    public function getTemplateId(): ?string {
        $val = $this->getBackingStore()->get('templateId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'templateId'");
    }

    /**
     * Gets the version property value. The version identifier and key of this resource. The service assigns sequential string values, such as '1' and '2'. Read-only. Supports $filter and $orderby.
     * @return string|null
    */
    public function getVersion(): ?string {
        $val = $this->getBackingStore()->get('version');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'version'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('baseline', $this->getBaseline());
        $writer->writeObjectValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('@odata.type', $this->getOdataType());
        $writer->writeCollectionOfObjectValues('referencedExternalMonitors', $this->getReferencedExternalMonitors());
        $writer->writeCollectionOfObjectValues('referencedInternalMonitors', $this->getReferencedInternalMonitors());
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
     * Sets the baseline property value. The baseline property
     * @param ConfigurationBaseline|null $value Value to set for the baseline property.
    */
    public function setBaseline(?ConfigurationBaseline $value): void {
        $this->getBackingStore()->set('baseline', $value);
    }

    /**
     * Sets the createdBy property value. The createdBy property
     * @param IdentitySet|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?IdentitySet $value): void {
        $this->getBackingStore()->set('createdBy', $value);
    }

    /**
     * Sets the createdDateTime property value. The date and time in ISO 8601 format and UTC. Identifies when the version was created. Read-only. Supports $filter and $orderby.
     * @param DateTime|null $value Value to set for the createdDateTime property.
    */
    public function setCreatedDateTime(?DateTime $value): void {
        $this->getBackingStore()->set('createdDateTime', $value);
    }

    /**
     * Sets the @odata.type property value. The OdataType property
     * @param string|null $value Value to set for the @odata.type property.
    */
    public function setOdataType(?string $value): void {
        $this->getBackingStore()->set('odataType', $value);
    }

    /**
     * Sets the referencedExternalMonitors property value. Read-only references to monitors in other tenants, grouped by tenant. Supports $expand. To include monitor identifiers, use $expand=referencedExternalMonitors($expand=monitors($select=id)). Only the monitor id is available in this nested expansion.
     * @param array<ExternalTenantMonitors>|null $value Value to set for the referencedExternalMonitors property.
    */
    public function setReferencedExternalMonitors(?array $value): void {
        $this->getBackingStore()->set('referencedExternalMonitors', $value);
    }

    /**
     * Sets the referencedInternalMonitors property value. The monitors in the template's tenant that reference this version. Read-only; end users can't add or remove references directly. Supports $expand.
     * @param array<ConfigurationMonitor>|null $value Value to set for the referencedInternalMonitors property.
    */
    public function setReferencedInternalMonitors(?array $value): void {
        $this->getBackingStore()->set('referencedInternalMonitors', $value);
    }

    /**
     * Sets the templateId property value. The identifier of the parent configuration template. Read-only.
     * @param string|null $value Value to set for the templateId property.
    */
    public function setTemplateId(?string $value): void {
        $this->getBackingStore()->set('templateId', $value);
    }

    /**
     * Sets the version property value. The version identifier and key of this resource. The service assigns sequential string values, such as '1' and '2'. Read-only. Supports $filter and $orderby.
     * @param string|null $value Value to set for the version property.
    */
    public function setVersion(?string $value): void {
        $this->getBackingStore()->set('version', $value);
    }

}

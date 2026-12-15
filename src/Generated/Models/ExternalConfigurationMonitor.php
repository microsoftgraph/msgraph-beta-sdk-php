<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ExternalConfigurationMonitor extends ConfigurationMonitor implements Parsable 
{
    /**
     * Instantiates a new ExternalConfigurationMonitor and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExternalConfigurationMonitor
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExternalConfigurationMonitor {
        return new ExternalConfigurationMonitor();
    }

    /**
     * Gets the configurationTemplateId property value. The configurationTemplateId property
     * @return string|null
    */
    public function getConfigurationTemplateId(): ?string {
        $val = $this->getBackingStore()->get('configurationTemplateId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'configurationTemplateId'");
    }

    /**
     * Gets the configurationTemplateVersion property value. The configurationTemplateVersion property
     * @return string|null
    */
    public function getConfigurationTemplateVersion(): ?string {
        $val = $this->getBackingStore()->get('configurationTemplateVersion');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'configurationTemplateVersion'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'configurationTemplateId' => fn(ParseNode $n) => $o->setConfigurationTemplateId($n->getStringValue()),
            'configurationTemplateVersion' => fn(ParseNode $n) => $o->setConfigurationTemplateVersion($n->getStringValue()),
            'monitorId' => fn(ParseNode $n) => $o->setMonitorId($n->getStringValue()),
            'statusDetail' => fn(ParseNode $n) => $o->setStatusDetail($n->getStringValue()),
            'tenantDisplayName' => fn(ParseNode $n) => $o->setTenantDisplayName($n->getStringValue()),
        ]);
    }

    /**
     * Gets the monitorId property value. The monitorId property
     * @return string|null
    */
    public function getMonitorId(): ?string {
        $val = $this->getBackingStore()->get('monitorId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'monitorId'");
    }

    /**
     * Gets the statusDetail property value. The statusDetail property
     * @return string|null
    */
    public function getStatusDetail(): ?string {
        $val = $this->getBackingStore()->get('statusDetail');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'statusDetail'");
    }

    /**
     * Gets the tenantDisplayName property value. The tenantDisplayName property
     * @return string|null
    */
    public function getTenantDisplayName(): ?string {
        $val = $this->getBackingStore()->get('tenantDisplayName');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'tenantDisplayName'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeStringValue('configurationTemplateId', $this->getConfigurationTemplateId());
        $writer->writeStringValue('configurationTemplateVersion', $this->getConfigurationTemplateVersion());
    }

    /**
     * Sets the configurationTemplateId property value. The configurationTemplateId property
     * @param string|null $value Value to set for the configurationTemplateId property.
    */
    public function setConfigurationTemplateId(?string $value): void {
        $this->getBackingStore()->set('configurationTemplateId', $value);
    }

    /**
     * Sets the configurationTemplateVersion property value. The configurationTemplateVersion property
     * @param string|null $value Value to set for the configurationTemplateVersion property.
    */
    public function setConfigurationTemplateVersion(?string $value): void {
        $this->getBackingStore()->set('configurationTemplateVersion', $value);
    }

    /**
     * Sets the monitorId property value. The monitorId property
     * @param string|null $value Value to set for the monitorId property.
    */
    public function setMonitorId(?string $value): void {
        $this->getBackingStore()->set('monitorId', $value);
    }

    /**
     * Sets the statusDetail property value. The statusDetail property
     * @param string|null $value Value to set for the statusDetail property.
    */
    public function setStatusDetail(?string $value): void {
        $this->getBackingStore()->set('statusDetail', $value);
    }

    /**
     * Sets the tenantDisplayName property value. The tenantDisplayName property
     * @param string|null $value Value to set for the tenantDisplayName property.
    */
    public function setTenantDisplayName(?string $value): void {
        $this->getBackingStore()->set('tenantDisplayName', $value);
    }

}

<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ExternalTenants extends Entity implements Parsable 
{
    /**
     * Instantiates a new ExternalTenants and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ExternalTenants
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ExternalTenants {
        return new ExternalTenants();
    }

    /**
     * Gets the configurationDrifts property value. The configurationDrifts property
     * @return array<ExternalConfigurationDrift>|null
    */
    public function getConfigurationDrifts(): ?array {
        $val = $this->getBackingStore()->get('configurationDrifts');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, ExternalConfigurationDrift::class);
            /** @var array<ExternalConfigurationDrift>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'configurationDrifts'");
    }

    /**
     * Gets the configurationMonitoringResults property value. The configurationMonitoringResults property
     * @return array<ExternalConfigurationMonitoringResult>|null
    */
    public function getConfigurationMonitoringResults(): ?array {
        $val = $this->getBackingStore()->get('configurationMonitoringResults');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, ExternalConfigurationMonitoringResult::class);
            /** @var array<ExternalConfigurationMonitoringResult>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'configurationMonitoringResults'");
    }

    /**
     * Gets the configurationMonitors property value. The configurationMonitors property
     * @return array<ExternalConfigurationMonitor>|null
    */
    public function getConfigurationMonitors(): ?array {
        $val = $this->getBackingStore()->get('configurationMonitors');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, ExternalConfigurationMonitor::class);
            /** @var array<ExternalConfigurationMonitor>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'configurationMonitors'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'configurationDrifts' => fn(ParseNode $n) => $o->setConfigurationDrifts($n->getCollectionOfObjectValues([ExternalConfigurationDrift::class, 'createFromDiscriminatorValue'])),
            'configurationMonitoringResults' => fn(ParseNode $n) => $o->setConfigurationMonitoringResults($n->getCollectionOfObjectValues([ExternalConfigurationMonitoringResult::class, 'createFromDiscriminatorValue'])),
            'configurationMonitors' => fn(ParseNode $n) => $o->setConfigurationMonitors($n->getCollectionOfObjectValues([ExternalConfigurationMonitor::class, 'createFromDiscriminatorValue'])),
        ]);
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeCollectionOfObjectValues('configurationDrifts', $this->getConfigurationDrifts());
        $writer->writeCollectionOfObjectValues('configurationMonitoringResults', $this->getConfigurationMonitoringResults());
        $writer->writeCollectionOfObjectValues('configurationMonitors', $this->getConfigurationMonitors());
    }

    /**
     * Sets the configurationDrifts property value. The configurationDrifts property
     * @param array<ExternalConfigurationDrift>|null $value Value to set for the configurationDrifts property.
    */
    public function setConfigurationDrifts(?array $value): void {
        $this->getBackingStore()->set('configurationDrifts', $value);
    }

    /**
     * Sets the configurationMonitoringResults property value. The configurationMonitoringResults property
     * @param array<ExternalConfigurationMonitoringResult>|null $value Value to set for the configurationMonitoringResults property.
    */
    public function setConfigurationMonitoringResults(?array $value): void {
        $this->getBackingStore()->set('configurationMonitoringResults', $value);
    }

    /**
     * Sets the configurationMonitors property value. The configurationMonitors property
     * @param array<ExternalConfigurationMonitor>|null $value Value to set for the configurationMonitors property.
    */
    public function setConfigurationMonitors(?array $value): void {
        $this->getBackingStore()->set('configurationMonitors', $value);
    }

}

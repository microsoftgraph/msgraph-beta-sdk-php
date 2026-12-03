<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CloudPcManagedLicenseExtendAccess extends CloudPcManagedLicenseOperation implements Parsable 
{
    /**
     * Instantiates a new CloudPcManagedLicenseExtendAccess and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.cloudPcManagedLicenseExtendAccess');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CloudPcManagedLicenseExtendAccess
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CloudPcManagedLicenseExtendAccess {
        return new CloudPcManagedLicenseExtendAccess();
    }

    /**
     * Gets the entraUserIds property value. The Microsoft Entra user object identifiers of the users whose access is extended, not their user principal names. A maximum of 1,000 user identifiers can be submitted in one operation. Duplicate values aren't allowed. An invalid identifier or an identifier for a user outside the tenant of the caller produces a failed per-user result rather than failing the entire accepted operation. Required in the submitted operation. Not nullable.
     * @return array<string>|null
    */
    public function getEntraUserIds(): ?array {
        $val = $this->getBackingStore()->get('entraUserIds');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, 'string');
            /** @var array<string>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'entraUserIds'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'entraUserIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setEntraUserIds($val);
            },
            'operationStatus' => fn(ParseNode $n) => $o->setOperationStatus($n->getEnumValue(CloudPcManagedLicenseOperationStatus::class)),
            'results' => fn(ParseNode $n) => $o->setResults($n->getCollectionOfObjectValues([CloudPcManagedLicenseOperationResult::class, 'createFromDiscriminatorValue'])),
        ]);
    }

    /**
     * Gets the operationStatus property value. The operationStatus property
     * @return CloudPcManagedLicenseOperationStatus|null
    */
    public function getOperationStatus(): ?CloudPcManagedLicenseOperationStatus {
        $val = $this->getBackingStore()->get('operationStatus');
        if (is_null($val) || $val instanceof CloudPcManagedLicenseOperationStatus) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'operationStatus'");
    }

    /**
     * Gets the results property value. The per-user outcomes, with one entry for each identifier supplied in entraUserIds. The collection is empty when operationStatus is inProgress and is populated when the operation reaches a terminal status. Results are returned inline and aren't independently addressable. Read-only. Not nullable.
     * @return array<CloudPcManagedLicenseOperationResult>|null
    */
    public function getResults(): ?array {
        $val = $this->getBackingStore()->get('results');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, CloudPcManagedLicenseOperationResult::class);
            /** @var array<CloudPcManagedLicenseOperationResult>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'results'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeCollectionOfPrimitiveValues('entraUserIds', $this->getEntraUserIds());
        $writer->writeEnumValue('operationStatus', $this->getOperationStatus());
    }

    /**
     * Sets the entraUserIds property value. The Microsoft Entra user object identifiers of the users whose access is extended, not their user principal names. A maximum of 1,000 user identifiers can be submitted in one operation. Duplicate values aren't allowed. An invalid identifier or an identifier for a user outside the tenant of the caller produces a failed per-user result rather than failing the entire accepted operation. Required in the submitted operation. Not nullable.
     * @param array<string>|null $value Value to set for the entraUserIds property.
    */
    public function setEntraUserIds(?array $value): void {
        $this->getBackingStore()->set('entraUserIds', $value);
    }

    /**
     * Sets the operationStatus property value. The operationStatus property
     * @param CloudPcManagedLicenseOperationStatus|null $value Value to set for the operationStatus property.
    */
    public function setOperationStatus(?CloudPcManagedLicenseOperationStatus $value): void {
        $this->getBackingStore()->set('operationStatus', $value);
    }

    /**
     * Sets the results property value. The per-user outcomes, with one entry for each identifier supplied in entraUserIds. The collection is empty when operationStatus is inProgress and is populated when the operation reaches a terminal status. Results are returned inline and aren't independently addressable. Read-only. Not nullable.
     * @param array<CloudPcManagedLicenseOperationResult>|null $value Value to set for the results property.
    */
    public function setResults(?array $value): void {
        $this->getBackingStore()->set('results', $value);
    }

}

<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

class CloudPcManagedLicenseOperationResult implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new CloudPcManagedLicenseOperationResult and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CloudPcManagedLicenseOperationResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CloudPcManagedLicenseOperationResult {
        return new CloudPcManagedLicenseOperationResult();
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
     * Gets the entraUserId property value. The Microsoft Entra user object identifier to which the result applies that matches one of the values supplied in entraUserIds when the operation was submitted. This value isn't a user principal name or an entity key. Results are returned inline as part of the operation and can't be retrieved individually. Read-only. Not nullable.
     * @return string|null
    */
    public function getEntraUserId(): ?string {
        $val = $this->getBackingStore()->get('entraUserId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'entraUserId'");
    }

    /**
     * Gets the failureCode property value. The reason the operation failed for this user. Returned only when operationResultStatus is failed. The possible values are: internalServiceError, noActiveProvisioningPolicyAssignment, userLicenseAssignmentNotEnabled, maximumAccessDurationExceeded, sufficientAccessTimeRemaining, noEligibleLicenseAvailable, unknownFutureValue. Read-only. Nullable.
     * @return CloudPcManagedLicenseOperationFailureCode|null
    */
    public function getFailureCode(): ?CloudPcManagedLicenseOperationFailureCode {
        $val = $this->getBackingStore()->get('failureCode');
        if (is_null($val) || $val instanceof CloudPcManagedLicenseOperationFailureCode) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'failureCode'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'entraUserId' => fn(ParseNode $n) => $o->setEntraUserId($n->getStringValue()),
            'failureCode' => fn(ParseNode $n) => $o->setFailureCode($n->getEnumValue(CloudPcManagedLicenseOperationFailureCode::class)),
            '@odata.type' => fn(ParseNode $n) => $o->setOdataType($n->getStringValue()),
            'operationResultStatus' => fn(ParseNode $n) => $o->setOperationResultStatus($n->getEnumValue(CloudPcManagedLicenseOperationStatus::class)),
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
     * Gets the operationResultStatus property value. The operationResultStatus property
     * @return CloudPcManagedLicenseOperationStatus|null
    */
    public function getOperationResultStatus(): ?CloudPcManagedLicenseOperationStatus {
        $val = $this->getBackingStore()->get('operationResultStatus');
        if (is_null($val) || $val instanceof CloudPcManagedLicenseOperationStatus) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'operationResultStatus'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('@odata.type', $this->getOdataType());
        $writer->writeEnumValue('operationResultStatus', $this->getOperationResultStatus());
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
     * Sets the entraUserId property value. The Microsoft Entra user object identifier to which the result applies that matches one of the values supplied in entraUserIds when the operation was submitted. This value isn't a user principal name or an entity key. Results are returned inline as part of the operation and can't be retrieved individually. Read-only. Not nullable.
     * @param string|null $value Value to set for the entraUserId property.
    */
    public function setEntraUserId(?string $value): void {
        $this->getBackingStore()->set('entraUserId', $value);
    }

    /**
     * Sets the failureCode property value. The reason the operation failed for this user. Returned only when operationResultStatus is failed. The possible values are: internalServiceError, noActiveProvisioningPolicyAssignment, userLicenseAssignmentNotEnabled, maximumAccessDurationExceeded, sufficientAccessTimeRemaining, noEligibleLicenseAvailable, unknownFutureValue. Read-only. Nullable.
     * @param CloudPcManagedLicenseOperationFailureCode|null $value Value to set for the failureCode property.
    */
    public function setFailureCode(?CloudPcManagedLicenseOperationFailureCode $value): void {
        $this->getBackingStore()->set('failureCode', $value);
    }

    /**
     * Sets the @odata.type property value. The OdataType property
     * @param string|null $value Value to set for the @odata.type property.
    */
    public function setOdataType(?string $value): void {
        $this->getBackingStore()->set('odataType', $value);
    }

    /**
     * Sets the operationResultStatus property value. The operationResultStatus property
     * @param CloudPcManagedLicenseOperationStatus|null $value Value to set for the operationResultStatus property.
    */
    public function setOperationResultStatus(?CloudPcManagedLicenseOperationStatus $value): void {
        $this->getBackingStore()->set('operationResultStatus', $value);
    }

}

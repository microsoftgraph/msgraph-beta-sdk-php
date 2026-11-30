<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

class PolicyEvaluationErrorDetail implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new PolicyEvaluationErrorDetail and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PolicyEvaluationErrorDetail
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PolicyEvaluationErrorDetail {
        return new PolicyEvaluationErrorDetail();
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
     * Gets the applicabilityEvaluationError property value. The error from evaluating policy applicability, or null when no applicability error occurred.
     * @return string|null
    */
    public function getApplicabilityEvaluationError(): ?string {
        $val = $this->getBackingStore()->get('applicabilityEvaluationError');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'applicabilityEvaluationError'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the effectEvaluationError property value. The error from evaluating the policy effect, or null when no effect evaluation error occurred.
     * @return string|null
    */
    public function getEffectEvaluationError(): ?string {
        $val = $this->getBackingStore()->get('effectEvaluationError');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'effectEvaluationError'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'applicabilityEvaluationError' => fn(ParseNode $n) => $o->setApplicabilityEvaluationError($n->getStringValue()),
            'effectEvaluationError' => fn(ParseNode $n) => $o->setEffectEvaluationError($n->getStringValue()),
            '@odata.type' => fn(ParseNode $n) => $o->setOdataType($n->getStringValue()),
            'policyLoadingError' => fn(ParseNode $n) => $o->setPolicyLoadingError($n->getStringValue()),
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
     * Gets the policyLoadingError property value. The error from loading the policy, or null when no loading error occurred.
     * @return string|null
    */
    public function getPolicyLoadingError(): ?string {
        $val = $this->getBackingStore()->get('policyLoadingError');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'policyLoadingError'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('applicabilityEvaluationError', $this->getApplicabilityEvaluationError());
        $writer->writeStringValue('effectEvaluationError', $this->getEffectEvaluationError());
        $writer->writeStringValue('@odata.type', $this->getOdataType());
        $writer->writeStringValue('policyLoadingError', $this->getPolicyLoadingError());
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
     * Sets the applicabilityEvaluationError property value. The error from evaluating policy applicability, or null when no applicability error occurred.
     * @param string|null $value Value to set for the applicabilityEvaluationError property.
    */
    public function setApplicabilityEvaluationError(?string $value): void {
        $this->getBackingStore()->set('applicabilityEvaluationError', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the effectEvaluationError property value. The error from evaluating the policy effect, or null when no effect evaluation error occurred.
     * @param string|null $value Value to set for the effectEvaluationError property.
    */
    public function setEffectEvaluationError(?string $value): void {
        $this->getBackingStore()->set('effectEvaluationError', $value);
    }

    /**
     * Sets the @odata.type property value. The OdataType property
     * @param string|null $value Value to set for the @odata.type property.
    */
    public function setOdataType(?string $value): void {
        $this->getBackingStore()->set('odataType', $value);
    }

    /**
     * Sets the policyLoadingError property value. The error from loading the policy, or null when no loading error occurred.
     * @param string|null $value Value to set for the policyLoadingError property.
    */
    public function setPolicyLoadingError(?string $value): void {
        $this->getBackingStore()->set('policyLoadingError', $value);
    }

}

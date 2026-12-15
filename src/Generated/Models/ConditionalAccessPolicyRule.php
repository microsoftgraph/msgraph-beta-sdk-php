<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConditionalAccessPolicyRule extends Entity implements Parsable 
{
    /**
     * Instantiates a new ConditionalAccessPolicyRule and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConditionalAccessPolicyRule
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConditionalAccessPolicyRule {
        return new ConditionalAccessPolicyRule();
    }

    /**
     * Gets the conditions property value. The conditions specific to the rule. During evaluation, these conditions are combined with the parent plan's sharedConditions property to determine the rule's effective targeting.
     * @return ConditionalAccessConditionSet|null
    */
    public function getConditions(): ?ConditionalAccessConditionSet {
        $val = $this->getBackingStore()->get('conditions');
        if (is_null($val) || $val instanceof ConditionalAccessConditionSet) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'conditions'");
    }

    /**
     * Gets the controls property value. The controls property
     * @return ConditionalAccessPolicyRuleControls|null
    */
    public function getControls(): ?ConditionalAccessPolicyRuleControls {
        $val = $this->getBackingStore()->get('controls');
        if (is_null($val) || $val instanceof ConditionalAccessPolicyRuleControls) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'controls'");
    }

    /**
     * Gets the description property value. A free-text description of the rule's purpose.
     * @return string|null
    */
    public function getDescription(): ?string {
        $val = $this->getBackingStore()->get('description');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'description'");
    }

    /**
     * Gets the displayName property value. The administrator-defined display name for the rule.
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
            'conditions' => fn(ParseNode $n) => $o->setConditions($n->getObjectValue([ConditionalAccessConditionSet::class, 'createFromDiscriminatorValue'])),
            'controls' => fn(ParseNode $n) => $o->setControls($n->getObjectValue([ConditionalAccessPolicyRuleControls::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(ConditionalAccessPolicyState::class)),
        ]);
    }

    /**
     * Gets the state property value. The state property
     * @return ConditionalAccessPolicyState|null
    */
    public function getState(): ?ConditionalAccessPolicyState {
        $val = $this->getBackingStore()->get('state');
        if (is_null($val) || $val instanceof ConditionalAccessPolicyState) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'state'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeObjectValue('conditions', $this->getConditions());
        $writer->writeObjectValue('controls', $this->getControls());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('displayName', $this->getDisplayName());
        $writer->writeEnumValue('state', $this->getState());
    }

    /**
     * Sets the conditions property value. The conditions specific to the rule. During evaluation, these conditions are combined with the parent plan's sharedConditions property to determine the rule's effective targeting.
     * @param ConditionalAccessConditionSet|null $value Value to set for the conditions property.
    */
    public function setConditions(?ConditionalAccessConditionSet $value): void {
        $this->getBackingStore()->set('conditions', $value);
    }

    /**
     * Sets the controls property value. The controls property
     * @param ConditionalAccessPolicyRuleControls|null $value Value to set for the controls property.
    */
    public function setControls(?ConditionalAccessPolicyRuleControls $value): void {
        $this->getBackingStore()->set('controls', $value);
    }

    /**
     * Sets the description property value. A free-text description of the rule's purpose.
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->getBackingStore()->set('description', $value);
    }

    /**
     * Sets the displayName property value. The administrator-defined display name for the rule.
     * @param string|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?string $value): void {
        $this->getBackingStore()->set('displayName', $value);
    }

    /**
     * Sets the state property value. The state property
     * @param ConditionalAccessPolicyState|null $value Value to set for the state property.
    */
    public function setState(?ConditionalAccessPolicyState $value): void {
        $this->getBackingStore()->set('state', $value);
    }

}

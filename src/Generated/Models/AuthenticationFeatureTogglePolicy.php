<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * One server-owned tenant policy with named feature settings, accessed through the unkeyed authenticationFeatureTogglePolicy singleton.
*/
class AuthenticationFeatureTogglePolicy extends Entity implements Parsable 
{
    /**
     * Instantiates a new AuthenticationFeatureTogglePolicy and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AuthenticationFeatureTogglePolicy
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AuthenticationFeatureTogglePolicy {
        return new AuthenticationFeatureTogglePolicy();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'kerberosChannelBinding' => fn(ParseNode $n) => $o->setKerberosChannelBinding($n->getEnumValue(FeatureToggleState::class)),
        ]);
    }

    /**
     * Gets the kerberosChannelBinding property value. The kerberosChannelBinding property
     * @return FeatureToggleState|null
    */
    public function getKerberosChannelBinding(): ?FeatureToggleState {
        $val = $this->getBackingStore()->get('kerberosChannelBinding');
        if (is_null($val) || $val instanceof FeatureToggleState) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'kerberosChannelBinding'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeEnumValue('kerberosChannelBinding', $this->getKerberosChannelBinding());
    }

    /**
     * Sets the kerberosChannelBinding property value. The kerberosChannelBinding property
     * @param FeatureToggleState|null $value Value to set for the kerberosChannelBinding property.
    */
    public function setKerberosChannelBinding(?FeatureToggleState $value): void {
        $this->getBackingStore()->set('kerberosChannelBinding', $value);
    }

}

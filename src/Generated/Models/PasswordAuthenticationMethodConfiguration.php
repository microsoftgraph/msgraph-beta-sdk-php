<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PasswordAuthenticationMethodConfiguration extends AuthenticationMethodConfiguration implements Parsable 
{
    /**
     * Instantiates a new PasswordAuthenticationMethodConfiguration and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.passwordAuthenticationMethodConfiguration');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PasswordAuthenticationMethodConfiguration
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PasswordAuthenticationMethodConfiguration {
        return new PasswordAuthenticationMethodConfiguration();
    }

    /**
     * Gets the allowPasswordChangeAfterSecureSignIn property value. Whether users who are registered only for passwordless authentication methods can change their password through the My Sign-ins portal. The default value is false. Not nullable. Applies tenant-wide, without group-level or password-profile-level targeting. Supported in workforce tenants only.
     * @return bool|null
    */
    public function getAllowPasswordChangeAfterSecureSignIn(): ?bool {
        $val = $this->getBackingStore()->get('allowPasswordChangeAfterSecureSignIn');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'allowPasswordChangeAfterSecureSignIn'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'allowPasswordChangeAfterSecureSignIn' => fn(ParseNode $n) => $o->setAllowPasswordChangeAfterSecureSignIn($n->getBooleanValue()),
        ]);
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeBooleanValue('allowPasswordChangeAfterSecureSignIn', $this->getAllowPasswordChangeAfterSecureSignIn());
    }

    /**
     * Sets the allowPasswordChangeAfterSecureSignIn property value. Whether users who are registered only for passwordless authentication methods can change their password through the My Sign-ins portal. The default value is false. Not nullable. Applies tenant-wide, without group-level or password-profile-level targeting. Supported in workforce tenants only.
     * @param bool|null $value Value to set for the allowPasswordChangeAfterSecureSignIn property.
    */
    public function setAllowPasswordChangeAfterSecureSignIn(?bool $value): void {
        $this->getBackingStore()->set('allowPasswordChangeAfterSecureSignIn', $value);
    }

}

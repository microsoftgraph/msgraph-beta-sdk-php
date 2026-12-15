<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelJoinRequest extends Entity implements Parsable 
{
    /**
     * Instantiates a new ChannelJoinRequest and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelJoinRequest
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelJoinRequest {
        return new ChannelJoinRequest();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'requester' => fn(ParseNode $n) => $o->setRequester($n->getObjectValue([IdentitySet::class, 'createFromDiscriminatorValue'])),
        ]);
    }

    /**
     * Gets the requester property value. The requester property
     * @return IdentitySet|null
    */
    public function getRequester(): ?IdentitySet {
        $val = $this->getBackingStore()->get('requester');
        if (is_null($val) || $val instanceof IdentitySet) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'requester'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeObjectValue('requester', $this->getRequester());
    }

    /**
     * Sets the requester property value. The requester property
     * @param IdentitySet|null $value Value to set for the requester property.
    */
    public function setRequester(?IdentitySet $value): void {
        $this->getBackingStore()->set('requester', $value);
    }

}

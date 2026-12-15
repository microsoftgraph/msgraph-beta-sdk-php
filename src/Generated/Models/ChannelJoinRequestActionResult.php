<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelJoinRequestActionResult extends ActionResultPart implements Parsable 
{
    /**
     * Instantiates a new ChannelJoinRequestActionResult and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.channelJoinRequestActionResult');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelJoinRequestActionResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelJoinRequestActionResult {
        return new ChannelJoinRequestActionResult();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'joinRequestId' => fn(ParseNode $n) => $o->setJoinRequestId($n->getStringValue()),
        ]);
    }

    /**
     * Gets the joinRequestId property value. The joinRequestId property
     * @return string|null
    */
    public function getJoinRequestId(): ?string {
        $val = $this->getBackingStore()->get('joinRequestId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'joinRequestId'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeStringValue('joinRequestId', $this->getJoinRequestId());
    }

    /**
     * Sets the joinRequestId property value. The joinRequestId property
     * @param string|null $value Value to set for the joinRequestId property.
    */
    public function setJoinRequestId(?string $value): void {
        $this->getBackingStore()->set('joinRequestId', $value);
    }

}

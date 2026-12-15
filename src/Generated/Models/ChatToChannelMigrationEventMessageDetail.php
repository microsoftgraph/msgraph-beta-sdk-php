<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChatToChannelMigrationEventMessageDetail extends EventMessageDetail implements Parsable 
{
    /**
     * Instantiates a new ChatToChannelMigrationEventMessageDetail and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.chatToChannelMigrationEventMessageDetail');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChatToChannelMigrationEventMessageDetail
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChatToChannelMigrationEventMessageDetail {
        return new ChatToChannelMigrationEventMessageDetail();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'initiator' => fn(ParseNode $n) => $o->setInitiator($n->getObjectValue([IdentitySet::class, 'createFromDiscriminatorValue'])),
            'migratedAtDateTime' => fn(ParseNode $n) => $o->setMigratedAtDateTime($n->getDateTimeValue()),
            'sourceChatId' => fn(ParseNode $n) => $o->setSourceChatId($n->getStringValue()),
            'targetChannel' => fn(ParseNode $n) => $o->setTargetChannel($n->getObjectValue([ChannelIdentity::class, 'createFromDiscriminatorValue'])),
        ]);
    }

    /**
     * Gets the initiator property value. Identity of the user who initiated the migration. Read-only.
     * @return IdentitySet|null
    */
    public function getInitiator(): ?IdentitySet {
        $val = $this->getBackingStore()->get('initiator');
        if (is_null($val) || $val instanceof IdentitySet) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'initiator'");
    }

    /**
     * Gets the migratedAtDateTime property value. Date and time when the chat was migrated, in UTC. The timestamp uses ISO 8601 format. Read-only.
     * @return DateTime|null
    */
    public function getMigratedAtDateTime(): ?DateTime {
        $val = $this->getBackingStore()->get('migratedAtDateTime');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'migratedAtDateTime'");
    }

    /**
     * Gets the sourceChatId property value. ID of the chat that was migrated. Read-only.
     * @return string|null
    */
    public function getSourceChatId(): ?string {
        $val = $this->getBackingStore()->get('sourceChatId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'sourceChatId'");
    }

    /**
     * Gets the targetChannel property value. Identity of the channel that the chat was migrated to, and the team that contains it. Read-only.
     * @return ChannelIdentity|null
    */
    public function getTargetChannel(): ?ChannelIdentity {
        $val = $this->getBackingStore()->get('targetChannel');
        if (is_null($val) || $val instanceof ChannelIdentity) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'targetChannel'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeObjectValue('initiator', $this->getInitiator());
        $writer->writeDateTimeValue('migratedAtDateTime', $this->getMigratedAtDateTime());
        $writer->writeStringValue('sourceChatId', $this->getSourceChatId());
        $writer->writeObjectValue('targetChannel', $this->getTargetChannel());
    }

    /**
     * Sets the initiator property value. Identity of the user who initiated the migration. Read-only.
     * @param IdentitySet|null $value Value to set for the initiator property.
    */
    public function setInitiator(?IdentitySet $value): void {
        $this->getBackingStore()->set('initiator', $value);
    }

    /**
     * Sets the migratedAtDateTime property value. Date and time when the chat was migrated, in UTC. The timestamp uses ISO 8601 format. Read-only.
     * @param DateTime|null $value Value to set for the migratedAtDateTime property.
    */
    public function setMigratedAtDateTime(?DateTime $value): void {
        $this->getBackingStore()->set('migratedAtDateTime', $value);
    }

    /**
     * Sets the sourceChatId property value. ID of the chat that was migrated. Read-only.
     * @param string|null $value Value to set for the sourceChatId property.
    */
    public function setSourceChatId(?string $value): void {
        $this->getBackingStore()->set('sourceChatId', $value);
    }

    /**
     * Sets the targetChannel property value. Identity of the channel that the chat was migrated to, and the team that contains it. Read-only.
     * @param ChannelIdentity|null $value Value to set for the targetChannel property.
    */
    public function setTargetChannel(?ChannelIdentity $value): void {
        $this->getBackingStore()->set('targetChannel', $value);
    }

}

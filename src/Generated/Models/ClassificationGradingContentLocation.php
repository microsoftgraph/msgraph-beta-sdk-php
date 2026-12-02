<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ClassificationGradingContentLocation extends SensitiveContentLocation implements Parsable 
{
    /**
     * Instantiates a new ClassificationGradingContentLocation and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ClassificationGradingContentLocation
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ClassificationGradingContentLocation {
        return new ClassificationGradingContentLocation();
    }

    /**
     * Gets the contextText property value. The complete match and surrounding text, clipped to document boundaries. The default context is up to 100 characters on each side. Read-only, nullable, and omitted when unavailable.
     * @return string|null
    */
    public function getContextText(): ?string {
        $val = $this->getBackingStore()->get('contextText');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'contextText'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'contextText' => fn(ParseNode $n) => $o->setContextText($n->getStringValue()),
        ]);
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeStringValue('contextText', $this->getContextText());
    }

    /**
     * Sets the contextText property value. The complete match and surrounding text, clipped to document boundaries. The default context is up to 100 characters on each side. Read-only, nullable, and omitted when unavailable.
     * @param string|null $value Value to set for the contextText property.
    */
    public function setContextText(?string $value): void {
        $this->getBackingStore()->set('contextText', $value);
    }

}

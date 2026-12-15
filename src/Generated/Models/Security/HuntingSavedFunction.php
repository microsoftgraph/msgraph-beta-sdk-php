<?php

namespace Microsoft\Graph\Beta\Generated\Models\Security;

use DateTime;
use Microsoft\Graph\Beta\Generated\Models\Entity;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class HuntingSavedFunction extends Entity implements Parsable 
{
    /**
     * Instantiates a new HuntingSavedFunction and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return HuntingSavedFunction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): HuntingSavedFunction {
        return new HuntingSavedFunction();
    }

    /**
     * Gets the body property value. KQL definition of the function. Omitted from collection responses; use Get to retrieve it.
     * @return string|null
    */
    public function getBody(): ?string {
        $val = $this->getBackingStore()->get('body');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'body'");
    }

    /**
     * Gets the createdBy property value. Identity of the function's creator. Read-only.
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        $val = $this->getBackingStore()->get('createdBy');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'createdBy'");
    }

    /**
     * Gets the description property value. Description of the function.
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'functionType' => fn(ParseNode $n) => $o->setFunctionType($n->getEnumValue(HuntingFunctionType::class)),
            'inputParameters' => fn(ParseNode $n) => $o->setInputParameters($n->getCollectionOfObjectValues([HuntingSchemaFunctionParameter::class, 'createFromDiscriminatorValue'])),
            'isReadOnly' => fn(ParseNode $n) => $o->setIsReadOnly($n->getBooleanValue()),
            'isShared' => fn(ParseNode $n) => $o->setIsShared($n->getBooleanValue()),
            'lastModifiedBy' => fn(ParseNode $n) => $o->setLastModifiedBy($n->getStringValue()),
            'lastModifiedDateTime' => fn(ParseNode $n) => $o->setLastModifiedDateTime($n->getDateTimeValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'outputColumns' => fn(ParseNode $n) => $o->setOutputColumns($n->getCollectionOfObjectValues([HuntingSchemaTableColumn::class, 'createFromDiscriminatorValue'])),
            'path' => fn(ParseNode $n) => $o->setPath($n->getStringValue()),
            'resourceId' => fn(ParseNode $n) => $o->setResourceId($n->getStringValue()),
        ]);
    }

    /**
     * Gets the functionType property value. The functionType property
     * @return HuntingFunctionType|null
    */
    public function getFunctionType(): ?HuntingFunctionType {
        $val = $this->getBackingStore()->get('functionType');
        if (is_null($val) || $val instanceof HuntingFunctionType) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'functionType'");
    }

    /**
     * Gets the inputParameters property value. Input parameter definitions owned by the function. Updated as a collection with the parent function; parameters aren't independently addressable resources.
     * @return array<HuntingSchemaFunctionParameter>|null
    */
    public function getInputParameters(): ?array {
        $val = $this->getBackingStore()->get('inputParameters');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, HuntingSchemaFunctionParameter::class);
            /** @var array<HuntingSchemaFunctionParameter>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'inputParameters'");
    }

    /**
     * Gets the isReadOnly property value. Indicates whether the function is read-only for the caller. Read-only.
     * @return bool|null
    */
    public function getIsReadOnly(): ?bool {
        $val = $this->getBackingStore()->get('isReadOnly');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'isReadOnly'");
    }

    /**
     * Gets the isShared property value. Indicates whether the function is shared with the organization. Set on creation and can't be changed. Application-only callers must set this property to true when creating a function.
     * @return bool|null
    */
    public function getIsShared(): ?bool {
        $val = $this->getBackingStore()->get('isShared');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'isShared'");
    }

    /**
     * Gets the lastModifiedBy property value. Identity of the last caller to modify the function. Read-only.
     * @return string|null
    */
    public function getLastModifiedBy(): ?string {
        $val = $this->getBackingStore()->get('lastModifiedBy');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'lastModifiedBy'");
    }

    /**
     * Gets the lastModifiedDateTime property value. Date and time the function was last modified, in ISO 8601 format and UTC. Informational only; not a concurrency token. Read-only.
     * @return DateTime|null
    */
    public function getLastModifiedDateTime(): ?DateTime {
        $val = $this->getBackingStore()->get('lastModifiedDateTime');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'lastModifiedDateTime'");
    }

    /**
     * Gets the name property value. Name of the function.
     * @return string|null
    */
    public function getName(): ?string {
        $val = $this->getBackingStore()->get('name');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'name'");
    }

    /**
     * Gets the outputColumns property value. Output column definitions computed from the KQL body. Columns aren't independently addressable resources. Read-only.
     * @return array<HuntingSchemaTableColumn>|null
    */
    public function getOutputColumns(): ?array {
        $val = $this->getBackingStore()->get('outputColumns');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, HuntingSchemaTableColumn::class);
            /** @var array<HuntingSchemaTableColumn>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'outputColumns'");
    }

    /**
     * Gets the path property value. Folder path used to organize the function.
     * @return string|null
    */
    public function getPath(): ?string {
        $val = $this->getBackingStore()->get('path');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'path'");
    }

    /**
     * Gets the resourceId property value. Service-generated resource identifier. This value is distinct from the caller-provided id. Read-only.
     * @return string|null
    */
    public function getResourceId(): ?string {
        $val = $this->getBackingStore()->get('resourceId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'resourceId'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeEnumValue('functionType', $this->getFunctionType());
        $writer->writeCollectionOfObjectValues('inputParameters', $this->getInputParameters());
        $writer->writeBooleanValue('isShared', $this->getIsShared());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('path', $this->getPath());
    }

    /**
     * Sets the body property value. KQL definition of the function. Omitted from collection responses; use Get to retrieve it.
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->getBackingStore()->set('body', $value);
    }

    /**
     * Sets the createdBy property value. Identity of the function's creator. Read-only.
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->getBackingStore()->set('createdBy', $value);
    }

    /**
     * Sets the description property value. Description of the function.
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->getBackingStore()->set('description', $value);
    }

    /**
     * Sets the functionType property value. The functionType property
     * @param HuntingFunctionType|null $value Value to set for the functionType property.
    */
    public function setFunctionType(?HuntingFunctionType $value): void {
        $this->getBackingStore()->set('functionType', $value);
    }

    /**
     * Sets the inputParameters property value. Input parameter definitions owned by the function. Updated as a collection with the parent function; parameters aren't independently addressable resources.
     * @param array<HuntingSchemaFunctionParameter>|null $value Value to set for the inputParameters property.
    */
    public function setInputParameters(?array $value): void {
        $this->getBackingStore()->set('inputParameters', $value);
    }

    /**
     * Sets the isReadOnly property value. Indicates whether the function is read-only for the caller. Read-only.
     * @param bool|null $value Value to set for the isReadOnly property.
    */
    public function setIsReadOnly(?bool $value): void {
        $this->getBackingStore()->set('isReadOnly', $value);
    }

    /**
     * Sets the isShared property value. Indicates whether the function is shared with the organization. Set on creation and can't be changed. Application-only callers must set this property to true when creating a function.
     * @param bool|null $value Value to set for the isShared property.
    */
    public function setIsShared(?bool $value): void {
        $this->getBackingStore()->set('isShared', $value);
    }

    /**
     * Sets the lastModifiedBy property value. Identity of the last caller to modify the function. Read-only.
     * @param string|null $value Value to set for the lastModifiedBy property.
    */
    public function setLastModifiedBy(?string $value): void {
        $this->getBackingStore()->set('lastModifiedBy', $value);
    }

    /**
     * Sets the lastModifiedDateTime property value. Date and time the function was last modified, in ISO 8601 format and UTC. Informational only; not a concurrency token. Read-only.
     * @param DateTime|null $value Value to set for the lastModifiedDateTime property.
    */
    public function setLastModifiedDateTime(?DateTime $value): void {
        $this->getBackingStore()->set('lastModifiedDateTime', $value);
    }

    /**
     * Sets the name property value. Name of the function.
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->getBackingStore()->set('name', $value);
    }

    /**
     * Sets the outputColumns property value. Output column definitions computed from the KQL body. Columns aren't independently addressable resources. Read-only.
     * @param array<HuntingSchemaTableColumn>|null $value Value to set for the outputColumns property.
    */
    public function setOutputColumns(?array $value): void {
        $this->getBackingStore()->set('outputColumns', $value);
    }

    /**
     * Sets the path property value. Folder path used to organize the function.
     * @param string|null $value Value to set for the path property.
    */
    public function setPath(?string $value): void {
        $this->getBackingStore()->set('path', $value);
    }

    /**
     * Sets the resourceId property value. Service-generated resource identifier. This value is distinct from the caller-provided id. Read-only.
     * @param string|null $value Value to set for the resourceId property.
    */
    public function setResourceId(?string $value): void {
        $this->getBackingStore()->set('resourceId', $value);
    }

}

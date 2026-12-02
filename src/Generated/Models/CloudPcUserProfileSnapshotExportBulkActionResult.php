<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CloudPcUserProfileSnapshotExportBulkActionResult extends CloudPcUserProfileBulkActionResult implements Parsable 
{
    /**
     * Instantiates a new CloudPcUserProfileSnapshotExportBulkActionResult and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.cloudPcUserProfileSnapshotExportBulkActionResult');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CloudPcUserProfileSnapshotExportBulkActionResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CloudPcUserProfileSnapshotExportBulkActionResult {
        return new CloudPcUserProfileSnapshotExportBulkActionResult();
    }

    /**
     * Gets the failedSnapshotIds property value. Indicates the snapshot IDs that were rejected by the backend service due to input validation and didn't launch. The collection is always present but is empty when no snapshot IDs failed. Read-Only.
     * @return array<string>|null
    */
    public function getFailedSnapshotIds(): ?array {
        $val = $this->getBackingStore()->get('failedSnapshotIds');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, 'string');
            /** @var array<string>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'failedSnapshotIds'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'failedSnapshotIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setFailedSnapshotIds($val);
            },
        ]);
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeCollectionOfPrimitiveValues('failedSnapshotIds', $this->getFailedSnapshotIds());
    }

    /**
     * Sets the failedSnapshotIds property value. Indicates the snapshot IDs that were rejected by the backend service due to input validation and didn't launch. The collection is always present but is empty when no snapshot IDs failed. Read-Only.
     * @param array<string>|null $value Value to set for the failedSnapshotIds property.
    */
    public function setFailedSnapshotIds(?array $value): void {
        $this->getBackingStore()->set('failedSnapshotIds', $value);
    }

}

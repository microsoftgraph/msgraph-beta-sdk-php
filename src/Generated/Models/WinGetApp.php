<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * A MobileApp that is based on a referenced application in a WinGet repository.
*/
class WinGetApp extends MobileApp implements Parsable 
{
    /**
     * Instantiates a new WinGetApp and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.winGetApp');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WinGetApp
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WinGetApp {
        return new WinGetApp();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'installExperience' => fn(ParseNode $n) => $o->setInstallExperience($n->getObjectValue([WinGetAppInstallExperience::class, 'createFromDiscriminatorValue'])),
            'manifestHash' => fn(ParseNode $n) => $o->setManifestHash($n->getStringValue()),
            'packageIdentifier' => fn(ParseNode $n) => $o->setPackageIdentifier($n->getStringValue()),
            'repositoryDetail' => fn(ParseNode $n) => $o->setRepositoryDetail($n->getStringValue()),
            'repositoryType' => fn(ParseNode $n) => $o->setRepositoryType($n->getEnumValue(WinGetRepositoryType::class)),
        ]);
    }

    /**
     * Gets the installExperience property value. The install experience settings associated with this application, which are used to ensure the desired install experiences on the target device are taken into account. This includes the account type (System or User) that actions should be run as on target devices. Required at creation time.
     * @return WinGetAppInstallExperience|null
    */
    public function getInstallExperience(): ?WinGetAppInstallExperience {
        $val = $this->getBackingStore()->get('installExperience');
        if (is_null($val) || $val instanceof WinGetAppInstallExperience) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'installExperience'");
    }

    /**
     * Gets the manifestHash property value. Hash of package metadata properties used to validate that the application matches the metadata in the source repository.
     * @return string|null
    */
    public function getManifestHash(): ?string {
        $val = $this->getBackingStore()->get('manifestHash');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'manifestHash'");
    }

    /**
     * Gets the packageIdentifier property value. The PackageIdentifier from the WinGet source repository REST API. This also maps to the Id when using the WinGet client command line application. Required at creation time, cannot be modified on existing objects.
     * @return string|null
    */
    public function getPackageIdentifier(): ?string {
        $val = $this->getBackingStore()->get('packageIdentifier');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'packageIdentifier'");
    }

    /**
     * Gets the repositoryDetail property value. Additional repository-specific information interpreted according to repositoryType. For microsoftStore, this is a two-character market code, such as US. For windowsPackageManagerCommunity, this property is not used and is null.
     * @return string|null
    */
    public function getRepositoryDetail(): ?string {
        $val = $this->getBackingStore()->get('repositoryDetail');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'repositoryDetail'");
    }

    /**
     * Gets the repositoryType property value. The source repository type for a WinGet app.
     * @return WinGetRepositoryType|null
    */
    public function getRepositoryType(): ?WinGetRepositoryType {
        $val = $this->getBackingStore()->get('repositoryType');
        if (is_null($val) || $val instanceof WinGetRepositoryType) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'repositoryType'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeObjectValue('installExperience', $this->getInstallExperience());
        $writer->writeStringValue('manifestHash', $this->getManifestHash());
        $writer->writeStringValue('packageIdentifier', $this->getPackageIdentifier());
        $writer->writeStringValue('repositoryDetail', $this->getRepositoryDetail());
        $writer->writeEnumValue('repositoryType', $this->getRepositoryType());
    }

    /**
     * Sets the installExperience property value. The install experience settings associated with this application, which are used to ensure the desired install experiences on the target device are taken into account. This includes the account type (System or User) that actions should be run as on target devices. Required at creation time.
     * @param WinGetAppInstallExperience|null $value Value to set for the installExperience property.
    */
    public function setInstallExperience(?WinGetAppInstallExperience $value): void {
        $this->getBackingStore()->set('installExperience', $value);
    }

    /**
     * Sets the manifestHash property value. Hash of package metadata properties used to validate that the application matches the metadata in the source repository.
     * @param string|null $value Value to set for the manifestHash property.
    */
    public function setManifestHash(?string $value): void {
        $this->getBackingStore()->set('manifestHash', $value);
    }

    /**
     * Sets the packageIdentifier property value. The PackageIdentifier from the WinGet source repository REST API. This also maps to the Id when using the WinGet client command line application. Required at creation time, cannot be modified on existing objects.
     * @param string|null $value Value to set for the packageIdentifier property.
    */
    public function setPackageIdentifier(?string $value): void {
        $this->getBackingStore()->set('packageIdentifier', $value);
    }

    /**
     * Sets the repositoryDetail property value. Additional repository-specific information interpreted according to repositoryType. For microsoftStore, this is a two-character market code, such as US. For windowsPackageManagerCommunity, this property is not used and is null.
     * @param string|null $value Value to set for the repositoryDetail property.
    */
    public function setRepositoryDetail(?string $value): void {
        $this->getBackingStore()->set('repositoryDetail', $value);
    }

    /**
     * Sets the repositoryType property value. The source repository type for a WinGet app.
     * @param WinGetRepositoryType|null $value Value to set for the repositoryType property.
    */
    public function setRepositoryType(?WinGetRepositoryType $value): void {
        $this->getBackingStore()->set('repositoryType', $value);
    }

}

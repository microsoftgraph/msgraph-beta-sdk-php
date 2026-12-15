<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * Represents an eSIM profile installed on a managed device.
*/
class ESimProfile implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new ESimProfile and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ESimProfile
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ESimProfile {
        return new ESimProfile();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        $val = $this->getBackingStore()->get('additionalData');
        if (is_null($val) || is_array($val)) {
            /** @var array<string, mixed>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'additionalData'");
    }

    /**
     * Gets the autoEnable property value. Indicates whether the discovered profile must be enabled automatically after install. Windows only. This property is read-only.
     * @return bool|null
    */
    public function getAutoEnable(): ?bool {
        $val = $this->getBackingStore()->get('autoEnable');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'autoEnable'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the carrierSettingsVersion property value. The version of the carrier settings. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @return string|null
    */
    public function getCarrierSettingsVersion(): ?string {
        $val = $this->getBackingStore()->get('carrierSettingsVersion');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'carrierSettingsVersion'");
    }

    /**
     * Gets the configuredBy property value. The identifier of the entity (user or policy) that configured the eSIM profile. This property is read-only.
     * @return string|null
    */
    public function getConfiguredBy(): ?string {
        $val = $this->getBackingStore()->get('configuredBy');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'configuredBy'");
    }

    /**
     * Gets the discoveryState property value. Current state of the discovery operation for an eSIM download server.
     * @return ESimDiscoveryState|null
    */
    public function getDiscoveryState(): ?ESimDiscoveryState {
        $val = $this->getBackingStore()->get('discoveryState');
        if (is_null($val) || $val instanceof ESimDiscoveryState) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'discoveryState'");
    }

    /**
     * Gets the downloadErrorDetail property value. Indicates the detailed error condition for an eSIM profile operation.
     * @return ESimProfileErrorDetail|null
    */
    public function getDownloadErrorDetail(): ?ESimProfileErrorDetail {
        $val = $this->getBackingStore()->get('downloadErrorDetail');
        if (is_null($val) || $val instanceof ESimProfileErrorDetail) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'downloadErrorDetail'");
    }

    /**
     * Gets the downloadServerName property value. The name of the download server (SM-DP+ / discovery server). Windows only. This property is read-only.
     * @return string|null
    */
    public function getDownloadServerName(): ?string {
        $val = $this->getBackingStore()->get('downloadServerName');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'downloadServerName'");
    }

    /**
     * Gets the eid property value. The eUICC Identifier (EID) of the eSIM card. This property is read-only.
     * @return string|null
    */
    public function getEid(): ?string {
        $val = $this->getBackingStore()->get('eid');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'eid'");
    }

    /**
     * Gets the entityId property value. The composite inventory entity identifier for this eSIM profile instance. This property is read-only.
     * @return string|null
    */
    public function getEntityId(): ?string {
        $val = $this->getBackingStore()->get('entityId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'entityId'");
    }

    /**
     * Gets the errorDetail property value. Indicates the detailed error condition for an eSIM profile operation.
     * @return ESimProfileErrorDetail|null
    */
    public function getErrorDetail(): ?ESimProfileErrorDetail {
        $val = $this->getBackingStore()->get('errorDetail');
        if (is_null($val) || $val instanceof ESimProfileErrorDetail) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'errorDetail'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoEnable' => fn(ParseNode $n) => $o->setAutoEnable($n->getBooleanValue()),
            'carrierSettingsVersion' => fn(ParseNode $n) => $o->setCarrierSettingsVersion($n->getStringValue()),
            'configuredBy' => fn(ParseNode $n) => $o->setConfiguredBy($n->getStringValue()),
            'discoveryState' => fn(ParseNode $n) => $o->setDiscoveryState($n->getEnumValue(ESimDiscoveryState::class)),
            'downloadErrorDetail' => fn(ParseNode $n) => $o->setDownloadErrorDetail($n->getEnumValue(ESimProfileErrorDetail::class)),
            'downloadServerName' => fn(ParseNode $n) => $o->setDownloadServerName($n->getStringValue()),
            'eid' => fn(ParseNode $n) => $o->setEid($n->getStringValue()),
            'entityId' => fn(ParseNode $n) => $o->setEntityId($n->getStringValue()),
            'errorDetail' => fn(ParseNode $n) => $o->setErrorDetail($n->getEnumValue(ESimProfileErrorDetail::class)),
            'iccid' => fn(ParseNode $n) => $o->setIccid($n->getStringValue()),
            'imei' => fn(ParseNode $n) => $o->setImei($n->getStringValue()),
            'isActive' => fn(ParseNode $n) => $o->setIsActive($n->getBooleanValue()),
            'isDiscoveryServer' => fn(ParseNode $n) => $o->setIsDiscoveryServer($n->getBooleanValue()),
            'isEnabled' => fn(ParseNode $n) => $o->setIsEnabled($n->getBooleanValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'labelId' => fn(ParseNode $n) => $o->setLabelId($n->getStringValue()),
            'matchingId' => fn(ParseNode $n) => $o->setMatchingId($n->getStringValue()),
            'maximumAttempts' => fn(ParseNode $n) => $o->setMaximumAttempts($n->getIntegerValue()),
            'meid' => fn(ParseNode $n) => $o->setMeid($n->getStringValue()),
            '@odata.type' => fn(ParseNode $n) => $o->setOdataType($n->getStringValue()),
            'phoneNumber' => fn(ParseNode $n) => $o->setPhoneNumber($n->getStringValue()),
            'serverName' => fn(ParseNode $n) => $o->setServerName($n->getStringValue()),
            'slot' => fn(ParseNode $n) => $o->setSlot($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(ESimProfileState::class)),
            'subscriberCarrierNetwork' => fn(ParseNode $n) => $o->setSubscriberCarrierNetwork($n->getStringValue()),
            'windowsESimId' => fn(ParseNode $n) => $o->setWindowsESimId($n->getStringValue()),
        ];
    }

    /**
     * Gets the iccid property value. The Integrated Circuit Card Identifier (ICCID) of the eSIM profile. This property is read-only.
     * @return string|null
    */
    public function getIccid(): ?string {
        $val = $this->getBackingStore()->get('iccid');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'iccid'");
    }

    /**
     * Gets the imei property value. The device International Mobile Equipment Identity (IMEI) number. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @return string|null
    */
    public function getImei(): ?string {
        $val = $this->getBackingStore()->get('imei');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'imei'");
    }

    /**
     * Gets the isActive property value. Indicates whether the eSIM profile is the currently active profile on the device. This property is read-only.
     * @return bool|null
    */
    public function getIsActive(): ?bool {
        $val = $this->getBackingStore()->get('isActive');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'isActive'");
    }

    /**
     * Gets the isDiscoveryServer property value. Indicates whether the server is a discovery server or if it is used for bulk download. Windows only. This property is read-only.
     * @return bool|null
    */
    public function getIsDiscoveryServer(): ?bool {
        $val = $this->getBackingStore()->get('isDiscoveryServer');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'isDiscoveryServer'");
    }

    /**
     * Gets the isEnabled property value. Indicates whether the eSIM profile is currently enabled. This property is read-only.
     * @return bool|null
    */
    public function getIsEnabled(): ?bool {
        $val = $this->getBackingStore()->get('isEnabled');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'isEnabled'");
    }

    /**
     * Gets the label property value. The label of this subscription. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @return string|null
    */
    public function getLabel(): ?string {
        $val = $this->getBackingStore()->get('label');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'label'");
    }

    /**
     * Gets the labelId property value. The unique identifier for this subscription. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @return string|null
    */
    public function getLabelId(): ?string {
        $val = $this->getBackingStore()->get('labelId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'labelId'");
    }

    /**
     * Gets the matchingId property value. The matching identifier used to download the eSIM profile. This property is read-only.
     * @return string|null
    */
    public function getMatchingId(): ?string {
        $val = $this->getBackingStore()->get('matchingId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'matchingId'");
    }

    /**
     * Gets the maximumAttempts property value. How many times profile download should be attempted before giving up. Windows only. This property is read-only.
     * @return int|null
    */
    public function getMaximumAttempts(): ?int {
        $val = $this->getBackingStore()->get('maximumAttempts');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'maximumAttempts'");
    }

    /**
     * Gets the meid property value. The device Mobile Equipment Identifier (MEID) number. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @return string|null
    */
    public function getMeid(): ?string {
        $val = $this->getBackingStore()->get('meid');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'meid'");
    }

    /**
     * Gets the @odata.type property value. The OdataType property
     * @return string|null
    */
    public function getOdataType(): ?string {
        $val = $this->getBackingStore()->get('odataType');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'odataType'");
    }

    /**
     * Gets the phoneNumber property value. The raw phone number without punctuation and including country code. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @return string|null
    */
    public function getPhoneNumber(): ?string {
        $val = $this->getBackingStore()->get('phoneNumber');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'phoneNumber'");
    }

    /**
     * Gets the serverName property value. The name of the SM-DP+ server for the eSIM profile. This property is read-only.
     * @return string|null
    */
    public function getServerName(): ?string {
        $val = $this->getBackingStore()->get('serverName');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'serverName'");
    }

    /**
     * Gets the slot property value. The description of the slot that contains the SIM representing this subscription. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @return string|null
    */
    public function getSlot(): ?string {
        $val = $this->getBackingStore()->get('slot');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'slot'");
    }

    /**
     * Gets the state property value. Indicates the state of an eSIM profile on a managed device.
     * @return ESimProfileState|null
    */
    public function getState(): ?ESimProfileState {
        $val = $this->getBackingStore()->get('state');
        if (is_null($val) || $val instanceof ESimProfileState) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'state'");
    }

    /**
     * Gets the subscriberCarrierNetwork property value. The name of the home carrier network. This value is available in iOS 16 and later. Apple only. This property is read-only.
     * @return string|null
    */
    public function getSubscriberCarrierNetwork(): ?string {
        $val = $this->getBackingStore()->get('subscriberCarrierNetwork');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'subscriberCarrierNetwork'");
    }

    /**
     * Gets the windowsESimId property value. The Windows eSIM identifier used as part of the composite inventory entity identifier. This property is read-only.
     * @return string|null
    */
    public function getWindowsESimId(): ?string {
        $val = $this->getBackingStore()->get('windowsESimId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'windowsESimId'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoEnable', $this->getAutoEnable());
        $writer->writeStringValue('carrierSettingsVersion', $this->getCarrierSettingsVersion());
        $writer->writeStringValue('configuredBy', $this->getConfiguredBy());
        $writer->writeEnumValue('discoveryState', $this->getDiscoveryState());
        $writer->writeEnumValue('downloadErrorDetail', $this->getDownloadErrorDetail());
        $writer->writeStringValue('downloadServerName', $this->getDownloadServerName());
        $writer->writeStringValue('eid', $this->getEid());
        $writer->writeEnumValue('errorDetail', $this->getErrorDetail());
        $writer->writeStringValue('iccid', $this->getIccid());
        $writer->writeStringValue('imei', $this->getImei());
        $writer->writeBooleanValue('isActive', $this->getIsActive());
        $writer->writeBooleanValue('isDiscoveryServer', $this->getIsDiscoveryServer());
        $writer->writeBooleanValue('isEnabled', $this->getIsEnabled());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeStringValue('labelId', $this->getLabelId());
        $writer->writeStringValue('matchingId', $this->getMatchingId());
        $writer->writeIntegerValue('maximumAttempts', $this->getMaximumAttempts());
        $writer->writeStringValue('meid', $this->getMeid());
        $writer->writeStringValue('@odata.type', $this->getOdataType());
        $writer->writeStringValue('phoneNumber', $this->getPhoneNumber());
        $writer->writeStringValue('serverName', $this->getServerName());
        $writer->writeStringValue('slot', $this->getSlot());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeStringValue('subscriberCarrierNetwork', $this->getSubscriberCarrierNetwork());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->getBackingStore()->set('additionalData', $value);
    }

    /**
     * Sets the autoEnable property value. Indicates whether the discovered profile must be enabled automatically after install. Windows only. This property is read-only.
     * @param bool|null $value Value to set for the autoEnable property.
    */
    public function setAutoEnable(?bool $value): void {
        $this->getBackingStore()->set('autoEnable', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the carrierSettingsVersion property value. The version of the carrier settings. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @param string|null $value Value to set for the carrierSettingsVersion property.
    */
    public function setCarrierSettingsVersion(?string $value): void {
        $this->getBackingStore()->set('carrierSettingsVersion', $value);
    }

    /**
     * Sets the configuredBy property value. The identifier of the entity (user or policy) that configured the eSIM profile. This property is read-only.
     * @param string|null $value Value to set for the configuredBy property.
    */
    public function setConfiguredBy(?string $value): void {
        $this->getBackingStore()->set('configuredBy', $value);
    }

    /**
     * Sets the discoveryState property value. Current state of the discovery operation for an eSIM download server.
     * @param ESimDiscoveryState|null $value Value to set for the discoveryState property.
    */
    public function setDiscoveryState(?ESimDiscoveryState $value): void {
        $this->getBackingStore()->set('discoveryState', $value);
    }

    /**
     * Sets the downloadErrorDetail property value. Indicates the detailed error condition for an eSIM profile operation.
     * @param ESimProfileErrorDetail|null $value Value to set for the downloadErrorDetail property.
    */
    public function setDownloadErrorDetail(?ESimProfileErrorDetail $value): void {
        $this->getBackingStore()->set('downloadErrorDetail', $value);
    }

    /**
     * Sets the downloadServerName property value. The name of the download server (SM-DP+ / discovery server). Windows only. This property is read-only.
     * @param string|null $value Value to set for the downloadServerName property.
    */
    public function setDownloadServerName(?string $value): void {
        $this->getBackingStore()->set('downloadServerName', $value);
    }

    /**
     * Sets the eid property value. The eUICC Identifier (EID) of the eSIM card. This property is read-only.
     * @param string|null $value Value to set for the eid property.
    */
    public function setEid(?string $value): void {
        $this->getBackingStore()->set('eid', $value);
    }

    /**
     * Sets the entityId property value. The composite inventory entity identifier for this eSIM profile instance. This property is read-only.
     * @param string|null $value Value to set for the entityId property.
    */
    public function setEntityId(?string $value): void {
        $this->getBackingStore()->set('entityId', $value);
    }

    /**
     * Sets the errorDetail property value. Indicates the detailed error condition for an eSIM profile operation.
     * @param ESimProfileErrorDetail|null $value Value to set for the errorDetail property.
    */
    public function setErrorDetail(?ESimProfileErrorDetail $value): void {
        $this->getBackingStore()->set('errorDetail', $value);
    }

    /**
     * Sets the iccid property value. The Integrated Circuit Card Identifier (ICCID) of the eSIM profile. This property is read-only.
     * @param string|null $value Value to set for the iccid property.
    */
    public function setIccid(?string $value): void {
        $this->getBackingStore()->set('iccid', $value);
    }

    /**
     * Sets the imei property value. The device International Mobile Equipment Identity (IMEI) number. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @param string|null $value Value to set for the imei property.
    */
    public function setImei(?string $value): void {
        $this->getBackingStore()->set('imei', $value);
    }

    /**
     * Sets the isActive property value. Indicates whether the eSIM profile is the currently active profile on the device. This property is read-only.
     * @param bool|null $value Value to set for the isActive property.
    */
    public function setIsActive(?bool $value): void {
        $this->getBackingStore()->set('isActive', $value);
    }

    /**
     * Sets the isDiscoveryServer property value. Indicates whether the server is a discovery server or if it is used for bulk download. Windows only. This property is read-only.
     * @param bool|null $value Value to set for the isDiscoveryServer property.
    */
    public function setIsDiscoveryServer(?bool $value): void {
        $this->getBackingStore()->set('isDiscoveryServer', $value);
    }

    /**
     * Sets the isEnabled property value. Indicates whether the eSIM profile is currently enabled. This property is read-only.
     * @param bool|null $value Value to set for the isEnabled property.
    */
    public function setIsEnabled(?bool $value): void {
        $this->getBackingStore()->set('isEnabled', $value);
    }

    /**
     * Sets the label property value. The label of this subscription. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->getBackingStore()->set('label', $value);
    }

    /**
     * Sets the labelId property value. The unique identifier for this subscription. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @param string|null $value Value to set for the labelId property.
    */
    public function setLabelId(?string $value): void {
        $this->getBackingStore()->set('labelId', $value);
    }

    /**
     * Sets the matchingId property value. The matching identifier used to download the eSIM profile. This property is read-only.
     * @param string|null $value Value to set for the matchingId property.
    */
    public function setMatchingId(?string $value): void {
        $this->getBackingStore()->set('matchingId', $value);
    }

    /**
     * Sets the maximumAttempts property value. How many times profile download should be attempted before giving up. Windows only. This property is read-only.
     * @param int|null $value Value to set for the maximumAttempts property.
    */
    public function setMaximumAttempts(?int $value): void {
        $this->getBackingStore()->set('maximumAttempts', $value);
    }

    /**
     * Sets the meid property value. The device Mobile Equipment Identifier (MEID) number. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @param string|null $value Value to set for the meid property.
    */
    public function setMeid(?string $value): void {
        $this->getBackingStore()->set('meid', $value);
    }

    /**
     * Sets the @odata.type property value. The OdataType property
     * @param string|null $value Value to set for the @odata.type property.
    */
    public function setOdataType(?string $value): void {
        $this->getBackingStore()->set('odataType', $value);
    }

    /**
     * Sets the phoneNumber property value. The raw phone number without punctuation and including country code. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @param string|null $value Value to set for the phoneNumber property.
    */
    public function setPhoneNumber(?string $value): void {
        $this->getBackingStore()->set('phoneNumber', $value);
    }

    /**
     * Sets the serverName property value. The name of the SM-DP+ server for the eSIM profile. This property is read-only.
     * @param string|null $value Value to set for the serverName property.
    */
    public function setServerName(?string $value): void {
        $this->getBackingStore()->set('serverName', $value);
    }

    /**
     * Sets the slot property value. The description of the slot that contains the SIM representing this subscription. This value is available in iOS 12 and later. Apple only. This property is read-only.
     * @param string|null $value Value to set for the slot property.
    */
    public function setSlot(?string $value): void {
        $this->getBackingStore()->set('slot', $value);
    }

    /**
     * Sets the state property value. Indicates the state of an eSIM profile on a managed device.
     * @param ESimProfileState|null $value Value to set for the state property.
    */
    public function setState(?ESimProfileState $value): void {
        $this->getBackingStore()->set('state', $value);
    }

    /**
     * Sets the subscriberCarrierNetwork property value. The name of the home carrier network. This value is available in iOS 16 and later. Apple only. This property is read-only.
     * @param string|null $value Value to set for the subscriberCarrierNetwork property.
    */
    public function setSubscriberCarrierNetwork(?string $value): void {
        $this->getBackingStore()->set('subscriberCarrierNetwork', $value);
    }

    /**
     * Sets the windowsESimId property value. The Windows eSIM identifier used as part of the composite inventory entity identifier. This property is read-only.
     * @param string|null $value Value to set for the windowsESimId property.
    */
    public function setWindowsESimId(?string $value): void {
        $this->getBackingStore()->set('windowsESimId', $value);
    }

}

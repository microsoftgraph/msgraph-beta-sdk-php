<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ESimProfileErrorDetail extends Enum {
    public const NONE = "none";
    public const CARD_GENERAL_FAILURE = "cardGeneralFailure";
    public const CONFIRMATION_CODE_INCORRECT = "confirmationCodeIncorrect";
    public const CONFIRMATION_CODE_MISSING = "confirmationCodeMissing";
    public const CONFIRMATION_CODE_MAX_RETRIES_EXCEEDED = "confirmationCodeMaxRetriesExceeded";
    public const FORBIDDEN_BY_POLICY = "forbiddenByPolicy";
    public const INVALID_MATCHING_ID = "invalidMatchingId";
    public const NO_ELIGIBLE_PROFILE_FOR_THIS_DEVICE = "noEligibleProfileForThisDevice";
    public const NOT_ENOUGH_SPACE_ON_CARD = "notEnoughSpaceOnCard";
    public const OPERATION_ABORTED = "operationAborted";
    public const PROFILE_EID_MISMATCH = "profileEidMismatch";
    public const PROFILE_NOT_AVAILABLE_FOR_NEW_BINDING = "profileNotAvailableForNewBinding";
    public const PROFILE_NOT_RELEASED_BY_OPERATOR = "profileNotReleasedByOperator";
    public const REMOTE_SERVER_GENERAL_FAILURE = "remoteServerGeneralFailure";
    public const REMOTE_SERVER_UNREACHABLE = "remoteServerUnreachable";
    public const TIMEOUT_WAITING_FOR_USER_CONSENT = "timeoutWaitingForUserConsent";
    public const OPERATION_PROHIBITED_BY_PROFILE_CLASS = "operationProhibitedByProfileClass";
    public const PROVISIONING_PROFILE_NOT_PRESENT = "provisioningProfileNotPresent";
    public const NO_CORRESPONDING_REQUEST = "noCorrespondingRequest";
    public const TIMEOUT_WAITING_FOR_RESPONSE = "timeoutWaitingForResponse";
    public const ICCID_ALREADY_EXISTS = "iccidAlreadyExists";
    public const PROFILE_PROCESSING_ERROR = "profileProcessingError";
    public const REMOTE_SERVER_NOT_TRUSTED = "remoteServerNotTrusted";
    public const PROFILE_DOWNLOAD_MAX_RETRIES_EXCEEDED = "profileDownloadMaxRetriesExceeded";
    public const WINHTTP_NAME_NOT_RESOLVED = "winhttpNameNotResolved";
    public const WINHTTP_OPERATION_CANCELLED = "winhttpOperationCancelled";
    public const STATUS_UNSPECIFIED = "statusUnspecified";
    public const IN_PROGRESS = "inProgress";
    public const PENDING_USER_ACTION = "pendingUserAction";
    public const ERROR_SETUP_IN_PROGRESS = "errorSetupInProgress";
    public const ERROR_USER_DENIED = "errorUserDenied";
    public const INTERNAL_ERROR = "internalError";
    public const ERROR_ICC_ID_NOT_FOUND = "errorIccIdNotFound";
    public const ERROR_MULTIPLE_ACTIVE_ESIMS_NO_AVAILABLE_SLOT = "errorMultipleActiveEsimsNoAvailableSlot";
    public const UNKNOWN_FUTURE_VALUE = "unknownFutureValue";
}

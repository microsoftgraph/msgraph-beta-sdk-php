<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CloudPcManagedLicenseOperationFailureCode extends Enum {
    public const INTERNAL_SERVICE_ERROR = "internalServiceError";
    public const NO_ACTIVE_PROVISIONING_POLICY_ASSIGNMENT = "noActiveProvisioningPolicyAssignment";
    public const USER_LICENSE_ASSIGNMENT_NOT_ENABLED = "userLicenseAssignmentNotEnabled";
    public const MAXIMUM_ACCESS_DURATION_EXCEEDED = "maximumAccessDurationExceeded";
    public const SUFFICIENT_ACCESS_TIME_REMAINING = "sufficientAccessTimeRemaining";
    public const NO_ELIGIBLE_LICENSE_AVAILABLE = "noEligibleLicenseAvailable";
    public const UNKNOWN_FUTURE_VALUE = "unknownFutureValue";
}

<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class CloudPcManagedLicenseOperationStatus extends Enum {
    public const IN_PROGRESS = "inProgress";
    public const SUCCEEDED = "succeeded";
    public const PARTIALLY_SUCCEEDED = "partiallySucceeded";
    public const FAILED = "failed";
    public const UNKNOWN_FUTURE_VALUE = "unknownFutureValue";
}

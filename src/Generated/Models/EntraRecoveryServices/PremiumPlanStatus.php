<?php

namespace Microsoft\Graph\Beta\Generated\Models\EntraRecoveryServices;

use Microsoft\Kiota\Abstractions\Enum;

class PremiumPlanStatus extends Enum {
    public const DISABLED = "disabled";
    public const ENABLED = "enabled";
    public const PROTECTION_PAUSED = "protectionPaused";
    public const BILLING_STOPPED = "billingStopped";
    public const UNKNOWN_FUTURE_VALUE = "unknownFutureValue";
}

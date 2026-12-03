<?php

namespace Microsoft\Graph\Beta\Generated\Models\Security;

use Microsoft\Kiota\Abstractions\Enum;

class HuntingFunctionType extends Enum {
    public const DEFENDER_BUILTIN_FUNCTION = "defenderBuiltinFunction";
    public const LOG_ANALYTICS_BUILTIN_FUNCTION = "logAnalyticsBuiltinFunction";
    public const DEFENDER_SAVED_FUNCTION = "defenderSavedFunction";
    public const LOG_ANALYTICS_SAVED_FUNCTION = "logAnalyticsSavedFunction";
    public const UNKNOWN_FUTURE_VALUE = "unknownFutureValue";
}

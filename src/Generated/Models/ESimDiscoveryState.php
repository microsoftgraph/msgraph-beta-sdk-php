<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ESimDiscoveryState extends Enum {
    public const UNKNOWN = "unknown";
    public const REQUESTED = "requested";
    public const EXECUTING = "executing";
    public const COMPLETED = "completed";
    public const FAILED = "failed";
    public const UNKNOWN_FUTURE_VALUE = "unknownFutureValue";
}

<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ESimProfileState extends Enum {
    public const UNKNOWN = "unknown";
    public const INSTALLING = "installing";
    public const INSTALLED = "installed";
    public const DELETING = "deleting";
    public const ERROR = "error";
    public const UNKNOWN_FUTURE_VALUE = "unknownFutureValue";
}

<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ChatMessageMigrationReason extends Enum {
    public const CHAT_TO_CHANNEL_CONVERSION = "chatToChannelConversion";
    public const IMPORT = "import";
    public const MOVE_TO_CHANNEL = "moveToChannel";
    public const UNKNOWN_FUTURE_VALUE = "unknownFutureValue";
}

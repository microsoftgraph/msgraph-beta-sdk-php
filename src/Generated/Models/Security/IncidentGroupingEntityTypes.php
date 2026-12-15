<?php

namespace Microsoft\Graph\Beta\Generated\Models\Security;

use Microsoft\Kiota\Abstractions\Enum;

class IncidentGroupingEntityTypes extends Enum {
    public const NONE = "none";
    public const URL = "url";
    public const USER = "user";
    public const FILE = "file";
    public const MACHINE = "machine";
    public const IP = "ip";
    public const PROCESS = "process";
    public const MAILBOX = "mailbox";
    public const MAIL_CLUSTER = "mailCluster";
    public const MAIL_MESSAGE = "mailMessage";
    public const SECURITY_GROUP = "securityGroup";
    public const REGISTRY_VALUE = "registryValue";
    public const CLOUD_APPLICATION = "cloudApplication";
    public const O_AUTH_APPLICATION = "oAuthApplication";
    public const CLOUD_LOGON_SESSION = "cloudLogonSession";
    public const AZURE_RESOURCE = "azureResource";
    public const AMAZON_RESOURCE = "amazonResource";
    public const GOOGLE_CLOUD_RESOURCE = "googleCloudResource";
    public const TEAMS_MESSAGE = "teamsMessage";
    public const IOT_DEVICE = "iotDevice";
    public const DNS = "dns";
    public const AI_AGENT = "aiAgent";
    public const UNKNOWN_FUTURE_VALUE = "unknownFutureValue";
}

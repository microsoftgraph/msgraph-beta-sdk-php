<?php

namespace Microsoft\Graph\Beta\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class InvestigationInputType extends Enum {
    public const DEFENDER_INCIDENT_ID = "defenderIncidentId";
    public const DEFENDER_ALERT_ID = "defenderAlertId";
    public const DEFENDER_THREAT_INTELLIGENCE_ID = "defenderThreatIntelligenceId";
    public const AZURE_SUBSCRIPTION_ID = "azureSubscriptionId";
    public const AZURE_IDENTITY_ID = "azureIdentityId";
    public const KEYWORD = "keyword";
    public const UNKNOWN_FUTURE_VALUE = "unknownFutureValue";
    public const DEFENDER_TRIAGE_ALERT_ID = "defenderTriageAlertId";
    public const ENTRA_USER_ID = "entraUserId";
    public const TARGET = "target";
    public const TARGET_EXCLUSIONS = "targetExclusions";
    public const BREAK_GLASS_EXCLUSIONS = "breakGlassExclusions";
    public const ATTACK_CATEGORY = "attackCategory";
    public const ACTION_APPROVAL = "actionApproval";
    public const CODE_ANALYSIS = "codeAnalysis";
    public const AUTHENTICATION = "authentication";
    public const CUSTOM_HEADER = "customHeader";
}

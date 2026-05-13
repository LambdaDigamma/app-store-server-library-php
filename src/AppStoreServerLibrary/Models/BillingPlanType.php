<?php

namespace AppStoreServerLibrary\Models;

/**
 * The billing plan type for an auto-renewable subscription.
 *
 * https://developer.apple.com/documentation/retentionmessaging/billingplantype
 */
enum BillingPlanType: string
{
    case BILLED_UPFRONT = "BILLED_UPFRONT";
    case MONTHLY = "MONTHLY";
}

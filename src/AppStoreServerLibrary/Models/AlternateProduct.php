<?php

namespace AppStoreServerLibrary\Models;

use JsonSerializable;

/**
 * A switch-plan message and product ID you provide in a real-time response to your Get Retention Message endpoint.
 *
 * https://developer.apple.com/documentation/retentionmessaging/alternateproduct
 */
class AlternateProduct implements JsonSerializable
{
    private readonly ?string $rawBillingPlanType;

    public function __construct(
        private readonly ?string $messageIdentifier,
        private readonly ?string $productId,
        BillingPlanType|string|null $billingPlanType = null,
    ) {
        $this->rawBillingPlanType = $billingPlanType instanceof BillingPlanType
            ? $billingPlanType->value : $billingPlanType;
    }

    /**
     * The message identifier of the text to display in the switch-plan retention message.
     *
     * https://developer.apple.com/documentation/retentionmessaging/messageidentifier
     */
    public function getMessageIdentifier(): ?string
    {
        return $this->messageIdentifier;
    }

    /**
     * The product identifier of the subscription the retention message suggests for your customer to switch to.
     *
     * https://developer.apple.com/documentation/retentionmessaging/productid
     */
    public function getProductId(): ?string
    {
        return $this->productId;
    }

    /**
     * The billing plan type of the subscription the retention message suggests for your customer to switch to.
     *
     * https://developer.apple.com/documentation/retentionmessaging/billingplantype
     */
    public function getBillingPlanType(): ?BillingPlanType
    {
        return $this->rawBillingPlanType !== null ? BillingPlanType::tryFrom($this->rawBillingPlanType) : null;
    }

    /**
     * See getBillingPlanType().
     */
    public function getRawBillingPlanType(): ?string
    {
        return $this->rawBillingPlanType;
    }

    /**
     * @return array<string, int|int[]|string|string[]|boolean|boolean[]|null>
     */
    public function jsonSerialize(): array
    {
        $array = [];

        if ($this->messageIdentifier !== null) {
            $array["messageIdentifier"] = $this->messageIdentifier;
        }

        if ($this->productId !== null) {
            $array["productId"] = $this->productId;
        }

        if ($this->rawBillingPlanType !== null) {
            $array["billingPlanType"] = $this->rawBillingPlanType;
        }

        return $array;
    }
}

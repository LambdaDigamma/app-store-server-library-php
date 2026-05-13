<?php

namespace AppStoreServerLibrary\Tests;

use AppStoreServerLibrary\Models\AdvancedCommerceInfo;
use AppStoreServerLibrary\Models\AlternateProduct;
use AppStoreServerLibrary\Models\BillingPlanType;
use AppStoreServerLibrary\Models\Message;
use AppStoreServerLibrary\Models\RealtimeResponseBody;
use PHPUnit\Framework\TestCase;

class RealtimeResponseBodyTest extends TestCase
{
    public function testRealtimeResponseBodySerializesExistingFieldsWithoutAdvancedCommerceInfo(): void
    {
        $message = new Message("a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890");
        $responseBody = new RealtimeResponseBody(
            $message,
            null,
            null,
        );

        self::assertSame($message, $responseBody->getMessage());
        self::assertNull($responseBody->getAlternateProduct());
        self::assertNull($responseBody->getPromotionalOffer());
        self::assertNull($responseBody->getAdvancedCommerceInfo());
        self::assertEquals(
            [
                "message" => [
                    "messageIdentifier" => "a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890",
                ],
            ],
            $responseBody->jsonSerialize()
        );
    }

    public function testRealtimeResponseBodySerializesAdvancedCommerceInfo(): void
    {
        $advancedCommerceInfo = new AdvancedCommerceInfo(
            messageIdentifier: "a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890",
            advancedCommerceData: "eyJqd3MiOiJleGFtcGxlIn0="
        );
        $responseBody = new RealtimeResponseBody(
            message: null,
            alternateProduct: null,
            promotionalOffer: null,
            advancedCommerceInfo: $advancedCommerceInfo,
        );

        self::assertNull($responseBody->getMessage());
        self::assertNull($responseBody->getAlternateProduct());
        self::assertNull($responseBody->getPromotionalOffer());
        self::assertSame($advancedCommerceInfo, $responseBody->getAdvancedCommerceInfo());
        self::assertEquals(
            [
                "advancedCommerceInfo" => [
                    "messageIdentifier" => "a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890",
                    "advancedCommerceData" => "eyJqd3MiOiJleGFtcGxlIn0=",
                ],
            ],
            $responseBody->jsonSerialize()
        );
    }

    public function testAdvancedCommerceInfoOmitsNullFields(): void
    {
        $advancedCommerceInfo = new AdvancedCommerceInfo(
            messageIdentifier: "a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890"
        );

        self::assertSame("a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890", $advancedCommerceInfo->getMessageIdentifier());
        self::assertNull($advancedCommerceInfo->getAdvancedCommerceData());
        self::assertEquals(
            [
                "messageIdentifier" => "a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890",
            ],
            $advancedCommerceInfo->jsonSerialize()
        );
    }

    public function testRealtimeResponseBodySerializesAlternateProductWithBillingPlanType(): void
    {
        $alternateProduct = new AlternateProduct(
            messageIdentifier: "a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890",
            productId: "com.example.subscription.yearly",
            billingPlanType: BillingPlanType::MONTHLY,
        );
        $responseBody = new RealtimeResponseBody(
            message: null,
            alternateProduct: $alternateProduct,
            promotionalOffer: null,
        );

        self::assertSame($alternateProduct, $responseBody->getAlternateProduct());
        self::assertSame(BillingPlanType::MONTHLY, $alternateProduct->getBillingPlanType());
        self::assertSame("MONTHLY", $alternateProduct->getRawBillingPlanType());
        self::assertEquals(
            [
                "alternateProduct" => [
                    "messageIdentifier" => "a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890",
                    "productId" => "com.example.subscription.yearly",
                    "billingPlanType" => "MONTHLY",
                ],
            ],
            $responseBody->jsonSerialize()
        );
    }

    public function testAlternateProductPreservesUnknownRawBillingPlanType(): void
    {
        $alternateProduct = new AlternateProduct(
            messageIdentifier: "a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890",
            productId: "com.example.subscription.yearly",
            billingPlanType: "FUTURE_BILLING_PLAN",
        );

        self::assertNull($alternateProduct->getBillingPlanType());
        self::assertSame("FUTURE_BILLING_PLAN", $alternateProduct->getRawBillingPlanType());
        self::assertEquals(
            [
                "messageIdentifier" => "a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890",
                "productId" => "com.example.subscription.yearly",
                "billingPlanType" => "FUTURE_BILLING_PLAN",
            ],
            $alternateProduct->jsonSerialize()
        );
    }

    public function testAlternateProductOmitsNullBillingPlanType(): void
    {
        $alternateProduct = new AlternateProduct(
            messageIdentifier: "a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890",
            productId: "com.example.subscription.yearly",
        );

        self::assertNull($alternateProduct->getBillingPlanType());
        self::assertNull($alternateProduct->getRawBillingPlanType());
        self::assertEquals(
            [
                "messageIdentifier" => "a1b2c3d4-e5f6-7890-a1b2-c3d4e5f67890",
                "productId" => "com.example.subscription.yearly",
            ],
            $alternateProduct->jsonSerialize()
        );
    }
}

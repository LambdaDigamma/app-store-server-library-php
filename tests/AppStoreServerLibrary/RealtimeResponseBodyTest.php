<?php

namespace AppStoreServerLibrary\Tests;

use AppStoreServerLibrary\Models\AdvancedCommerceInfo;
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
}

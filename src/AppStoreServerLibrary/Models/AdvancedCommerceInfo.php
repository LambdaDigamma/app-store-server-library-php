<?php

namespace AppStoreServerLibrary\Models;

use JsonSerializable;

/**
 * A response object you provide to present an offer or switch-plan recommendation message.
 *
 * https://developer.apple.com/documentation/retentionmessaging/advancedcommerceinfo
 */
class AdvancedCommerceInfo implements JsonSerializable
{
    public function __construct(
        private readonly ?string $messageIdentifier = null,
        private readonly ?string $advancedCommerceData = null,
    ) {
    }

    /**
     * The identifier of the message to display to the customer, along with the offer or switch-plan recommendation
     * provided in advancedCommerceData.
     *
     * https://developer.apple.com/documentation/retentionmessaging/messageidentifier
     */
    public function getMessageIdentifier(): ?string
    {
        return $this->messageIdentifier;
    }

    /**
     * A Base64-encoded JSON object which contains a JWS describing an offer or switch-plan recommendation.
     *
     * https://developer.apple.com/documentation/retentionmessaging/advancedcommercedata
     */
    public function getAdvancedCommerceData(): ?string
    {
        return $this->advancedCommerceData;
    }

    /**
     * @return array<string, int|int[]|string|string[]|boolean|boolean[]|null>
     */
    public function jsonSerialize(): array
    {
        $array = [];
        /**
         * @var string $key
         * @var int|int[]|string|string[]|boolean|boolean[]|null $value
         * @phpstan-ignore foreach.nonIterable
         */
        foreach ($this as $key => $value) {
            if ($value !== null) {
                $array[$key] = $value instanceof JsonSerializable ? $value->jsonSerialize() : $value;
            }
        }

        return $array;
    }
}

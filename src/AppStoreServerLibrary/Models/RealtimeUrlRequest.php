<?php

namespace AppStoreServerLibrary\Models;

use JsonSerializable;

/**
 * The request body for configuring the URL of your Get Retention Message endpoint.
 *
 * https://developer.apple.com/documentation/retentionmessaging/realtimeurlrequest
 */
class RealtimeUrlRequest implements JsonSerializable
{
    public function __construct(
        private readonly string $realtimeURL,
    ) {
    }

    /**
     * A string that contains the URL of your Get Retention Message endpoint for configuration.
     *
     * https://developer.apple.com/documentation/retentionmessaging/realtimeurl
     */
    public function getRealtimeURL(): string
    {
        return $this->realtimeURL;
    }

    /**
     * @return array<string, string>
     */
    public function jsonSerialize(): array
    {
        return [
            "realtimeURL" => $this->realtimeURL,
        ];
    }
}

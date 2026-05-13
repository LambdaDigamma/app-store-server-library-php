<?php

namespace AppStoreServerLibrary\Models;

use stdClass;
use UnexpectedValueException;

/**
 * The response body that contains the default configuration information.
 *
 * https://developer.apple.com/documentation/retentionmessaging/defaultconfigurationresponse
 */
class DefaultConfigurationResponse
{
    public function __construct(
        private readonly string $messageIdentifier,
    ) {
    }

    /**
     * The message identifier of the retention message you configured as a default.
     *
     * https://developer.apple.com/documentation/retentionmessaging/messageidentifier
     */
    public function getMessageIdentifier(): string
    {
        return $this->messageIdentifier;
    }

    public static function fromObject(stdClass $obj): DefaultConfigurationResponse
    {
        if (property_exists($obj, "messageIdentifier") && is_string($obj->messageIdentifier)) {
            return new DefaultConfigurationResponse(messageIdentifier: $obj->messageIdentifier);
        }

        throw new UnexpectedValueException("Expected string messageIdentifier in DefaultConfigurationResponse.");
    }
}

<?php

namespace AppStoreServerLibrary\Models;

use JsonSerializable;
use stdClass;
use UnexpectedValueException;

/**
 * The performance test response object.
 *
 * https://developer.apple.com/documentation/retentionmessaging/performancetestresponse
 */
class PerformanceTestResponse implements JsonSerializable
{
    public function __construct(
        private readonly PerformanceTestConfig $config,
        private readonly string $requestId,
    ) {
    }

    /**
     * The performance test configuration object.
     *
     * https://developer.apple.com/documentation/retentionmessaging/performancetestconfig
     */
    public function getConfig(): PerformanceTestConfig
    {
        return $this->config;
    }

    /**
     * The performance test request identifier.
     *
     * https://developer.apple.com/documentation/retentionmessaging/requestid
     */
    public function getRequestId(): string
    {
        return $this->requestId;
    }

    public static function fromObject(stdClass $obj): PerformanceTestResponse
    {
        return new PerformanceTestResponse(
            config: self::parseConfig($obj),
            requestId: self::getStringValue($obj, "requestId"),
        );
    }

    private static function parseConfig(stdClass $obj): PerformanceTestConfig
    {
        if (property_exists($obj, "config") && ($obj->config instanceof stdClass || is_array($obj->config))) {
            return PerformanceTestConfig::fromObject((object)$obj->config);
        }

        throw new UnexpectedValueException("Expected config in PerformanceTestResponse.");
    }

    private static function getStringValue(stdClass $obj, string $property): string
    {
        if (property_exists($obj, $property) && is_string($obj->$property)) {
            return $obj->$property;
        }

        throw new UnexpectedValueException("Expected string $property in PerformanceTestResponse.");
    }

    /**
     * @return array<string, array<string, int>|string>
     */
    public function jsonSerialize(): array
    {
        return [
            "config" => $this->config->jsonSerialize(),
            "requestId" => $this->requestId,
        ];
    }
}

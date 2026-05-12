<?php

namespace AppStoreServerLibrary\Models;

use JsonSerializable;
use stdClass;
use UnexpectedValueException;

/**
 * An object that enumerates the test configuration parameters.
 *
 * https://developer.apple.com/documentation/retentionmessaging/performancetestconfig
 */
class PerformanceTestConfig implements JsonSerializable
{
    public function __construct(
        private readonly int $maxConcurrentRequests,
        private readonly int $totalRequests,
        private readonly int $totalDuration,
        private readonly int $responseTimeThreshold,
        private readonly int $successRateThreshold,
    ) {
    }

    /**
     * The maximum number of concurrent requests the API allows.
     *
     * https://developer.apple.com/documentation/retentionmessaging/maxconcurrentrequests
     */
    public function getMaxConcurrentRequests(): int
    {
        return $this->maxConcurrentRequests;
    }

    /**
     * The total number of requests to make during the test.
     *
     * https://developer.apple.com/documentation/retentionmessaging/totalrequests
     */
    public function getTotalRequests(): int
    {
        return $this->totalRequests;
    }

    /**
     * The total duration of the test in milliseconds.
     *
     * https://developer.apple.com/documentation/retentionmessaging/totalduration
     */
    public function getTotalDuration(): int
    {
        return $this->totalDuration;
    }

    /**
     * The maximum time your server has to respond when the system calls your Get Retention Message endpoint in the
     * sandbox environment.
     *
     * https://developer.apple.com/documentation/retentionmessaging/responsetimethreshold
     */
    public function getResponseTimeThreshold(): int
    {
        return $this->responseTimeThreshold;
    }

    /**
     * The success rate threshold percentage.
     *
     * https://developer.apple.com/documentation/retentionmessaging/successratethreshold
     */
    public function getSuccessRateThreshold(): int
    {
        return $this->successRateThreshold;
    }

    public static function fromObject(stdClass $obj): PerformanceTestConfig
    {
        return new PerformanceTestConfig(
            maxConcurrentRequests: self::getIntValue($obj, "maxConcurrentRequests"),
            totalRequests: self::getIntValue($obj, "totalRequests"),
            totalDuration: self::getIntValue($obj, "totalDuration"),
            responseTimeThreshold: self::getIntValue($obj, "responseTimeThreshold"),
            successRateThreshold: self::getIntValue($obj, "successRateThreshold"),
        );
    }

    private static function getIntValue(stdClass $obj, string $property): int
    {
        if (property_exists($obj, $property) && is_int($obj->$property)) {
            return $obj->$property;
        }

        throw new UnexpectedValueException("Expected integer $property in PerformanceTestConfig.");
    }

    /**
     * @return array<string, int>
     */
    public function jsonSerialize(): array
    {
        return [
            "maxConcurrentRequests" => $this->maxConcurrentRequests,
            "totalRequests" => $this->totalRequests,
            "totalDuration" => $this->totalDuration,
            "responseTimeThreshold" => $this->responseTimeThreshold,
            "successRateThreshold" => $this->successRateThreshold,
        ];
    }
}

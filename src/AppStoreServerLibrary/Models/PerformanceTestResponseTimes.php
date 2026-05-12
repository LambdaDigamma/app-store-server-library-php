<?php

namespace AppStoreServerLibrary\Models;

use JsonSerializable;
use stdClass;
use UnexpectedValueException;

/**
 * An object that describes test response times.
 *
 * https://developer.apple.com/documentation/retentionmessaging/performancetestresponsetimes
 */
class PerformanceTestResponseTimes implements JsonSerializable
{
    public function __construct(
        private readonly int $average,
        private readonly int $p50,
        private readonly int $p90,
        private readonly int $p95,
        private readonly int $p99,
    ) {
    }

    /**
     * Average response time in milliseconds.
     *
     * https://developer.apple.com/documentation/retentionmessaging/average
     */
    public function getAverage(): int
    {
        return $this->average;
    }

    /**
     * The 50th percentile response time in milliseconds.
     *
     * https://developer.apple.com/documentation/retentionmessaging/p50
     */
    public function getP50(): int
    {
        return $this->p50;
    }

    /**
     * The 90th percentile response time in milliseconds.
     *
     * https://developer.apple.com/documentation/retentionmessaging/p90
     */
    public function getP90(): int
    {
        return $this->p90;
    }

    /**
     * The 95th percentile response time in milliseconds.
     *
     * https://developer.apple.com/documentation/retentionmessaging/p95
     */
    public function getP95(): int
    {
        return $this->p95;
    }

    /**
     * The 99th percentile response time in milliseconds.
     *
     * https://developer.apple.com/documentation/retentionmessaging/p99
     */
    public function getP99(): int
    {
        return $this->p99;
    }

    public static function fromObject(stdClass $obj): PerformanceTestResponseTimes
    {
        return new PerformanceTestResponseTimes(
            average: self::getIntValue($obj, "average"),
            p50: self::getIntValue($obj, "p50"),
            p90: self::getIntValue($obj, "p90"),
            p95: self::getIntValue($obj, "p95"),
            p99: self::getIntValue($obj, "p99"),
        );
    }

    private static function getIntValue(stdClass $obj, string $property): int
    {
        if (property_exists($obj, $property) && is_int($obj->$property)) {
            return $obj->$property;
        }

        throw new UnexpectedValueException("Expected integer $property in PerformanceTestResponseTimes.");
    }

    /**
     * @return array<string, int>
     */
    public function jsonSerialize(): array
    {
        return [
            "average" => $this->average,
            "p50" => $this->p50,
            "p90" => $this->p90,
            "p95" => $this->p95,
            "p99" => $this->p99,
        ];
    }
}

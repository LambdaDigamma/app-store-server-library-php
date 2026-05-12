<?php

namespace AppStoreServerLibrary\Models;

use JsonSerializable;
use stdClass;
use UnexpectedValueException;

/**
 * An object the API returns that describes the performance test results.
 *
 * https://developer.apple.com/documentation/retentionmessaging/performancetestresultresponse
 */
class PerformanceTestResultResponse implements JsonSerializable
{
    private readonly ?string $rawResult;

    /**
     * @var array<string, int>|null
     */
    private readonly ?array $rawFailures;

    /**
     * @param array<string, int>|null $failures
     */
    public function __construct(
        private readonly PerformanceTestConfig $config,
        private readonly string $target,
        PerformanceTestStatus|string|null $result,
        private readonly int $successRate,
        private readonly int $numPending,
        private readonly PerformanceTestResponseTimes $responseTimes,
        ?array $failures = null,
    ) {
        $this->rawResult = $result instanceof PerformanceTestStatus ? $result->value : $result;
        $this->rawFailures = $failures !== null ? self::parseFailures((object)$failures) : null;
    }

    /**
     * A PerformanceTestConfig object that enumerates the test parameters.
     *
     * https://developer.apple.com/documentation/retentionmessaging/performancetestconfig
     */
    public function getConfig(): PerformanceTestConfig
    {
        return $this->config;
    }

    /**
     * The target URL for the performance test.
     *
     * https://developer.apple.com/documentation/retentionmessaging/target
     */
    public function getTarget(): string
    {
        return $this->target;
    }

    /**
     * A PerformanceTestStatus object that describes the overall result of the test.
     *
     * https://developer.apple.com/documentation/retentionmessaging/performanceteststatus
     */
    public function getResult(): ?PerformanceTestStatus
    {
        return $this->rawResult !== null ? PerformanceTestStatus::tryFrom($this->rawResult) : null;
    }

    /**
     * The raw performance test result string.
     *
     * https://developer.apple.com/documentation/retentionmessaging/performanceteststatus
     */
    public function getRawResult(): ?string
    {
        return $this->rawResult;
    }

    /**
     * An integer that describes the success rate percentage of the performance test.
     *
     * https://developer.apple.com/documentation/retentionmessaging/successrate
     */
    public function getSuccessRate(): int
    {
        return $this->successRate;
    }

    /**
     * An integer that describes the number of pending requests in the performance test.
     *
     * https://developer.apple.com/documentation/retentionmessaging/numpending
     */
    public function getNumPending(): int
    {
        return $this->numPending;
    }

    /**
     * A PerformanceTestResponseTimes object that enumerates the response times measured during the test.
     *
     * https://developer.apple.com/documentation/retentionmessaging/performancetestresponsetimes
     */
    public function getResponseTimes(): PerformanceTestResponseTimes
    {
        return $this->responseTimes;
    }

    /**
     * A map of known server-to-server notification failure reasons and counts that represent the number of failures
     * during a performance test. Unknown raw failure reasons are omitted from this projection.
     *
     * https://developer.apple.com/documentation/retentionmessaging/failures
     *
     * @return array<string, int>|null
     */
    public function getFailures(): ?array
    {
        if ($this->rawFailures === null) {
            return null;
        }

        $result = [];
        foreach ($this->rawFailures as $key => $value) {
            if (SendAttemptResult::tryFrom($key) !== null) {
                $result[$key] = $value;
            }
        }

        return $result;
    }

    /**
     * The raw map of failure reason strings and counts, including unknown failure reasons.
     *
     * https://developer.apple.com/documentation/retentionmessaging/failures
     *
     * @return array<string, int>|null
     */
    public function getRawFailures(): ?array
    {
        return $this->rawFailures;
    }

    public static function fromObject(stdClass $obj): PerformanceTestResultResponse
    {
        return self::fromRaw(
            config: self::parseConfig($obj),
            target: self::getStringValue($obj, "target"),
            rawResult: self::getOptionalStringValue($obj, "result"),
            successRate: self::getIntValue($obj, "successRate"),
            numPending: self::getIntValue($obj, "numPending"),
            responseTimes: self::parseResponseTimes($obj),
            rawFailures: self::getFailuresValue($obj),
        );
    }

    /**
     * @param array<string, int>|null $rawFailures
     */
    public static function fromRaw(
        PerformanceTestConfig $config,
        string $target,
        ?string $rawResult,
        int $successRate,
        int $numPending,
        PerformanceTestResponseTimes $responseTimes,
        ?array $rawFailures = null,
    ): PerformanceTestResultResponse {
        return new PerformanceTestResultResponse(
            config: $config,
            target: $target,
            result: $rawResult,
            successRate: $successRate,
            numPending: $numPending,
            responseTimes: $responseTimes,
            failures: $rawFailures,
        );
    }

    private static function parseConfig(stdClass $obj): PerformanceTestConfig
    {
        if (property_exists($obj, "config") && ($obj->config instanceof stdClass || is_array($obj->config))) {
            return PerformanceTestConfig::fromObject((object)$obj->config);
        }

        throw new UnexpectedValueException("Expected config in PerformanceTestResultResponse.");
    }

    private static function getStringValue(stdClass $obj, string $property): string
    {
        if (property_exists($obj, $property) && is_string($obj->$property)) {
            return $obj->$property;
        }

        throw new UnexpectedValueException("Expected string $property in PerformanceTestResultResponse.");
    }

    private static function getOptionalStringValue(stdClass $obj, string $property): ?string
    {
        if (!property_exists($obj, $property) || $obj->$property === null) {
            return null;
        }

        if (is_string($obj->$property)) {
            return $obj->$property;
        }

        throw new UnexpectedValueException("Expected string $property in PerformanceTestResultResponse.");
    }

    private static function getIntValue(stdClass $obj, string $property): int
    {
        if (property_exists($obj, $property) && is_int($obj->$property)) {
            return $obj->$property;
        }

        throw new UnexpectedValueException("Expected integer $property in PerformanceTestResultResponse.");
    }

    private static function parseResponseTimes(stdClass $obj): PerformanceTestResponseTimes
    {
        if (property_exists($obj, "responseTimes")
            && ($obj->responseTimes instanceof stdClass || is_array($obj->responseTimes))
        ) {
            return PerformanceTestResponseTimes::fromObject((object)$obj->responseTimes);
        }

        throw new UnexpectedValueException("Expected responseTimes in PerformanceTestResultResponse.");
    }

    /**
     * @return array<string, int>|null
     */
    private static function getFailuresValue(stdClass $obj): ?array
    {
        if (!property_exists($obj, "failures") || $obj->failures === null) {
            return null;
        }

        if (property_exists($obj, "failures") && ($obj->failures instanceof stdClass || is_array($obj->failures))) {
            return self::parseFailures((object)$obj->failures);
        }

        throw new UnexpectedValueException("Expected failures in PerformanceTestResultResponse.");
    }

    /**
     * @return array<string, int>
     */
    private static function parseFailures(stdClass $failures): array
    {
        $result = [];
        foreach ((array)$failures as $key => $value) {
            if (!is_int($value)) {
                throw new UnexpectedValueException("Expected integer failures[$key] in PerformanceTestResultResponse.");
            }

            $result[(string)$key] = $value;
        }

        return $result;
    }

    /**
     * @return array<string, array<string, int>|int|string|null>
     */
    public function jsonSerialize(): array
    {
        $array = [
            "config" => $this->config->jsonSerialize(),
            "target" => $this->target,
            "result" => $this->rawResult,
            "successRate" => $this->successRate,
            "numPending" => $this->numPending,
            "responseTimes" => $this->responseTimes->jsonSerialize(),
            "failures" => $this->rawFailures,
        ];

        if ($array["failures"] === null) {
            unset($array["failures"]);
        }
        if ($array["result"] === null) {
            unset($array["result"]);
        }

        return $array;
    }
}

<?php

namespace AppStoreServerLibrary\Tests;

use AppStoreServerLibrary\Models\PerformanceTestConfig;
use AppStoreServerLibrary\Models\PerformanceTestRequest;
use AppStoreServerLibrary\Models\PerformanceTestResponse;
use AppStoreServerLibrary\Models\PerformanceTestResponseTimes;
use AppStoreServerLibrary\Models\PerformanceTestResultResponse;
use AppStoreServerLibrary\Models\PerformanceTestStatus;
use PHPUnit\Framework\TestCase;
use UnexpectedValueException;

class PerformanceTestModelTest extends TestCase
{
    public function testPerformanceTestRequestSerializesOriginalTransactionId(): void
    {
        $request = new PerformanceTestRequest(originalTransactionId: "70000500092808");

        self::assertEquals(
            ["originalTransactionId" => "70000500092808"],
            $request->jsonSerialize()
        );
    }

    public function testPerformanceTestResponseSerializesNestedConfig(): void
    {
        $response = new PerformanceTestResponse(
            config: new PerformanceTestConfig(
                maxConcurrentRequests: 10,
                totalRequests: 100,
                totalDuration: 60000,
                responseTimeThreshold: 500,
                successRateThreshold: 95,
            ),
            requestId: "c4b87a1d-2e3f-4a5b-9c6d-7e8f9a0b1c2d",
        );

        self::assertEquals([
            "config" => [
                "maxConcurrentRequests" => 10,
                "totalRequests" => 100,
                "totalDuration" => 60000,
                "responseTimeThreshold" => 500,
                "successRateThreshold" => 95,
            ],
            "requestId" => "c4b87a1d-2e3f-4a5b-9c6d-7e8f9a0b1c2d",
        ], $response->jsonSerialize());
    }

    public function testPerformanceTestResultSerializesUsingAppleKeys(): void
    {
        $response = new PerformanceTestResultResponse(
            config: new PerformanceTestConfig(
                maxConcurrentRequests: 10,
                totalRequests: 100,
                totalDuration: 60000,
                responseTimeThreshold: 500,
                successRateThreshold: 95,
            ),
            target: "https://example.com/retention",
            result: "PARTIAL_PASS",
            successRate: 98,
            numPending: 0,
            responseTimes: new PerformanceTestResponseTimes(
                average: 120,
                p50: 100,
                p90: 200,
                p95: 250,
                p99: 400,
            ),
            failures: ["TIMED_OUT" => 1],
        );

        self::assertEquals([
            "config" => [
                "maxConcurrentRequests" => 10,
                "totalRequests" => 100,
                "totalDuration" => 60000,
                "responseTimeThreshold" => 500,
                "successRateThreshold" => 95,
            ],
            "target" => "https://example.com/retention",
            "result" => "PARTIAL_PASS",
            "successRate" => 98,
            "numPending" => 0,
            "responseTimes" => [
                "average" => 120,
                "p50" => 100,
                "p90" => 200,
                "p95" => 250,
                "p99" => 400,
            ],
            "failures" => ["TIMED_OUT" => 1],
        ], $response->jsonSerialize());
    }

    public function testPerformanceTestResultOmitsNullFailuresWhenSerializing(): void
    {
        $response = new PerformanceTestResultResponse(
            config: new PerformanceTestConfig(
                maxConcurrentRequests: 10,
                totalRequests: 100,
                totalDuration: 60000,
                responseTimeThreshold: 500,
                successRateThreshold: 95,
            ),
            target: "https://example.com/retention",
            result: PerformanceTestStatus::PASS,
            successRate: 98,
            numPending: 0,
            responseTimes: new PerformanceTestResponseTimes(
                average: 120,
                p50: 100,
                p90: 200,
                p95: 250,
                p99: 400,
            ),
        );

        self::assertArrayNotHasKey("failures", $response->jsonSerialize());
    }

    public function testPerformanceTestResultOmitsNullResultWhenSerializing(): void
    {
        $response = new PerformanceTestResultResponse(
            config: new PerformanceTestConfig(
                maxConcurrentRequests: 10,
                totalRequests: 100,
                totalDuration: 60000,
                responseTimeThreshold: 500,
                successRateThreshold: 95,
            ),
            target: "https://example.com/retention",
            result: null,
            successRate: 98,
            numPending: 0,
            responseTimes: new PerformanceTestResponseTimes(
                average: 120,
                p50: 100,
                p90: 200,
                p95: 250,
                p99: 400,
            ),
        );

        self::assertArrayNotHasKey("result", $response->jsonSerialize());
    }

    public function testPerformanceTestResultConstructorAcceptsNamedResult(): void
    {
        $response = new PerformanceTestResultResponse(
            config: new PerformanceTestConfig(
                maxConcurrentRequests: 10,
                totalRequests: 100,
                totalDuration: 60000,
                responseTimeThreshold: 500,
                successRateThreshold: 95,
            ),
            target: "https://example.com/retention",
            result: PerformanceTestStatus::PASS,
            successRate: 98,
            numPending: 0,
            responseTimes: new PerformanceTestResponseTimes(
                average: 120,
                p50: 100,
                p90: 200,
                p95: 250,
                p99: 400,
            ),
            failures: ["TIMED_OUT" => 1],
        );

        self::assertEquals(PerformanceTestStatus::PASS, $response->getResult());
        self::assertEquals("PASS", $response->getRawResult());
    }

    public function testPerformanceTestResultCanBeConstructedFromRawValues(): void
    {
        $response = PerformanceTestResultResponse::fromRaw(
            config: new PerformanceTestConfig(
                maxConcurrentRequests: 10,
                totalRequests: 100,
                totalDuration: 60000,
                responseTimeThreshold: 500,
                successRateThreshold: 95,
            ),
            target: "https://example.com/retention",
            rawResult: "PARTIAL_PASS",
            successRate: 98,
            numPending: 0,
            responseTimes: new PerformanceTestResponseTimes(
                average: 120,
                p50: 100,
                p90: 200,
                p95: 250,
                p99: 400,
            ),
            rawFailures: [
                "TIMED_OUT" => 1,
                "CUSTOM_FAILURE" => 2,
            ],
        );

        self::assertNull($response->getResult());
        self::assertEquals("PARTIAL_PASS", $response->getRawResult());
        self::assertEquals(["TIMED_OUT" => 1], $response->getFailures());
        self::assertEquals([
            "TIMED_OUT" => 1,
            "CUSTOM_FAILURE" => 2,
        ], $response->getRawFailures());
    }

    public function testPerformanceTestResultPreservesUnknownRawResult(): void
    {
        $response = PerformanceTestResultResponse::fromObject((object)[
            "config" => [
                "maxConcurrentRequests" => 10,
                "totalRequests" => 100,
                "totalDuration" => 60000,
                "responseTimeThreshold" => 500,
                "successRateThreshold" => 95,
            ],
            "target" => "https://example.com/retention",
            "result" => "PARTIAL_PASS",
            "successRate" => 98,
            "numPending" => 0,
            "responseTimes" => [
                "average" => 120,
                "p50" => 100,
                "p90" => 200,
                "p95" => 250,
                "p99" => 400,
            ],
            "failures" => [
                "TIMED_OUT" => 1,
            ],
        ]);

        self::assertNull($response->getResult());
        self::assertEquals("PARTIAL_PASS", $response->getRawResult());
    }

    public function testPerformanceTestResultParsesKnownResult(): void
    {
        $response = PerformanceTestResultResponse::fromObject((object)[
            "config" => [
                "maxConcurrentRequests" => 10,
                "totalRequests" => 100,
                "totalDuration" => 60000,
                "responseTimeThreshold" => 500,
                "successRateThreshold" => 95,
            ],
            "target" => "https://example.com/retention",
            "result" => "PASS",
            "successRate" => 98,
            "numPending" => 0,
            "responseTimes" => [
                "average" => 120,
                "p50" => 100,
                "p90" => 200,
                "p95" => 250,
                "p99" => 400,
            ],
            "failures" => [
                "TIMED_OUT" => 1,
            ],
        ]);

        self::assertEquals(PerformanceTestStatus::PASS, $response->getResult());
        self::assertEquals("PASS", $response->getRawResult());
    }

    public function testPerformanceTestFailuresFilterUnknownKeysAndRawFailuresPreserveThem(): void
    {
        $response = PerformanceTestResultResponse::fromObject((object)[
            "config" => [
                "maxConcurrentRequests" => 10,
                "totalRequests" => 100,
                "totalDuration" => 60000,
                "responseTimeThreshold" => 500,
                "successRateThreshold" => 95,
            ],
            "target" => "https://example.com/retention",
            "result" => "PASS",
            "successRate" => 98,
            "numPending" => 0,
            "responseTimes" => [
                "average" => 120,
                "p50" => 100,
                "p90" => 200,
                "p95" => 250,
                "p99" => 400,
            ],
            "failures" => [
                "TIMED_OUT" => 1,
                "CUSTOM_FAILURE" => 2,
            ],
        ]);

        self::assertEquals([
            "TIMED_OUT" => 1,
        ], $response->getFailures());
        self::assertEquals([
            "TIMED_OUT" => 1,
            "CUSTOM_FAILURE" => 2,
        ], $response->getRawFailures());
    }

    public function testPerformanceTestConfigRejectsMissingRequiredField(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage("Expected integer totalRequests in PerformanceTestConfig.");

        PerformanceTestConfig::fromObject((object)[
            "maxConcurrentRequests" => 10,
            "totalDuration" => 60000,
            "responseTimeThreshold" => 500,
            "successRateThreshold" => 95,
        ]);
    }

    public function testPerformanceTestConfigRejectsDecimalRequiredField(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage("Expected integer totalRequests in PerformanceTestConfig.");

        PerformanceTestConfig::fromObject((object)[
            "maxConcurrentRequests" => 10,
            "totalRequests" => 100.5,
            "totalDuration" => 60000,
            "responseTimeThreshold" => 500,
            "successRateThreshold" => 95,
        ]);
    }

    public function testPerformanceTestResponseRejectsMissingRequiredField(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage("Expected string requestId in PerformanceTestResponse.");

        PerformanceTestResponse::fromObject((object)[
            "config" => [
                "maxConcurrentRequests" => 10,
                "totalRequests" => 100,
                "totalDuration" => 60000,
                "responseTimeThreshold" => 500,
                "successRateThreshold" => 95,
            ],
        ]);
    }

    public function testPerformanceTestResponseTimesRejectsMissingRequiredField(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage("Expected integer p99 in PerformanceTestResponseTimes.");

        PerformanceTestResponseTimes::fromObject((object)[
            "average" => 120,
            "p50" => 100,
            "p90" => 200,
            "p95" => 250,
        ]);
    }

    public function testPerformanceTestResponseTimesRejectsDecimalRequiredField(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage("Expected integer p99 in PerformanceTestResponseTimes.");

        PerformanceTestResponseTimes::fromObject((object)[
            "average" => 120,
            "p50" => 100,
            "p90" => 200,
            "p95" => 250,
            "p99" => 400.5,
        ]);
    }

    public function testPerformanceTestResultAllowsMissingResult(): void
    {
        $response = PerformanceTestResultResponse::fromObject((object)[
            "config" => [
                "maxConcurrentRequests" => 10,
                "totalRequests" => 100,
                "totalDuration" => 60000,
                "responseTimeThreshold" => 500,
                "successRateThreshold" => 95,
            ],
            "target" => "https://example.com/retention",
            "successRate" => 98,
            "numPending" => 0,
            "responseTimes" => [
                "average" => 120,
                "p50" => 100,
                "p90" => 200,
                "p95" => 250,
                "p99" => 400,
            ],
        ]);

        self::assertNull($response->getResult());
        self::assertNull($response->getRawResult());
    }

    public function testPerformanceTestResultAllowsMissingFailures(): void
    {
        $response = PerformanceTestResultResponse::fromObject((object)[
            "config" => [
                "maxConcurrentRequests" => 10,
                "totalRequests" => 100,
                "totalDuration" => 60000,
                "responseTimeThreshold" => 500,
                "successRateThreshold" => 95,
            ],
            "target" => "https://example.com/retention",
            "result" => "PASS",
            "successRate" => 98,
            "numPending" => 0,
            "responseTimes" => [
                "average" => 120,
                "p50" => 100,
                "p90" => 200,
                "p95" => 250,
                "p99" => 400,
            ],
        ]);

        self::assertNull($response->getFailures());
    }

    public function testPerformanceTestResultRejectsDecimalCounter(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage("Expected integer successRate in PerformanceTestResultResponse.");

        PerformanceTestResultResponse::fromObject((object)[
            "config" => [
                "maxConcurrentRequests" => 10,
                "totalRequests" => 100,
                "totalDuration" => 60000,
                "responseTimeThreshold" => 500,
                "successRateThreshold" => 95,
            ],
            "target" => "https://example.com/retention",
            "result" => "PASS",
            "successRate" => 98.5,
            "numPending" => 0,
            "responseTimes" => [
                "average" => 120,
                "p50" => 100,
                "p90" => 200,
                "p95" => 250,
                "p99" => 400,
            ],
            "failures" => [
                "TIMED_OUT" => 1,
            ],
        ]);
    }

    public function testPerformanceTestResultRejectsInvalidFailureCount(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage("Expected integer failures[TIMED_OUT] in PerformanceTestResultResponse.");

        PerformanceTestResultResponse::fromObject((object)[
            "config" => [
                "maxConcurrentRequests" => 10,
                "totalRequests" => 100,
                "totalDuration" => 60000,
                "responseTimeThreshold" => 500,
                "successRateThreshold" => 95,
            ],
            "target" => "https://example.com/retention",
            "result" => "PASS",
            "successRate" => 98,
            "numPending" => 0,
            "responseTimes" => [
                "average" => 120,
                "p50" => 100,
                "p90" => 200,
                "p95" => 250,
                "p99" => 400,
            ],
            "failures" => [
                "TIMED_OUT" => 1.5,
            ],
        ]);
    }

    public function testPerformanceTestResultRejectsInvalidFailuresShape(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage("Expected failures in PerformanceTestResultResponse.");

        PerformanceTestResultResponse::fromObject((object)[
            "config" => [
                "maxConcurrentRequests" => 10,
                "totalRequests" => 100,
                "totalDuration" => 60000,
                "responseTimeThreshold" => 500,
                "successRateThreshold" => 95,
            ],
            "target" => "https://example.com/retention",
            "result" => "PASS",
            "successRate" => 98,
            "numPending" => 0,
            "responseTimes" => [
                "average" => 120,
                "p50" => 100,
                "p90" => 200,
                "p95" => 250,
                "p99" => 400,
            ],
            "failures" => "TIMED_OUT",
        ]);
    }
}

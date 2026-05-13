<?php

namespace AppStoreServerLibrary\Models;

use JsonSerializable;

/**
 * The request body for uploading a message, which includes the message text and an optional image reference and
 * bullet points.
 *
 * https://developer.apple.com/documentation/retentionmessaging/uploadmessagerequestbody
 */
class UploadMessageRequestBody implements JsonSerializable
{
    private readonly ?string $rawHeaderPosition;

    /**
     * @var BulletPoint[]|null
     */
    private readonly ?array $bulletPoints;

    /**
     * @param BulletPoint[]|null $bulletPoints
     */
    public function __construct(
        private readonly string $header,
        private readonly string $body,
        private readonly ?UploadMessageImage $image = null,
        HeaderPosition|string|null $headerPosition = null,
        ?array $bulletPoints = null,
    ) {
        $this->rawHeaderPosition = $headerPosition instanceof HeaderPosition ? $headerPosition->value : $headerPosition;
        $this->bulletPoints = $bulletPoints;
    }

    /**
     * The header text of the retention message that the system displays to customers.
     *
     * https://developer.apple.com/documentation/retentionmessaging/header
     */
    public function getHeader(): string
    {
        return $this->header;
    }

    /**
     * The body text of the retention message that the system displays to customers.
     *
     * https://developer.apple.com/documentation/retentionmessaging/body
     */
    public function getBody(): string
    {
        return $this->body;
    }

    /**
     * The optional image identifier and its alternative text to appear as part of a text-based message with an image.
     *
     * https://developer.apple.com/documentation/retentionmessaging/uploadmessageimage
     */
    public function getImage(): ?UploadMessageImage
    {
        return $this->image;
    }

    /**
     * The position of header text, which defaults to placing header text above the body.
     *
     * https://developer.apple.com/documentation/retentionmessaging/headerposition
     */
    public function getHeaderPosition(): ?HeaderPosition
    {
        return $this->rawHeaderPosition !== null ? HeaderPosition::tryFrom($this->rawHeaderPosition) : null;
    }

    /**
     * See getHeaderPosition().
     */
    public function getRawHeaderPosition(): ?string
    {
        return $this->rawHeaderPosition;
    }

    /**
     * An optional array of bullet points.
     *
     * https://developer.apple.com/documentation/retentionmessaging/bulletpoints
     *
     * @return BulletPoint[]|null
     */
    public function getBulletPoints(): ?array
    {
        return $this->bulletPoints;
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        $array = [
            "header" => $this->header,
            "body" => $this->body,
        ];

        if ($this->image !== null) {
            $array["image"] = $this->image->jsonSerialize();
        }

        if ($this->rawHeaderPosition !== null) {
            $array["headerPosition"] = $this->rawHeaderPosition;
        }

        if ($this->bulletPoints !== null) {
            $array["bulletPoints"] = array_map(
                fn (BulletPoint $bulletPoint): array => $bulletPoint->jsonSerialize(),
                $this->bulletPoints
            );
        }

        return $array;
    }
}

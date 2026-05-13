<?php

namespace AppStoreServerLibrary\Models;

use stdClass;

/**
 * An image identifier and state information for an image.
 *
 * https://developer.apple.com/documentation/retentionmessaging/getimagelistresponseitem
 */
class GetImageListResponseItem
{
    private readonly ?ImageState $imageState;
    private readonly ?string $rawImageSize;

    public function __construct(
        private readonly ?string $imageIdentifier,
        ?ImageState $imageState,
        ImageSize|string|null $imageSize = null,
    ) {
        $this->imageState = $imageState;
        $this->rawImageSize = $imageSize instanceof ImageSize ? $imageSize->value : $imageSize;
    }

    /**
     * The identifier of the image.
     *
     * https://developer.apple.com/documentation/retentionmessaging/imageidentifier
     */
    public function getImageIdentifier(): ?string
    {
        return $this->imageIdentifier;
    }

    /**
     * The current state of the image.
     *
     * https://developer.apple.com/documentation/retentionmessaging/imagestate
     */
    public function getImageState(): ?ImageState
    {
        return $this->imageState;
    }

    /**
     * The size of the image.
     *
     * https://developer.apple.com/documentation/retentionmessaging/imagesize
     */
    public function getImageSize(): ?ImageSize
    {
        return $this->rawImageSize !== null ? ImageSize::tryFrom($this->rawImageSize) : null;
    }

    /**
     * See getImageSize().
     */
    public function getRawImageSize(): ?string
    {
        return $this->rawImageSize;
    }

    public static function fromObject(stdClass $obj): GetImageListResponseItem
    {
        return new GetImageListResponseItem(
            imageIdentifier: property_exists($obj, "imageIdentifier") && is_string($obj->imageIdentifier)
                ? $obj->imageIdentifier : null,
            imageState: property_exists($obj, "imageState") && is_string($obj->imageState)
                ? ImageState::tryFrom($obj->imageState) : null,
            imageSize: property_exists($obj, "imageSize") && is_string($obj->imageSize)
                ? $obj->imageSize : null,
        );
    }
}

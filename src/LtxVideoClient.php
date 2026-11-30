<?php

declare(strict_types=1);

namespace RunApi\LtxVideo;

use RunApi\Core\BaseClient;
use RunApi\Core\ClientOptions;
use RunApi\LtxVideo\Resources\AudioToVideo;
use RunApi\LtxVideo\Resources\ImageToVideo;
use RunApi\LtxVideo\Resources\TextToVideo;

/**
 * LTX Video RunAPI PHP client.
 *
 * The client exposes typed model resources plus the universal `files` and
 * `account` resources.
 */
final class LtxVideoClient extends BaseClient
{
    /** Text to video operations for LTX Video. */
    public readonly TextToVideo $textToVideo;
    /** Image to video operations for LTX Video. */
    public readonly ImageToVideo $imageToVideo;
    /** Audio to video operations for LTX Video. */
    public readonly AudioToVideo $audioToVideo;

    /** Create a LTX Video client with optional API key, base URL, and transport overrides. */
    public function __construct(ClientOptions $options = new ClientOptions())
    {
        parent::__construct($options);
        $this->textToVideo = TextToVideo::fromHttp($this->http);
        $this->imageToVideo = ImageToVideo::fromHttp($this->http);
        $this->audioToVideo = AudioToVideo::fromHttp($this->http);
    }
}

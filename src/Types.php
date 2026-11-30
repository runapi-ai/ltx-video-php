<?php

declare(strict_types=1);

namespace RunApi\LtxVideo;

final class Types
{
    /**
     * Allowed model slugs for text to video requests.
     *
     * @var list<string>
     */
    public const TEXT_TO_VIDEO_MODELS = ['ltx-2.5-fast-text-to-video', 'ltx-2.5-pro-text-to-video'];

    /**
     * Allowed model slugs for image to video requests.
     *
     * @var list<string>
     */
    public const IMAGE_TO_VIDEO_MODELS = ['ltx-2.5-fast-image-to-video', 'ltx-2.5-pro-image-to-video'];

    /**
     * Allowed model slugs for audio to video requests.
     *
     * @var list<string>
     */
    public const AUDIO_TO_VIDEO_MODELS = ['ltx-2.5-fast-audio-to-video'];

    private function __construct()
    {
    }
}

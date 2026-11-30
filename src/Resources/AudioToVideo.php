<?php

declare(strict_types=1);

namespace RunApi\LtxVideo\Resources;

use RunApi\Core\Http\HttpClient;
use RunApi\Core\Models\TaskCreateResponse;
use RunApi\Core\RequestOptions;
use RunApi\Core\Resources\TypedConfiguredResource;
use RunApi\LtxVideo\Models\CompletedVideoTaskResponse;
use RunApi\LtxVideo\Models\VideoTaskResponse;

/** Audio to video operations for LTX Video. */
readonly class AudioToVideo extends TypedConfiguredResource
{
    /**
     * Create a audio to video task and return immediately with a task id.
     *
     * @param array{
     *   model: string,
     *   prompt: string,
     *   source_audio_url: string,
     *   callback_url?: string,
     *   duration_seconds?: float|int,
     *   fps?: int,
     *   output_resolution?: string,
     *   seed?: int,
     *   source_image_url?: string
     * } $params
     */
    public function create(array $params, ?RequestOptions $options = null): TaskCreateResponse
    {
        return parent::create($params, $options);
    }

    /** Fetch the current status of a audio to video task. */
    public function get(string $id, ?RequestOptions $options = null): VideoTaskResponse
    {
        $response = parent::get($id, $options);

        /** @var VideoTaskResponse $response */
        return $response;
    }

    /**
     * Create a audio to video task and poll until it completes.
     *
     * @param array{
     *   model: string,
     *   prompt: string,
     *   source_audio_url: string,
     *   callback_url?: string,
     *   duration_seconds?: float|int,
     *   fps?: int,
     *   output_resolution?: string,
     *   seed?: int,
     *   source_image_url?: string
     * } $params
     */
    public function run(array $params, ?RequestOptions $options = null): CompletedVideoTaskResponse
    {
        $response = parent::run($params, $options);

        /** @var CompletedVideoTaskResponse $response */
        return $response;
    }

    /** Create the resource using the shared RunAPI HTTP transport. */
    public static function fromHttp(HttpClient $http): self
    {
        return new self(
            $http,
            '/api/v1/ltx_video/audio_to_video',
            VideoTaskResponse::class,
            CompletedVideoTaskResponse::class,
            'audio-to-video',
            VideoTaskResponse::class,
            CompletedVideoTaskResponse::class,
        );
    }
}

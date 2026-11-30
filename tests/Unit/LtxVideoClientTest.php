<?php

declare(strict_types=1);

namespace RunApi\LtxVideo\Tests\Unit;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use RunApi\Core\ClientOptions;
use RunApi\Core\Errors\ValidationException;
use RunApi\Core\Resources\Pricing;
use RunApi\Core\Tests\Fixtures\QueueHttpClient;
use RunApi\LtxVideo\LtxVideoClient;
use RunApi\LtxVideo\Models\CompletedVideoTaskResponse;
use RunApi\LtxVideo\Resources\AudioToVideo;
use RunApi\LtxVideo\Resources\ImageToVideo;
use RunApi\LtxVideo\Resources\TextToVideo;

final class LtxVideoClientTest extends TestCase
{
    public function testExposesTypedResources(): void
    {
        $client = new LtxVideoClient(new ClientOptions(apiKey: 'k', httpClient: new QueueHttpClient([]), maxRetries: 0));

        self::assertInstanceOf(TextToVideo::class, $client->textToVideo);
        self::assertInstanceOf(ImageToVideo::class, $client->imageToVideo);
        self::assertInstanceOf(AudioToVideo::class, $client->audioToVideo);
        self::assertInstanceOf(Pricing::class, $client->pricing);
    }

    public function testCreatePostsCompactedBodyToCorrectPath(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_1"}'),
        ]);
        $client = new LtxVideoClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $task = $client->textToVideo->create([
            'model' => 'ltx-2.5-fast-text-to-video',
            'prompt' => 'A product render',
            'output_resolution' => '720p',
            'duration_seconds' => 6,
            'fps' => 24,
            'seed' => 1,
            'aspect_ratio' => '16:9',
            'callback_url' => '',
        ]);

        $body = json_decode((string) $transport->requests[0]->getBody(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame('task_1', $task->id);
        self::assertSame('/api/v1/ltx_video/text_to_video', $transport->requests[0]->getUri()->getPath());
        self::assertSame('ltx-2.5-fast-text-to-video', $body['model']);
        self::assertArrayNotHasKey('callback_url', $body);
        self::assertSame(1, $body['seed']);
    }

    public function testRunReturnsTypedCompletedResponseAndPreservesUnknownFields(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_1"}'),
            new Response(200, [], '{"id":"task_1","status":"completed","videos":[{"url":"https://file.runapi.ai/result"}],"generation_stage":"all_audios_ready","extra_field":"kept"}'),
        ]);
        $client = new LtxVideoClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $result = $client->textToVideo->run([
            'model' => 'ltx-2.5-fast-text-to-video',
            'prompt' => 'A product render',
            'output_resolution' => '720p',
            'duration_seconds' => 6,
            'fps' => 24,
            'seed' => 1,
            'aspect_ratio' => '16:9',
        ]);

        self::assertInstanceOf(CompletedVideoTaskResponse::class, $result);
        self::assertSame('https://file.runapi.ai/result', $result->videos[0]->url);
        self::assertSame('kept', $result->toArray()['extra_field']);
        self::assertSame('/api/v1/ltx_video/text_to_video/task_1', $transport->requests[1]->getUri()->getPath());
    }

    public function testCompletedResponseRequiresResultFiles(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_1"}'),
            new Response(200, [], '{"id":"task_1","status":"completed"}'),
        ]);
        $client = new LtxVideoClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('videos is required');

        $client->textToVideo->run([
            'model' => 'ltx-2.5-fast-text-to-video',
            'prompt' => 'A product render',
            'output_resolution' => '720p',
            'duration_seconds' => 6,
            'fps' => 24,
            'seed' => 1,
            'aspect_ratio' => '16:9',
        ]);
    }

    public function testSecondaryResourceUsesItsOwnPath(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_2"}'),
        ]);
        $client = new LtxVideoClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $client->imageToVideo->create([
            'model' => 'ltx-2.5-fast-image-to-video',
            'prompt' => 'A product render',
            'output_resolution' => '720p',
            'duration_seconds' => 6,
            'fps' => 24,
            'seed' => 1,
            'source_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
        ]);

        self::assertSame('/api/v1/ltx_video/image_to_video', $transport->requests[0]->getUri()->getPath());
    }
}

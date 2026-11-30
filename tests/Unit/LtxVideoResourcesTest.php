<?php

declare(strict_types=1);

namespace RunApi\LtxVideo\Tests\Unit;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use RunApi\Core\ClientOptions;
use RunApi\Core\Tests\Fixtures\QueueHttpClient;
use RunApi\LtxVideo\LtxVideoClient;

final class LtxVideoResourcesTest extends TestCase
{
    public function testAllResourcePathsAndFramesPreserveFractionalAudioDuration(): void
    {
        foreach (['textToVideo' => 'text_to_video', 'imageToVideo' => 'image_to_video', 'audioToVideo' => 'audio_to_video'] as $property => $endpoint) {
            $completed = '{"id":"task_1","status":"completed","videos":[{"url":"https://file.runapi.ai/result.mp4"}],"first_frame_image_url":"https://file.runapi.ai/first.jpg","last_frame_image_url":"https://file.runapi.ai/last.jpg"}';
            $transport = new QueueHttpClient([
                new Response(200, [], '{"id":"task_1"}'),
                new Response(200, [], $completed),
                new Response(200, [], '{"id":"task_1"}'),
                new Response(200, [], $completed),
            ]);
            $client = new LtxVideoClient(new ClientOptions(apiKey: 'test', httpClient: $transport, maxRetries: 0));
            $resource = $client->{$property};
            $params = ['model' => 'ltx-2.5-fast-' . str_replace('_', '-', $endpoint), 'prompt' => 'A river at dawn'];
            if ($property === 'imageToVideo') {
                $params['source_image_url'] = 'https://cdn.runapi.ai/public/samples/image.jpg';
            }
            if ($property === 'audioToVideo') {
                $params['source_audio_url'] = 'https://cdn.runapi.ai/public/samples/voice.mp3';
                $params['duration_seconds'] = 2.01;
            }

            self::assertSame('task_1', $resource->create($params)->id);
            $result = $resource->get('task_1');
            self::assertSame('https://file.runapi.ai/first.jpg', $result->firstFrameImageUrl);
            self::assertSame('https://file.runapi.ai/last.jpg', $result->lastFrameImageUrl);
            self::assertSame('https://file.runapi.ai/result.mp4', $resource->run($params)->videos[0]->url);
            self::assertSame('POST', $transport->requests[0]->getMethod());
            self::assertSame('/api/v1/ltx_video/' . $endpoint, $transport->requests[0]->getUri()->getPath());
            self::assertSame('GET', $transport->requests[1]->getMethod());
            self::assertSame('/api/v1/ltx_video/' . $endpoint . '/task_1', $transport->requests[1]->getUri()->getPath());
            if ($property === 'audioToVideo') {
                $body = json_decode((string) $transport->requests[0]->getBody(), true, flags: JSON_THROW_ON_ERROR);
                self::assertSame(2.01, $body['duration_seconds']);
            }
        }
    }
}

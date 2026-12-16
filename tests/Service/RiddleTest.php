<?php

namespace Riddle\Api\Tests\Service;

use PHPUnit\Framework\TestCase;
use Riddle\Api\Client;
use Riddle\Api\HTTPConnector;
use Riddle\Api\Service\Riddle;

class RiddleTest extends TestCase
{
    /**
     * @dataProvider provideEndpoints
     */
    public function testEndpoints(string $method, array $arguments, string $expectedEndpoint, array $expectedJson)
    {
        $connector = $this->createMock(HTTPConnector::class);
        $connector
            ->expects($this->once())
            ->method('getArrayContent')
            ->with($expectedEndpoint, [], $expectedJson, 'POST')
            ->willReturn(['UUID' => 'abc123']);
        $client = $this->createMock(Client::class);
        $client->method('getHTTPConnector')->willReturn($connector);

        $this->assertSame(['UUID' => 'abc123'], (new Riddle($client))->$method(...$arguments));
    }

    public static function provideEndpoints(): array
    {
        return [
            'publish' => ['publish', ['abc123'], 'riddle/publish/abc123', []],
            'unpublish' => ['unpublish', ['abc123'], 'riddle/unpublish/abc123', []],
            'rename' => ['rename', ['abc123', 'New title'], 'riddle/rename/abc123', ['title' => 'New title']],
        ];
    }
}

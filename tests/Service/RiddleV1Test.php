<?php

namespace Riddle\Api\Tests\Service;

use PHPUnit\Framework\TestCase;
use Riddle\Api\Client;
use Riddle\Api\HTTPConnector;
use Riddle\Api\Service\RiddleV1;

class RiddleV1Test extends TestCase
{
    /**
     * @dataProvider provideEndpoints
     */
    public function testEndpoints(string $method, array $arguments, string $connectorMethod, string $expectedEndpoint, array $expectedQuery)
    {
        $connector = $this->createMock(HTTPConnector::class);
        $connector
            ->expects($this->once())
            ->method($connectorMethod)
            ->with($expectedEndpoint, $this->callback(function (array $query) use ($expectedQuery) {
                return $expectedQuery === \array_filter($query, fn ($value) => null !== $value);
            }));
        $client = $this->createMock(Client::class);
        $client->method('getHTTPConnector')->willReturn($connector);

        (new RiddleV1($client))->$method(...$arguments);
    }

    public static function provideEndpoints(): array
    {
        return [
            'getRiddle' => ['getRiddle', [123], 'getArrayContent', 'riddle-v1/123', []],
            'getEmbedCode' => ['getEmbedCode', [123], 'getStringContent', 'riddle-v1/embed-code', ['riddleId' => 123]],
            'getLeadFields' => ['getLeadFields', [123], 'getArrayContent', 'riddle-v1/lead-fields', ['riddleId' => 123]],
            'list' => ['list', [], 'getArrayContent', 'riddle-v1/list', []],
            'list with filters' => ['list', [5, 'quiz', [1, 2]], 'getArrayContent', 'riddle-v1/list', ['teamId' => 5, 'type' => 'quiz', 'tagIds' => '[1,2]']],
        ];
    }
}

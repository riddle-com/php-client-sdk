<?php

namespace Riddle\Api\Tests\Service;

use PHPUnit\Framework\TestCase;
use Riddle\Api\Client;
use Riddle\Api\HTTPConnector;
use Riddle\Api\Service\Stats;

class StatsTest extends TestCase
{
    /**
     * @dataProvider provideNamespaces
     */
    public function testFetch_namespace(string $method, $entityId, string $expectedNamespace)
    {
        $connector = $this->createMock(HTTPConnector::class);
        $connector
            ->expects($this->once())
            ->method('getArrayContent')
            ->with('stats/fetch', [], [
                'namespace' => $expectedNamespace,
                'entityId' => $entityId,
                'dateFrom' => null,
                'dateTo' => null,
            ], 'POST');
        $client = $this->createMock(Client::class);
        $client->method('getHTTPConnector')->willReturn($connector);

        (new Stats($client))->$method($entityId);
    }

    public static function provideNamespaces(): array
    {
        return [
            'riddle' => ['fetchRiddleStats', 'abc123', 'rid'],
            'team' => ['fetchTeamStats', 1, 'team'],
            'user' => ['fetchUserStats', 2, 'user'],
        ];
    }
}

<?php

namespace Riddle\Api\Tests\Service;

use PHPUnit\Framework\TestCase;
use Riddle\Api\Client;
use Riddle\Api\HTTPConnector;
use Riddle\Api\Service\Ping;

class PingTest extends TestCase
{
    public function testPing()
    {
        $connector = $this->createMock(HTTPConnector::class);
        $connector->method('getStringContent')->with('ping')->willReturn('pong');
        $client = $this->createMock(Client::class);
        $client->method('getHTTPConnector')->willReturn($connector);

        $this->assertTrue((new Ping($client))->ping());
    }
}

<?php

namespace Riddle\Api\Tests;

use PHPUnit\Framework\TestCase;
use Riddle\Api\Client;
use Riddle\Api\Exception\ApiConnectionException;

class HTTPConnectorTest extends TestCase
{
    public function testGetArrayContent_connectionFailed()
    {
        $this->assertConnectionException(function (Client $client) {
            $client->getHTTPConnector()->getArrayContent('test');
        });
    }

    public function testGetStringContent_connectionFailed()
    {
        $this->assertConnectionException(function (Client $client) {
            $client->getHTTPConnector()->getStringContent('test');
        });
    }

    private function assertConnectionException(callable $request): void
    {
        $unreachableUrl = 'http://127.0.0.1:1';

        try {
            $request(new Client('test token', $unreachableUrl, $unreachableUrl));
        } catch (ApiConnectionException $exception) {
            $this->assertSame('test', $exception->getEndpoint());
            $this->assertSame(0, $exception->getHTTPCode());
            $this->assertSame(CURLE_COULDNT_CONNECT, $exception->getCurlErrorCode());

            return;
        }

        $this->fail('Expected an ApiConnectionException to be thrown.');
    }
}

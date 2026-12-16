<?php

namespace Riddle\Api\Tests\Service;

use PHPUnit\Framework\TestCase;
use Riddle\Api\Client;

class OauthTest extends TestCase
{
    public function testGetAuthUrl()
    {
        $authUrl = (new Client('test token'))->oauth()->getAuthUrl('https://example.com/callback', 'state123');

        $this->assertStringStartsWith('https://www.riddle.com/creator/v2/oauth/authorize?', $authUrl);
        $this->assertStringContainsString('redirect_uri=https%3A%2F%2Fexample.com%2Fcallback&state=state123', $authUrl);
    }
}

<?php

namespace Riddle\Api\Tests\Webhook;

use PHPUnit\Framework\TestCase;
use Riddle\Api\Exception\WebhookInvalidSignatureException;
use Riddle\Api\Webhook\Webhook;

class WebhookTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($_SERVER['HTTP_X_RIDDLE_SIGNATURE']);
    }

    public function testValidateSignature_valid()
    {
        $_SERVER['HTTP_X_RIDDLE_SIGNATURE'] = \hash_hmac('sha256', '{"a":1}', 'key');
        $this->expectNotToPerformAssertions();

        (new Webhook('key'))->validateSignature('{"a":1}');
    }

    public function testValidateSignature_invalid()
    {
        $_SERVER['HTTP_X_RIDDLE_SIGNATURE'] = \hash_hmac('sha256', '{"a":1}', 'other key');
        $this->expectException(WebhookInvalidSignatureException::class);

        (new Webhook('key'))->validateSignature('{"a":1}');
    }

    public function testValidateSignature_missing()
    {
        $this->expectException(WebhookInvalidSignatureException::class);

        (new Webhook('key'))->validateSignature('{"a":1}');
    }
}

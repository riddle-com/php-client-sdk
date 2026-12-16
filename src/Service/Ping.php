<?php

namespace Riddle\Api\Service;

require_once(__DIR__ . '/ApiService.php');

class Ping extends ApiService
{
    public function ping(): bool
    {
        // the API responds with the plain text 'pong' and not with a JSON
        return $this->client->getHTTPConnector()->getStringContent('ping') === 'pong';
    }
}
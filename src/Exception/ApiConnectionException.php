<?php

namespace Riddle\Api\Exception;

require_once(__DIR__ . '/ApiException.php');

/**
 * Thrown if no HTTP response was received at all, e.g. because of a DNS error, a refused connection or a timeout.
 * As there is no HTTP response the HTTP code is always 0; use getCurlErrorCode() to find out what went wrong.
 */
class ApiConnectionException extends ApiException
{
    private int $curlErrorCode;

    public function __construct(string $endpoint, int $curlErrorCode, string $curlErrorMessage)
    {
        $this->curlErrorCode = $curlErrorCode;
        $message = \sprintf('Connection failed: %s (cURL error %d, Endpoint: %s).', $curlErrorMessage, $curlErrorCode, $endpoint);

        parent::__construct($endpoint, 0, $message);
    }

    public function getCurlErrorCode(): int
    {
        return $this->curlErrorCode;
    }
}

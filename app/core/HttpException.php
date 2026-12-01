<?php
/** Thrown when we want to stop and show an error page (403, 404, 405 ...). */
class HttpException extends Exception
{
    public function __construct(int $statusCode, string $message = '')
    {
        parent::__construct($message, $statusCode);
    }
}

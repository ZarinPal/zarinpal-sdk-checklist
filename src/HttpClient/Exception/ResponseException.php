<?php

namespace ZarinPal\Sdk\HttpClient\Exception;

use Exception;
use Throwable;

class ResponseException extends Exception
{
    /**
     * Additional error details from the response.
     *
     * @var array
     */
    private array $errorDetails;

    /**
     * ResponseException constructor.
     *
     * @param string         $message      Exception message
     * @param int            $code         Exception code
     * @param Throwable|null $previous     Previous exception if nested
     * @param array          $errorDetails Additional error details
     */
    public function __construct(
        string $message,
        int $code = 0,
        ?Throwable $previous = null,
        array $errorDetails = []
    ) {
        parent::__construct($message, $code, $previous);
        $this->errorDetails = $errorDetails;
    }

    /**
     * Get additional error details.
     *
     * @return array
     */
    final public function getErrorDetails(): array
    {
        return $this->errorDetails;
    }
}

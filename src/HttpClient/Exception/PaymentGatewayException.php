<?php

namespace ZarinPal\Sdk\HttpClient\Exception;

class PaymentGatewayException extends ResponseException
{
    /**
     * The validation errors returned from the response.
     *
     * @var array|null
     */
    private ?array $validationErrors = null;

    /**
     * Create a new PaymentGatewayException instance.
     *
     * @param array $errors The error response containing message, code, and validations.
     */
    public function __construct(array $errors)
    {
        $this->validationErrors = $errors['validations'] ?? null;

        parent::__construct(
            $errors['message'] ?? 'Unknown error occurred.',
            $errors['code'] ?? 0,
            null
        );
    }

    /**
     * Get validation errors if available.
     *
     * @return array|null The array of validation errors or null.
     */
    final public function getValidationErrors(): ?array
    {
        return $this->validationErrors;
    }
}

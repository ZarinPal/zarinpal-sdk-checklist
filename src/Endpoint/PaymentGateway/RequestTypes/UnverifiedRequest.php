<?php

namespace ZarinPal\Sdk\Endpoint\PaymentGateway\RequestTypes;

use JsonException;
use ZarinPal\Sdk\Endpoint\Fillable;
use ZarinPal\Sdk\Validator;

class UnverifiedRequest
{
    use Fillable;

    /**
     * The merchant identifier.
     *
     * @var string|null
     */
    public ?string $merchantId = null;

    /**
     * Validate the request parameters.
     *
     * @return void
     */
    public function validate(): void
    {
        Validator::validateMerchantId($this->merchantId);
    }

    /**
     * Convert the request data into a JSON-encoded string.
     *
     * @return string
     * @throws JsonException
     */
    final public function toString(): string
    {
        $this->validate();

        return json_encode([
            'merchant_id' => $this->merchantId,
        ], JSON_THROW_ON_ERROR);
    }
}

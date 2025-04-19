<?php

namespace ZarinPal\Sdk\Endpoint\PaymentGateway\RequestTypes;

use ZarinPal\Sdk\Endpoint\Fillable;
use ZarinPal\Sdk\Validator;

class ReverseRequest
{
    use Fillable;

    /**
     * The merchant identifier.
     *
     * @var string|null
     */
    public ?string $merchantId = null;

    /**
     * The authority token to be reversed.
     *
     * @var string
     */
    public string $authority;

    /**
     * Validate the request parameters.
     *
     * @return void
     */
    public function validate(): void
    {
        Validator::validateMerchantId($this->merchantId);
        Validator::validateAuthority($this->authority);
    }

    /**
     * Convert the request data into a JSON-encoded string.
     *
     * @return string
     * @throws \JsonException
     */
    final public function toString(): string
    {
        $this->validate();

        return json_encode([
            'merchant_id' => $this->merchantId,
            'authority'   => $this->authority,
        ], JSON_THROW_ON_ERROR);
    }
}

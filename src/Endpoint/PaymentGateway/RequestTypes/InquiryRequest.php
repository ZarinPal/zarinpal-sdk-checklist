<?php

namespace ZarinPal\Sdk\Endpoint\PaymentGateway\RequestTypes;

use ZarinPal\Sdk\Endpoint\Fillable;
use ZarinPal\Sdk\Validator;

class InquiryRequest
{
    use Fillable;

    /**
     * The merchant identifier for the inquiry request.
     *
     * @var string|null
     */
    public ?string $merchantId = null;

    /**
     * The authority code to be inquired.
     *
     * @var string
     */
    public string $authority;

    /**
     * Validate the request properties.
     *
     * @return void
     */
    public function validate(): void
    {
        Validator::validateMerchantId($this->merchantId);
        Validator::validateAuthority($this->authority);
    }

    /**
     * Convert the request to a JSON string.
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

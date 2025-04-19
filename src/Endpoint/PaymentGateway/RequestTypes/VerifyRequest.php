<?php

namespace ZarinPal\Sdk\Endpoint\PaymentGateway\RequestTypes;

use JsonException;
use ZarinPal\Sdk\Endpoint\Fillable;
use ZarinPal\Sdk\Validator;

class VerifyRequest
{
    use Fillable;

    /** @var string|null */
    public ?string $merchantId = null;

    /** @var int */
    public int $amount;

    /** @var string */
    public string $authority;

    /**
     * Validate the request parameters.
     *
     * @return void
     */
    public function validate(): void
    {
        Validator::validateMerchantId($this->merchantId);
        Validator::validateAmount($this->amount);
        Validator::validateAuthority($this->authority);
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
            'amount'      => $this->amount,
            'authority'   => $this->authority,
        ], JSON_THROW_ON_ERROR);
    }
}

<?php

namespace ZarinPal\Sdk\Endpoint\GraphQL\ResponseTypes;

use ZarinPal\Sdk\Endpoint\Fillable;

class RefundResponse
{
    use Fillable;

    /** @var string Terminal ID associated with the refund */
    public string $terminalId;

    /** @var string Unique identifier for the refund */
    public string $id;

    /** @var int Amount refunded */
    public int $amount;

    /** @var array Timeline details for the refund */
    public array $timeline;

    /**
     * RefundResponse constructor.
     *
     * @param array $data Data to initialize the RefundResponse object.
     */
    public function __construct(array $data)
    {
        $this->terminalId = $data['terminal_id'];
        $this->id         = $data['id'];
        $this->amount     = $data['amount'];
        $this->timeline   = $data['timeline'];
    }
}

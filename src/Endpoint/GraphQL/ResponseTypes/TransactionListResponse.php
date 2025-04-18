<?php

namespace ZarinPal\Sdk\Endpoint\GraphQL\ResponseTypes;

use ZarinPal\Sdk\Endpoint\Fillable;

class TransactionListResponse
{
    use Fillable;

    /** @var string Unique identifier for the transaction */
    public string $id;

    /** @var string Current status of the transaction */
    public string $status;

    /** @var int Amount involved in the transaction */
    public int $amount;

    /** @var string Description associated with the transaction */
    public string $description;

    /** @var string Date and time the transaction was created */
    public string $created_at;

    /**
     * Constructor.
     *
     * @param array $data Data to initialize the TransactionListResponse object
     */
    public function __construct(array $data)
    {
        $this->id          = $data['id'];
        $this->status      = $data['status'];
        $this->amount      = $data['amount'];
        $this->description = $data['description'];
        $this->created_at  = $data['created_at'];
    }
}

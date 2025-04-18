<?php

namespace ZarinPal\Sdk\Endpoint\GraphQL\RequestTypes;

use ZarinPal\Sdk\Endpoint\Fillable;
use ZarinPal\Sdk\Validator;

class RefundRequest
{
    use Fillable;

    // Refund Methods
    public const METHOD_PAYA = 'PAYA';
    public const METHOD_CARD = 'CARD';

    // Refund Reasons
    public const REASON_CUSTOMER_REQUEST        = 'CUSTOMER_REQUEST';
    public const REASON_DUPLICATE_TRANSACTION   = 'DUPLICATE_TRANSACTION';
    public const REASON_SUSPICIOUS_TRANSACTION  = 'SUSPICIOUS_TRANSACTION';
    public const REASON_OTHER                   = 'OTHER';

    // Properties
    public string $sessionId;
    public int $amount;
    public string $description;
    public string $method = self::METHOD_PAYA;
    public string $reason = self::REASON_CUSTOMER_REQUEST;

    /**
     * Validates the refund request parameters.
     *
     * @throws \InvalidArgumentException If any of the parameters are invalid.
     */
    public function validate(): void
    {
        Validator::validateSessionId($this->sessionId);
        Validator::validateAmount($this->amount, 20000);
        Validator::validateMethod($this->method);
        Validator::validateReason($this->reason);
    }

    /**
     * Builds the GraphQL mutation string for the refund request.
     *
     * @return string The JSON-encoded GraphQL mutation.
     * @throws \JsonException If encoding fails.
     */
    public function toGraphQL(): string
    {
        $this->validate();

        $query = <<<'GRAPHQL'
            mutation AddRefund(
                $session_id: ID!,
                $amount: BigInteger!,
                $description: String,
                $method: InstantPayoutActionTypeEnum,
                $reason: RefundReasonEnum
            ) {
                resource: AddRefund(
                    session_id: $session_id,
                    amount: $amount,
                    description: $description,
                    method: $method,
                    reason: $reason
                ) {
                    terminal_id
                    id
                    amount
                    timeline {
                        refund_amount
                        refund_time
                        refund_status
                    }
                }
            }
        GRAPHQL;

        $variables = [
            'session_id'  => $this->sessionId,
            'amount'      => $this->amount,
            'description' => $this->description,
            'method'      => $this->method,
            'reason'      => $this->reason,
        ];

        return json_encode([
            'query'     => $query,
            'variables' => $variables,
        ], JSON_THROW_ON_ERROR);
    }
}

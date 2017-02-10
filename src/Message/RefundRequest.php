<?php


namespace Omnipay\Beanstream\Message;


class RefundRequest extends AbstractRequest
{
    public function getData()
    {
        $this->validate('transactionReference');
        $this->validate('amount');

        return array(
            'amount' => $this->getAmount(),
            'order_number' => $this->getOrderNumber()
        );
    }

    public function getHttpMethod()
    {
        return 'POST';
    }

    public function getEndpoint()
    {
        return $this->endpoint . '/payments/' . $this->getTransactionReference() . '/returns';
    }
}
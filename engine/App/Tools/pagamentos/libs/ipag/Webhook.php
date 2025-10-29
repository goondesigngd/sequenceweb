<?php

namespace Pagamentos\libs\Ipag;

class Webhook extends Request
{

    public function get()
    {
        return $this->execute("service/resources/webhooks", "GET");
    }

    public function create($url)
    {

        $arr_data = $this->get();

        foreach ($arr_data->data as $key => $item) {
            $this->delete($item->id);
        }

        return $this->execute("service/resources/webhooks", "POST", json_encode([
            "http_method" => "POST",
            "url" => $url,
            "description" => "Webhook para receber notificações de atualização das transações",
            "actions" => [
                "PaymentLinkPaymentSucceeded",
                "PaymentLinkPaymentFailed",
                "SubscriptionPaymentSucceeded",
                "SubscriptionPaymentFailed",
                "ChargePaymentSucceeded",
                "ChargePaymentFailed",
                "TransactionCreated",
                "TransactionWaitingPayment",
                "TransactionCanceled",
                "TransactionPreAuthorized",
                "TransactionCaptured",
                "TransactionDenied",
                "TransactionDisputed",
                "TransactionChargedback",
                "TransferPaymentSucceeded",
                "TransferPaymentFailed",
            ],
        ]));
    }

    public function delete($id)
    {
        return $this->execute("service/resources/webhooks?id=" . $id, "DELETE");
    }

}

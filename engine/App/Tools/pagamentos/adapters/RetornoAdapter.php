<?php

namespace Pagamentos\adapters;

use Pagamentos\interfaces\AdapterReceiverInterface;
use Pagamentos\models\Retorno;

class RetornoAdapter implements AdapterReceiverInterface
{

    public function fromParceladosUsa($data)
    {
        $retorno = new Retorno(true, "", $data->data->orderId);
        $retorno->setUrlCheckout($data->data->url);

        return $retorno;
    }

    public function fromGlin($data)
    {
        $retorno = new Retorno(true, "", $data->id);
        $retorno->setUrlCheckout($data->checkoutUrl);

        return $retorno;
    }

    public function fromPagarme($data)
    {
        $retorno = new Retorno(true, "", $data->id);

        if (is_array($data->charges)) {

            if (!$data->charges[0]->last_transaction->success) {

                if (isset($data->charges[0]->last_transaction->acquirer_message) && !empty($data->charges[0]->last_transaction->acquirer_message)) {
                    throw new \SequenceException($data->charges[0]->last_transaction->acquirer_message);
                }

                throw new \SequenceException("Ocorreu um problema no processamento do pagamento dentro da API do Pagar.me: " . implode(", ", array_map(function ($errorApi) {
                    return $errorApi->message;
                }, $data->charges[0]->last_transaction->gateway_response->errors)));
            }

            switch (strtolower($data->charges[0]->payment_method)) {

                case "boleto":

                    if (!isset($data->charges[0]->last_transaction->pdf)) {
                        throw new \SequenceException("Ocorreu um problema no processamento do pagamento dentro da API do Pagar.me: " . implode(", ", array_map(function ($errorApi) {
                            return $errorApi->message;
                        }, $data->charges[0]->last_transaction->gateway_response->errors)));
                    }

                    $retorno->setUrlBoleto($data->charges[0]->last_transaction->pdf);
                    break;

                case "pix":

                    if (!isset($data->charges[0]->last_transaction->qr_code_url)) {
                        throw new \SequenceException("Ocorreu um problema no processamento do pagamento dentro da API do Pagar.me: " . implode(", ", array_map(function ($errorApi) {
                            return $errorApi->message;
                        }, $data->charges[0]->last_transaction->gateway_response->errors)));
                    }

                    $retorno->setUrlPix($data->charges[0]->last_transaction->qr_code_url);

                    if (!isset($data->charges[0]->last_transaction->expires_at)) {
                        throw new \SequenceException("Ocorreu um problema no processamento do pagamento dentro da API do Pagar.me: " . implode(", ", array_map(function ($errorApi) {
                            return $errorApi->message;
                        }, $data->charges[0]->last_transaction->gateway_response->errors)));
                    }

                    $retorno->setDataExpiracaoPix($data->charges[0]->last_transaction->expires_at);

                    break;

            }

        }

        return $retorno;
    }

    public function fromIpagGateway($data)
    {

        $retorno = new Retorno(true, "", $data->id);

        if (isset($data->attributes->pix)) {

            if (empty($data->attributes->pix->link)) {
                $retorno->setUrlPix("https://img.freepik.com/premium-vector/online-test-icon-3d-illustration-from-elearning-collection-creative-online-test-3d-icon-web-design-templates-infographics-more_676904-2733.jpg");
            } else {
                $retorno->setUrlPix($data->attributes->pix->link);
            }

            $retorno->setDataExpiracaoPix(strtotime('+5 hour', strtotime(date("Y-m-d H:i:s"))) * 1000);

        }

        if (isset($data->attributes->boleto)) {

            if (empty($data->attributes->boleto->link)) {
                $retorno->setUrlBoleto("https://img.freepik.com/premium-vector/online-test-icon-3d-illustration-from-elearning-collection-creative-online-test-3d-icon-web-design-templates-infographics-more_676904-2733.jpg");
            } else {
                $retorno->setUrlBoleto($data->attributes->boleto->link);
            }

        }

        return $retorno;
    }

    public function fromCambioReal($data)
    {
        if ($data->status == "success") {
            $retorno = new Retorno(true, "Pagamento gerado com sucesso", $data->data->token);
            $retorno->setUrlCheckout($data->data->checkout);
        } else {
            $retorno = new Retorno(false, $data->message . " - " . implode(", ", $data->errors));
        }

        return $retorno;
    }

    public function fromPix($data)
    {
        $retorno = new Retorno(true, "", $data->id);

        return $retorno;
    }

}

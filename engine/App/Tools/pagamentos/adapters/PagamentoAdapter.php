<?php

namespace Pagamentos\adapters;

use Pagamentos\interfaces\AdapterSendInterface;
use Pagamentos\utils\Utilities;

class PagamentoAdapter implements AdapterSendInterface
{

    public function toParceladosUsa($pagamento)
    {
        $client = new \stdClass();
        $client->name = $pagamento->getCliente()->getNome();
        $client->email = $pagamento->getCliente()->getEmail();
        $client->phone = $pagamento->getCliente()->getTelefone();
        $client->doc = $pagamento->getCliente()->getNumeroDocumento();
        $client->cep = $pagamento->getEndereco()->getCep();
        $client->address = $pagamento->getEndereco()->getEndereco();
        $client->addressNumber = $pagamento->getEndereco()->getNumero();
        $client->district = $pagamento->getEndereco()->getBairro();
        $client->city = $pagamento->getEndereco()->getCidade();
        $client->state = $pagamento->getEndereco()->getEstado();

        $data = new \stdClass();
        $data->amount = $pagamento->getValor();
        $data->currency = "USD";
        $data->callback = $pagamento->getCallbackSucesso();
        $data->client = $client;
        $data->invoice = $pagamento->getReferencia();

        return $data;
    }

    public function toGlin($pagamento)
    {
        $data = new \stdClass();
        $data->clientReferenceId = $pagamento->getReferencia();
        $data->expiresAt = date("Y-m-d\TH:i:s\Z", strtotime("+1 day"));
        $data->amount = $pagamento->getValor();
        $data->currency = "USD";
        $data->successUrl = $pagamento->getCallbackSucesso();
        $data->cancelUrl = $pagamento->getCallbackErro();

        return json_encode($data);
    }

    public function toPagarme($pagamento)
    {
        $pixExpirationTime = 600; // 10 minutos
        $countryCodePhone = "55";
        $countryPrefix = "BR";

        $address = new \stdClass();
        $address->zip_code = \TrataCaracteres::returnOnlyNumber($pagamento->getEndereco()->getCep());
        $address->line_1 = $pagamento->getEndereco()->getNumero() . ", " . $pagamento->getEndereco()->getEndereco() . ", " . $pagamento->getEndereco()->getBairro();
        $address->line_2 = $pagamento->getEndereco()->getComplemento();
        $address->city = $pagamento->getEndereco()->getCidade();
        $address->state = $pagamento->getEndereco()->getEstado();
        $address->country = $countryPrefix;

        $customer = new \stdClass();
        $customer->name = $pagamento->getCliente()->getNome();
        $customer->type = ($pagamento->getCliente()->getTipoDocumento() == "CPF" ? "individual" : "company");
        $customer->email = $pagamento->getCliente()->getEmail();
        $customer->document = \TrataCaracteres::returnOnlyNumber($pagamento->getCliente()->getNumeroDocumento());
        $customer->code = $pagamento->getCliente()->getId();
        $customer->document_type = $pagamento->getCliente()->getTipoDocumento();
        $customer->address = $address;

        $phone = new \stdClass();
        $phone->country_code = $countryCodePhone;
        $phone->area_code = substr(\TrataCaracteres::returnOnlyNumber($pagamento->getCliente()->getTelefone()), 0, 2);
        $phone->number = substr(\TrataCaracteres::returnOnlyNumber($pagamento->getCliente()->getTelefone()), 2);

        $customer->phones = new \stdClass();
        $customer->phones->home_phone = $phone;

        $shipping = new \stdClass();
        //$shipping->amount = (int) $pagamento->getValorFrete() * 100;
        $shipping->amount = $pagamento->getValorFrete();
        $shipping->description = $pagamento->getDescricaoFrete();
        $shipping->address = $address;

        $payment = new \stdClass();
        //$payment->amount = (int) $pagamento->getValor() * 100;
        $payment->amount = $pagamento->getValor();

        switch ($pagamento->getFormaPagamento()) {

            case Utilities::FORMA_PAGAMENTO_BOLETO:

                $boleto = new \stdClass();
                $boleto->instructions = $pagamento->getObservacoes();

                $payment->boleto = $boleto;
                $payment->payment_method = "boleto";

                break;

            case Utilities::FORMA_PAGAMENTO_CARTAO:

                $card = new \stdClass();
                $card->number = $pagamento->getCartaoCredito()->getNumero();
                $card->holder_name = $pagamento->getCartaoCredito()->getNome();
                $card->holder_document = $pagamento->getCartaoCredito()->getDocumento();
                $card->exp_month = $pagamento->getCartaoCredito()->getMesExpiracao();
                $card->exp_year = $pagamento->getCartaoCredito()->getAnoExpiracao();
                $card->cvv = $pagamento->getCartaoCredito()->getCvv();

                // endereço de entrega no cartão
                $billing_address = new \stdClass();
                $billing_address->zip_code = \TrataCaracteres::returnOnlyNumber($pagamento->getEndereco()->getCep());
                $billing_address->line_1 = $pagamento->getEndereco()->getNumero() . ", " . $pagamento->getEndereco()->getEndereco() . ", " . $pagamento->getEndereco()->getBairro();
                $billing_address->city = $pagamento->getEndereco()->getCidade();
                $billing_address->state = $pagamento->getEndereco()->getEstado();
                $billing_address->country = $countryPrefix;

                $card->billing_address = $billing_address;

                $creditCard = new \stdClass();
                $creditCard->installments = $pagamento->getParcelas();
                $creditCard->statement_descriptor = $pagamento->getObservacoes();
                $creditCard->card = $card;

                $payment->credit_card = $creditCard;
                $payment->payment_method = "credit_card";

                break;

            case Utilities::FORMA_PAGAMENTO_PIX:

                $pix = new \stdClass();
                $pix->expires_in = $pixExpirationTime;

                $payment->pix = $pix;
                $payment->payment_method = "pix";

                break;

        }

        $items = [];

        foreach ($pagamento->getItens()->getLista() as $pagamentoItem) {
            //if ($pagamentoItem->getValor()) {
            $item = new \stdClass();
            $item->description = $pagamentoItem->getDescricao();
            $item->amount = $pagamentoItem->getValor();
            $item->quantity = $pagamentoItem->getQuantidade();
            $item->code = $pagamentoItem->getId();

            array_push($items, $item);
            //}
        }

        $data = new \stdClass();
        $data->code = $pagamento->getReferencia();
        $data->customer = $customer;
        $data->items = $items;
        $data->shipping = $shipping;
        $data->payments[] = $payment;
        $data->closed = true;

        return json_encode($data);
    }

    public function toIpagGateway($pagamento)
    {

        $countryCodePhone = "55";
        $countryPrefix = "BR";

        $data = new \stdClass();
        $data->order_id = $pagamento->getReferencia();
        $data->amount = $pagamento->getValor();

        $address = new \stdClass();
        $address->street = $pagamento->getEndereco()->getEndereco();
        $address->number = $pagamento->getEndereco()->getNumero();
        $address->district = $pagamento->getEndereco()->getBairro();
        $address->complement = $pagamento->getEndereco()->getComplemento();
        $address->city = $pagamento->getEndereco()->getCidade();
        $address->state = $pagamento->getEndereco()->getEstado();
        $address->zipcode = \TrataCaracteres::returnOnlyNumber($pagamento->getEndereco()->getCep());

        $customer = new \stdClass();
        $customer->name = $pagamento->getCliente()->getNome();
        $customer->cpf_cnpj = \TrataCaracteres::returnOnlyNumber($pagamento->getCliente()->getNumeroDocumento());
        $customer->email = $pagamento->getCliente()->getEmail();
        $customer->phone = substr(\TrataCaracteres::returnOnlyNumber($pagamento->getCliente()->getTelefone()), 0, 2) .
        substr(\TrataCaracteres::returnOnlyNumber($pagamento->getCliente()->getTelefone()), 2);
        $customer->ip = $pagamento->getCliente()->getIp();
        $customer->billing_address = $address;

        $data->customer = $customer;

        $shipping = new \stdClass();
        $shipping->amount = $pagamento->getValorFrete();
        $shipping->description = $pagamento->getDescricaoFrete();
        $shipping->address = $address;

        $data->shipping = $shipping;

        $payment = new \stdClass();
        $payment->capture = "";
        $payment->fraud_analysis = "";
        $payment->softdescriptor = $pagamento->getVendedor()->getNome();

        switch ($pagamento->getFormaPagamento()) {

            case Utilities::FORMA_PAGAMENTO_BOLETO:

                $boleto = new \stdClass();
                $boleto->instructions = $pagamento->getObservacoes();

                $payment->boleto = $boleto;
                $payment->type = "boleto";
                $payment->method = "boleto";

                break;

            case Utilities::FORMA_PAGAMENTO_CARTAO:

                $payment->installments = $pagamento->getParcelas();

                $card = new \stdClass();
                $card->holder = $pagamento->getCartaoCredito()->getNome();
                $card->number = $pagamento->getCartaoCredito()->getNumero();
                //$pagamento->getCartaoCredito()->getDocumento();
                //$card->token = "?";
                //$card->tokenize = "false";
                $card->expiry_month = $pagamento->getCartaoCredito()->getMesExpiracao();
                $card->expiry_year = $pagamento->getCartaoCredito()->getAnoExpiracao();
                $card->cvv = $pagamento->getCartaoCredito()->getCvv();

                // endereço de entrega no cartão
                $billing_address = new \stdClass();
                $billing_address->street = $pagamento->getEndereco()->getEndereco();
                $billing_address->number = $pagamento->getEndereco()->getNumero();
                $billing_address->district = $pagamento->getEndereco()->getBairro();
                $billing_address->complement = $pagamento->getEndereco()->getComplemento();
                $billing_address->city = $pagamento->getEndereco()->getCidade();
                $billing_address->state = $pagamento->getEndereco()->getEstado();
                $billing_address->zipcode = \TrataCaracteres::returnOnlyNumber($pagamento->getEndereco()->getCep());

                $card->billing_address = $billing_address;

                $payment->card = $card;
                $payment->type = "card";
                $payment->method = $pagamento->getCartaoCredito()->getBrand();

                break;

            case Utilities::FORMA_PAGAMENTO_PIX:

                $payment->pix_expires_in = 1440;
                $payment->type = "pix";
                $payment->method = "pix";

                break;

        }

        $items = [];

        foreach ($pagamento->getItens()->getLista() as $pagamentoItem) {
            //if ($pagamentoItem->getValor()) {
            $item = new \stdClass();
            $item->name = $pagamentoItem->getDescricao();
            $item->description = $pagamentoItem->getDescricao();
            $item->unit_price = $pagamentoItem->getValor();
            $item->quantity = $pagamentoItem->getQuantidade();
            $item->sku = $pagamentoItem->getId();

            array_push($items, $item);
            //}
        }

        $data->customer = $customer;
        $data->payment = $payment;
        $data->products = $items;

        return json_encode($data);
    }

    public function toCambioReal($pagamento)
    {
        $client = new \stdClass();
        $client->name = $pagamento->getCliente()->getNome();
        $client->email = $pagamento->getCliente()->getEmail();
        $client->cpf = $pagamento->getCliente()->getNumeroDocumento();
        $client->phone1 = $pagamento->getCliente()->getTelefone();
        $client->zip = $pagamento->getEndereco()->getCep();
        $client->address = $pagamento->getEndereco()->getEndereco();
        $client->number = $pagamento->getEndereco()->getNumero();
        $client->district = $pagamento->getEndereco()->getBairro();
        $client->city = $pagamento->getEndereco()->getCidade();
        $client->state = $pagamento->getEndereco()->getEstado();

        $data = new \stdClass();
        $data->amount = $pagamento->getValor();
        $data->currency = "USD";
        $data->url_callback = $pagamento->getCallbackSucesso();
        $data->url_error = $pagamento->getCallbackErro();
        $data->client = $client;
        $data->order_id = $pagamento->getReferencia();

        return json_encode($data);
    }

    public function toPix($pagamento)
    {
        $client = new \stdClass();
        $client->id = $pagamento->getId();

        return json_encode($data);
    }

}

<?php

namespace Marketplaces\adapters;

use Marketplaces\interfaces\MarketplaceAdapterSendInterface;

class AutenticacaoAdapter implements MarketplaceAdapterSendInterface
{

    public function toB2W($data)
    {
        return array(
            "x-accountmanager-key" => $data->getSecret(),
            "x-api-key" => $data->getToken(),
            "x-user-email" => $data->getId(),
        );
    }

    public function fromMercadoLivre()
    {

    }

    public function toMercadoLivre($data)
    {
        throw new Exception("Método não Implementado");
    }

    public function toViaVarejo($data)
    {
        throw new Exception("Método não Implementado");
    }

    public function toMerchant(array $data, $title, $link, $description)
    {
        throw new Exception("Método não Implementado");
    }

    public function toPromob($data)
    {
        throw new Exception("Método não Implementado");
    }

}

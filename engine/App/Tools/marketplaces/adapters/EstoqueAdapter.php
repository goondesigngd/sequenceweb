<?php

namespace Marketplaces\adapters;

use LukeSnowden\GoogleShoppingFeed\Containers\GoogleShopping;
use Marketplaces\interfaces\MarketplaceAdapterSendInterface;

class EstoqueAdapter implements MarketplaceAdapterSendInterface
{
    public function toB2W($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toMercadoLivre($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toViaVarejo($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toMerchant(array $products, $title, $link, $description)
    {
        throw new Exception("Método não implementado");
    }

    public function toPromob($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toTiny($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toBling($data)
    {
        throw new Exception("Método não implementado");
    }

    public function toSequenceApi($data)
    {
        return [
            "tipoestoque" => 1,
            "quantidade" => $data->getEstoque()
        ];
    }

}

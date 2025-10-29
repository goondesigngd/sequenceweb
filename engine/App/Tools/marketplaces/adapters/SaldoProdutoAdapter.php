<?php

namespace Marketplaces\adapters;

use Marketplaces\interfaces\MarketplaceAdapterReceiverInterface;
use Marketplaces\libs\Promob\DropShipping;

class SaldoProdutoAdapter implements MarketplaceAdapterReceiverInterface
{

  public function fromMercadoLivre($data)
  {
    throw new Exception("Método não implementado");
  }

  public function fromB2W($data)
  {
    throw new Exception("Método não implementado");
  }

  public function fromViaVarejo($data)
  {
    throw new Exception("Método não implementado");
  }

  public function fromMerchant($order)
  {
    throw new Exception("Método não implementado");
  }

  public function fromTiny($order)
  {
    throw new Exception("Método não implementado");
  }

  public function fromPromob($data)
  {
    return $data->Quantity;
  }

  public function fromBling($data)
  {
      if(getCounter($data->retorno->produtos) > 0) {
        return $data->retorno->produtos[0]->produto->estoqueAtual;
      }

      return null;
  }

}

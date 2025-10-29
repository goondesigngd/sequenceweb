<?php

namespace Marketplaces\adapters;

use Marketplaces\interfaces\MarketplaceAdapterReceiverInterface;
use Marketplaces\libs\Promob\DropShipping;

class StatusPedidoCompraAdapter implements MarketplaceAdapterReceiverInterface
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
    if(!$data->acceptedBySupplier && !$data->invoiceAuthorizedBySupplier) {
      return DropShipping::STATUS_ABERTO;
    } else if($data->CanceledByCustomer) {
      return DropShipping::STATUS_CANCELADO;
    } else if($data->acceptedBySupplier && !$data->invoiceAuthorizedBySupplier) {
      return DropShipping::STATUS_RECEBIDO;
    } else if($data->acceptedBySupplier && $data->invoiceAuthorizedBySupplier) {
      return DropShipping::STATUS_NOTA_AUTORIZADA;
    } else {
      return 0;
    }
  }

}

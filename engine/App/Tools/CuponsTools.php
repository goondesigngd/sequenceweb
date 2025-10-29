<?php

/* Ir migrando para trait e PSR-4 com uso de name spaces
 * os proximos metodos deve ser implementados aqui dentro*/

//namespace Tools;

trait CuponsTools
{

    /**
     * Check Validate cupom by sales order
     */
    public function limitBySalesOrder(string $cupom, int $limite, int $codcliente = null)
    {

        if ($limite == 0) {
            return false;
        }

        $pedidoVendasVO = new PedidoVendasVO();
        $pedidoVendasVO->cupom = $cupom;
        $pedidoVendasVO->codcliente = $codcliente;

        $pedidoVendas = new PedidoVendas();
        $pedidoVendas->listToCupons($pedidoVendasVO);

        //throw new SequenceException($pedidoVendas->getCount() . " - " . $limite);

        return ($pedidoVendas->getCount() >= $limite);
    }

}

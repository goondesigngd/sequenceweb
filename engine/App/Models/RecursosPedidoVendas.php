<?php

class RecursosPedidoVendas extends ADAO
{

    // Tipo de recursos utilizados
    const TIPO_IMPORTACAO_MP = 1;

    // DUPLICAÇÃO DO PEDIDO DE VENDA
    const TIPO_DUPLICACAO_PV = 2;

    public function inserirDadosAMF(RecursosPedidoVendasVO $dados)
    {

        if ($dados->tipo == self::TIPO_IMPORTACAO_MP) {

            $dados->mandatoryProp(array("codloja", "codgatewaymarketplace"));

            $pedidoVendasVO = new PedidoVendasVO();
            $pedidoVendasVO->codgatewaymarketplace = $dados->codgatewaymarketplace;

            $pedidoVendas = new PedidoVendas();
            $pedidoVendas->newFromMaketPlace($pedidoVendasVO);

        }

        if ($dados->tipo == self::TIPO_DUPLICACAO_PV) {

            $dados->mandatoryProp(array("codpedidovenda"));

            /**
             * Tratamento do pedido de vendas.
             */
            $pedidoVendasVO = new PedidoVendasFilterVO();
            $pedidoVendasVO->codpedidovenda = $dados->codpedidovenda;

            $pedidoVendas = new PedidoVendas();
            $pedidoVendas->listarDadosAMF($pedidoVendasVO);

            $pedidoVendasVO = $this->prepareVO($pedidoVendas->result[0], new PedidoVendasVO);

            /**
             * Tratamento do produtos do pedido de vendas.
             */
            $produtosPedidoVendasVO = new ProdutosPedidoVendasVO();
            $produtosPedidoVendasVO->codpedidovenda = $pedidoVendasVO->codpedidovenda;

            $produtosPedidoVendas = new ProdutosPedidoVendas();
            $produtosPedidoVendas->listarDadosAMF($produtosPedidoVendasVO);

            $itens = array();
            for ($i = 0; $i < getCounter($produtosPedidoVendas->result); $i++) {

                $produtosPedidoVendasVO = $this->prepareVO($produtosPedidoVendas->result[$i], new produtosPedidoVendasVO);
                $produtosPedidoVendasVO->codpedidovenda = null;
                $produtosPedidoVendasVO->codprodutopedidovenda = null;
                $itens[] = $produtosPedidoVendasVO;
            }

            $pedidoVendas = new PedidoVendas();

            // Atributos que não poderão se repetir
            $pedidoVendasVO->codpedidovenda = null;

            $pedidoVendas->newInsert($pedidoVendasVO, $itens);

        }

    }

}

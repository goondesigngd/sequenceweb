<?php

class PedidoVendasFilterVO extends PedidoVendasVO
{

    use FilterVO;

    public $emissaoInicial;
    public $emissaoFinal;

    public $dataEtapaInicial;
    public $dataEtapaFinal;

    // fitro do preview de pedidos
    public $dispensarpedidosimportados;

    public $codgatewaymarketplace;

    public $etapasignoradas;


    public $dataPrevisaoEntregaInicial;
    public $dataPrevisaoEntregaFinal;

}

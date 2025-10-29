<?php

class RecursosProdutosMarketPlaces extends ADAO
{

    public function alterarDadosAMF(ProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array("codloja", "idanuncio"));

        // $produtosMarketPlaces = new ProdutosMarketPlaces();
        // $produtosMarketPlaces->setModifications($dados);

    }

}

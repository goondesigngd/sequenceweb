<?php

class RecursosCategoriasMarketPlaces extends ADAO
{

    public function inserirDadosAMF(CategoriasMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array("codgatewaymarketplace", "id"));

        // Check marketplace data for autentication
        $gatewaymarketplace = $this->queryManager->getRowByKey("gatewaymarketplace", "codgatewaymarketplace", $dados->codgatewaymarketplace);

        if ($gatewaymarketplace->get("api") == GatewayMarketplace::api_mercadolivre) {

            // Irá relacionar as categorias superiores
            $categoriasMarketPlacesVO = new CategoriasMarketPlacesVO();
            $categoriasMarketPlacesVO->codgatewaymarketplace = $gatewaymarketplace->get("codgatewaymarketplace");
            $categoriasMarketPlacesVO->id = $dados->id;

            $categoriasMarketPlaces = new CategoriasMarketPlaces();
            $categoriasMarketPlaces->loadCategories($categoriasMarketPlacesVO);

        }

    }

}

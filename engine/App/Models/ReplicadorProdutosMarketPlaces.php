<?php

class ReplicadorProdutosMarketPlaces extends ADAO
{

    public function listarDadosAMF(ReplicadorProdutosMarketPlacesVO $dados)
    {

        $dados->mandatoryProp(array("codloja"));

        $this->sql = "
            SELECT
            mp.codgatewaymarketplace,
            mp.api,
            mp.identifier,
            (SELECT quantidade from {$this->getSchema("produtosmarketplaces")}
            WHERE codgatewaymarketplace = mp.codgatewaymarketplace
            ORDER BY codprodutomarketplace DESC LIMIT 1
            ) AS quantidade,
            (SELECT idcategoriamarketplace from {$this->getSchema("produtosmarketplaces")}
                WHERE codgatewaymarketplace = mp.codgatewaymarketplace
                ORDER BY codprodutomarketplace DESC LIMIT 1
            ) AS idcategoriamarketplace
            FROM {$this->getSchema("gatewaymarketplace")} mp
            WHERE mp.codloja = {$dados->codloja}
            AND mp.inativar = false
            AND mp.reciclar = false  ";

        $this->sql .= " ORDER BY codgatewaymarketplace ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();

    }

    public function inserirDadosAMF(ReplicadorProdutosMarketPlacesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if (getCounter($dados->selects) == 0) {
            throw new SequenceException("Não informado marketplaces para replicação.");
        }

        //  dd($dados->selects);

        for ($i = 0; $i < getCounter($dados->selects); $i++) {

            $produtosMarketPlacesVO = new ProdutosMarketPlacesVO();
            $produtosMarketPlacesVO->codloja = $dados->codloja;
            $produtosMarketPlacesVO->codproduto = $dados->codproduto;
            $produtosMarketPlacesVO->codgatewaymarketplace = $dados->selects[$i]->codgatewaymarketplace;
            $produtosMarketPlacesVO->quantidade = $dados->selects[$i]->quantidade;

            $produto = $this->row("produtos", "codproduto", $produtosMarketPlacesVO->codproduto);

            // Alguns MP não usam categorias
            switch ($dados->selects[$i]->api) {
                case GatewayMarketplace::api_viavarejo:
                case GatewayMarketplace::api_b2w:
                case GatewayMarketplace::api_mercadolivre:

                    $produtosMarketPlacesVO->idcategoriamarketplace = trim($dados->selects[$i]->idcategoriamarketplace);
                    $produtosMarketPlacesVO->codcategoriamarketplace = $this->row("categoriasmarketplaces", "id", $produtosMarketPlacesVO->idcategoriamarketplace)->get("codcategoriamarketplace");

                    break;

                case GatewayMarketplace::api_merchant:
                    # do none on this moment...
                    $produtosMarketPlacesVO->idanuncio = $produto->get("referencia");
                    $produtosMarketPlacesVO->idcategoriamarketplace = trim($dados->selects[$i]->idcategoriamarketplace);
                    $produtosMarketPlacesVO->codcategoriamarketplace = $this->row("categoriasmarketplaces", "id", $produtosMarketPlacesVO->idcategoriamarketplace)->get("codcategoriamarketplace");
                    $produtosMarketPlacesVO->linkproduto = $produto->get("link");
                    break;

                case GatewayMarketplace::api_tiny:
                    # do none on this moment...
                    $produtosMarketPlacesVO->idanuncio = $produto->get("referencia");
                    //$produtosMarketPlacesVO->idcategoriamarketplace = trim($dados->selects[$i]->idcategoriamarketplace);
                    //$produtosMarketPlacesVO->codcategoriamarketplace = $this->row("categoriasmarketplaces", "id", $produtosMarketPlacesVO->idcategoriamarketplace)->get("codcategoriamarketplace");
                    //$produtosMarketPlacesVO->linkproduto = $produto->get("link");
                    break;

                default:
                    # code...
                    break;
            }

            $produtosMarketPlacesVO->descricao = $produto->get("descricao");
            $produtosMarketPlacesVO->observacoes = $produto->get("fichatecnica");
            $produtosMarketPlacesVO->preco = $produto->get("venda");

            $produtosMarketPlaces = new ProdutosMarketPlaces();
            $produtosMarketPlaces->insertNewToReplicator($produtosMarketPlacesVO);

        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

}

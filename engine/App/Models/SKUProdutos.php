<?php

/**
 * Gerenciamento dos SKU de produtos
 */

class SKUProdutos extends ADAO
{

    public function inserirDadosAMF(SKUProdutosVO $dados) {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        // Produto para fotos
        $codproduto = 0;

        $produtosVO = new ProdutosVO();
        $produtosVO->sku = "";


        // loop de contrução do SKU
        if (isset($dados->selects[0]->codproduto)) {

            $codproduto = $dados->selects[0]->codproduto;

            $produto = $this->row("produtos", "codproduto", $codproduto);

            // clona o produto
            $arr = $produto->getArray();
            foreach ($arr[0] as $key => $value) {
                $produtosVO->$key = $value;
            }

            $produtosVO->sku = $produtosVO->referencia;
            
            $produtosVO->referencia = null;
            $produtosVO->codsuperior = $produto->get("codproduto"); 
            $produtosVO->tipo = 1;
            $produtosVO->visivelsite = false;

            if (empty($produtosVO->sku)) {
                throw new SequenceException("SKU não encontrado para produto {$produtosVO->descricao}.");
            }

        }

            
        for ($i = 0; $i < getCounter($dados->selects); $i++) {
            
            if (isset($dados->selects[$i]->codespecificacaoproduto)) {

                $sku = $this->row("especificacoesproduto", "codespecificacaoproduto", $dados->selects[$i]->codespecificacaoproduto);
                $produtosVO->descricao .= " " . $sku->get("descricao");

                if (empty($sku->get("sku"))) {
                    throw new SequenceException("SKU não encontrado para especificação {$sku->get('sku')}.");
                }

                $produtosVO->sku .= "-".$sku->get("sku");
                
            }

            $produtosVO->referencia = $produtosVO->sku;
            $produtosVO->descricao .= " ";

            // Verficar se já existe na grade
            $gradeVO = new GradeProdutosVO();
            $gradeVO->codespecificacaoproduto = $dados->selects[$i]->codespecificacaoproduto;
            $gradeVO->codproduto = $produto->get("codproduto");
            $modelGrade = new GradeProdutos();
            $modelGrade->getAll($gradeVO);

            if(empty($modelGrade->result)) {
                // Insere a grade
                $modelGrade = new GradeProdutos();
                $modelGrade->insertNew($gradeVO);
            }
            
        }


        $produtos = new Produtos();
        $produtos->checkExistentSKU($produtosVO);

        if (getCounter($produtos->result) > 0) {
            throw new SequenceException("Código {$produtosVO->sku} já existente.");
        }

        // Campos obrigatórios
        $produtosVO->mandatoryProp(array("sku", "descricao", "tipo", "codsuperior"));

        $produtosVO->codproduto = null;

        $produtosVO->slug = $this->createSlug($produtosVO->descricao);

        //dd($produtosVO);

        // insert new product and copy image
        $produtos = new Produtos();
        $novoProdutosVO = $produtos->insertNew($produtosVO);

        // Cópia das imagens de publicações
        $obFotoCadastrosVO = new FotosCadastrosVO();
        $obFotoCadastrosVO->codproduto = $codproduto;

        $obFotosCadastros = new FotosCadastros();
        $obFotosCadastros->listToServices($obFotoCadastrosVO);

        for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {

            $obFotoCadastrosVO = new FotosCadastrosVO();
            $obFotoCadastrosVO->codproduto = $novoProdutosVO->codproduto;

            if(file_exists($this->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotogd')))){

                $imagemGd = new Imagens("", $this->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotogd')));
                $imagemGd->justCopyFiles("_gd_" . $novoProdutosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                $obFotoCadastrosVO->fotogd = $imagemGd->getNovoNome();

                $imagemPq = new Imagens("", $this->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotopq')));
                $imagemPq->justCopyFiles("_pq_" . $novoProdutosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                $obFotoCadastrosVO->fotopq = $imagemPq->getNovoNome();

                $obFotoCadastrosVO->nome = $obFotosCadastros->getItem($ifot, 'nome');
                $obFotoCadastrosVO->title = $obFotosCadastros->getItem($ifot, 'title');

                $obFotosCadastros->cadastraImgProdutos($obFotoCadastrosVO);

            }

        }
        

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    /**
     * Verifica se existe um SKU no cadastro de produtos
     * tendo como base a array de codigo de especificacoes
     */
    public function checkSKUByEspecificacoes($codproduto, array $especificacoes)
    {

        //throw new SequenceException($codproduto);

        // checagem do código pai
        $sku = $this->queryManager->getRowByKey("produtos", "codproduto", $codproduto)->get("sku");

        
        //throw new SequenceException($sku);

        // percorre espaecificacoes em busca de SKUs base
        for ($i = 0; $i < getCounter($especificacoes); $i++) {

            $sku .= "-";

            $sku .= $this->queryManager->getRowByKey("especificacoesproduto", "codespecificacaoproduto", $especificacoes[$i]->codespecificacaoproduto)->get("sku");

            // if ($i < (getCounter($especificacoes) - 1)) {
            //     $sku .= "-";
            // }

        }

        
        $codproduto = (int) $this->queryManager->getRowByKey("produtos", "sku", $sku, false)->get("codproduto");

        if ($codproduto > 0) {
            return $codproduto;
        }

        return false;

    }

}

<?php

class RecursosProdutos extends ADAO
{

    public function inserirDadosAMF(RecursosProdutosVO $dados)
    {

        $dados->mandatoryProp(array("tipo"));

        if ($dados->tipo == 1) {

            //********************************************
            //**** INICIA CONTROLE DE TRANSAÇÃO COM O BANCO
            //********************************************
            $obQuery = new QueryManager();
            $obQuery->strartTransaction(__METHOD__);

            $dados->mandatoryProp(array("codproduto", "quantidade"));

            $count = 1;

            //throw new Exception($dados->quantidade);

            while ($count <= $dados->quantidade) {

                $produtosVO = new ProdutosVO();
                $produtosVO->codproduto = $dados->codproduto;

                $produtos = new Produtos();
                $produtos->listarDadosAMF($produtosVO);

                // neste for, somente havera um loop mesmo
                for ($i = 0; $i < $produtos->countResults; $i++) {

                    $produtosVO = $this->prepareVO($produtos->result[0], new ProdutosVO);

                    // copia das imagens por publicacao
                    $obFotoCadastrosVO = new FotosCadastrosVO();
                    $obFotoCadastrosVO->codproduto = $produtosVO->codproduto;

                    $obFotosCadastros = new FotosCadastros();
                    $obFotosCadastros->listToServices($obFotoCadastrosVO);

                    // gera novo codigo
                    $produtosVO->codproduto = (new Produtos())->inserirDadosAMF()->proximocodigo;
                    $produtosVO->referencia = $produtosVO->referencia . "-" . ($count + 1);
                    $produtosVO->sku = $produtosVO->codproduto;
                    $produtosVO->slug = $produtosVO->codproduto;

                    $jsonEstruct = $this->getValParameter("jsonestruturacampos");

                    if (!empty($jsonEstruct)) {
                        $produtosVO->headerinfprodproj = $jsonEstruct;
                    }

                    $produtos = new Produtos();
                    $produtos->emptyRec = false;
                    $produtos->alterarDadosAMF($produtosVO);

                    for ($ifot = 0; $ifot < $obFotosCadastros->countResults; $ifot++) {

                        $obFotoCadastrosVO = new FotosCadastrosVO();
                        $obFotoCadastrosVO->codproduto = $produtosVO->codproduto;

                        $imagemGd = new Imagens("", $this->utils->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotogd')));
                        $imagemGd->justCopyFiles("_gd_" . $produtosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obFotoCadastrosVO->fotogd = $imagemGd->getNovoNome();

                        $imagemPq = new Imagens("", $this->utils->getDefaultFotosPath(ConexaoPadrao::getSchema(), $obFotosCadastros->getItem($ifot, 'fotopq')));
                        $imagemPq->justCopyFiles("_pq_" . $produtosVO->codproduto, DIRFOTOS, ConexaoPadrao::getSchema());
                        $obFotoCadastrosVO->fotopq = $imagemPq->getNovoNome();

                        $obFotosCadastros->cadastraImgProdutos($obFotoCadastrosVO);

                    }

                    /**
                     * Lista da especficaçães do produto
                     *
                     * Só carrega se for chamado produto especifico para não sobrecarregar a busca
                     * Se o tipo for igual 4 (produto com especificação)
                     */

                    $especificacoesProdutoVO = new EspecificacoesProdutoVO();
                    $especificacoesProdutoVO->codproduto = $dados->codproduto;

                    $especificacoesProduto = new EspecificacoesProduto();
                    $especificacoesProduto->listToServices($especificacoesProdutoVO);

                    for ($i2 = 0; $i2 < $especificacoesProduto->countResults; $i2++) {

                        $especificacoesProdutoVO = $this->prepareVO($especificacoesProduto->result[$i2], new EspecificacoesProdutoVO);
                        $especificacoesProdutoVO->codespecificacaoproduto = null;
                        $especificacoesProdutoVO->codproduto = $produtosVO->codproduto;

                        $modelEspecificacoesProduto = new EspecificacoesProduto();
                        $modelEspecificacoesProduto->insertNewBlock($especificacoesProdutoVO);

                    }

                    break;

                }

                $count++;
            }

            //********************************************
            //**** CONFIRMA ALTERAÇÕES DOS DADOS NO BANCO
            //********************************************
            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

        }

    }

}

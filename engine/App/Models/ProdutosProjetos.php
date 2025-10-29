<?php

class ProdutosProjetos extends ADAO
{

    public function listarDadosAMF(ProdutosProjetosVO $dados)
    {

        if (empty($dados->codprodutoprojeto)) {
            $dados->mandatoryProp(array("codprojeto"));
        }

        $obQuery = new QueryManager();
        $sql = " SELECT
                (pp.item||' '||p.descricao||' '||p.referencia) AS seek,
				pp.codprodutoprojeto as id,
                p.descricao AS produto,
                p.referencia,
				pp.*,
                (SELECT descricao FROM {$obQuery->getSchema("estagiosprodutosprojetos")} where codestagioprodutoprojeto = pp.codestagioprodutoprojeto ) as estagio,
                (SELECT max(codfile) as codfile FROM {$this->getSchema("files")} WHERE pp.codprodutoprojeto = codprodutoprojeto) AS codfile
				FROM {$obQuery->getSchema("produtosprojetos")} pp
				LEFT JOIN {$obQuery->getSchema("produtos")} p ON p.codproduto = pp.codproduto
                WHERE 1=1 ";

        if (!empty($dados->codprojeto)) {
            $sql .= " AND pp.codprojeto = {$dados->codprojeto} ";
        }

        if (!empty($dados->codprodutoprojeto)) {
            $sql .= " AND pp.codprodutoprojeto = {$dados->codprodutoprojeto} ";
        }

        $sql .= " ORDER BY item ASC ";

        //dd($sql);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(ProdutosProjetosVO $dados = null)
    {
        $dados->mandatoryProp(array('codprojeto'));

        $obQuery = new QueryManager();

        $obQuery->setTable($obQuery->getSchema("produtosprojetos"));
        $obQuery->setFieldAndValue("codprojeto", $dados->codprojeto, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("datainslusao", $this->getCurrentDate(), QueryManager::$tipo_data);
        $obQuery->setFieldAndValue("horainclusao", $this->getCurrentTime(), QueryManager::$tipo_time);

        $obQuery->setReturningFields(array("codprodutoprojeto"), array('proximocodigo'));

        return $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
    }

    public function alterarDadosAMF(ProdutosProjetosVO $dados)
    {

        $dados->mandatoryProp(array("codprodutoprojeto"));

        if ($this->emptyRec && empty($dados->item)) {
            $this->generateNewItem($dados);
            $dados->item = $this->getItemNew("item");
        }

        if (getCounter($dados->especificacoes) > 0) {
            // $dados->descricaoauxiliar = $this->row("produtos", "codproduto", $dados->codproduto)->get("descricao");
            //$dados->descricaoauxiliar = $this->montaEspecificacoes($dados->especificacoes);
        }

        $obQuery = new QueryManager();
        $obQuery->setTable($obQuery->getSchema("produtosprojetos"));
        $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("item", $dados->item, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("quantidade", $dados->quantidade, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valorunitario", $dados->valorunitario, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valortotal", $dados->valortotal, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("percdesconto", $dados->percdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valordesconto", $dados->valordesconto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("valortotalcomdesconto", $dados->valortotalcomdesconto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("descricaoauxiliar", $dados->descricaoauxiliar, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("descricaocomplementar", $dados->descricaocomplementar, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("datainfprodproj", $dados->datainfprodproj, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("codestagioprodutoprojeto", $dados->codestagioprodutoprojeto, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("dataalteracao", $this->getCurrentDate(), QueryManager::$tipo_data, $this->emptyRec);
        $obQuery->setFieldAndValue("horaalteracao", $this->getCurrentTime(), QueryManager::$tipo_time, $this->emptyRec);

        $obQuery->setFieldAndValueWhereCondition("codprodutoprojeto", $dados->codprodutoprojeto, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

        $this->insertMultiEspecificacoes($dados);
        //$this->atualizarValoresProjeto($dados);

    }

    public function deletarDadosAMF(ProdutosProjetosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtosprojetos")} WHERE codprodutoprojeto = {$dados->codprodutoprojeto} ");
        return $obQuery->getObjetoDados();
    }

    public function excluir(ProdutosProjetosVO $dados)
    {
        $dados->mandatoryProp(array("codprodutoprojeto"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("produtosprojetos")} WHERE codprodutoprojeto = {$dados->codprodutoprojeto} ");
    }

    public function generateNewItem(ProdutosProjetosVO $dados)
    {

        $dados->mandatoryProp(array("codprojeto"));

        $lock = true;

        $sql = " SELECT
				coalesce(max(po.item),0)+1 as item
				FROM {$this->getSchema("produtosprojetos")} po
				WHERE po.codprojeto = {$dados->codprojeto} ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function montaEspecificacoes(array $arr_espec)
    {

        $values = "";

        $exibirGrupoEspecItemProjeto = $this->getValParameter("exibirgrupoespecitemorcamento");

        foreach ($arr_espec as $espec) {

            $str_temp = "";

            // Busca especificação
            $objOspecificacoesproduto = $this->row("especificacoesproduto", "codespecificacaoproduto", $espec);

            // Busca grupo da especificação
            $objGrupoespecificacoesproduto = $this->row("grupoespecificacoesproduto", "codgrupoespecificacaoproduto", $objOspecificacoesproduto->get("codgrupoespecificacao"));

            if ($exibirGrupoEspecItemProjeto === 'S') {
                $str_temp .= $objGrupoespecificacoesproduto->get("descricao") . " ";
            }

            $str_temp .= $objOspecificacoesproduto->get("descricao");

            if (empty($values)) {
                $values .= $str_temp;
            } else {
                $values .= " / " . $str_temp;
            }
        }

        return $values;

    }

    public function insertMultiEspecificacoes(ProdutosProjetosVO $dados)
    {

        $dados->mandatoryProp(array("codprodutoprojeto"));

        $especProdProjetosVO = new EspecProdProjetosVO();
        $especProdProjetosVO->codprodutoprojeto = $dados->codprodutoprojeto;

        $especProdProjetos = new EspecProdProjetos();
        $especProdProjetos->deleteByCodprodutoprojeto($especProdProjetosVO);

        if (isset($dados->especificacoes)) {

            foreach ($dados->especificacoes as $especProdProjetosVO) {

                $especProdProjetosVO = $this->prepareVO($especProdProjetosVO, new EspecProdProjetosVO());
                $especProdProjetosVO->codprodutoprojeto = $dados->codprodutoprojeto;
                $especProdProjetosVO->codproduto = $dados->codproduto;

                $especProdProjetos = new EspecProdProjetos();
                $especProdProjetos->inserirDadosAMF($especProdProjetosVO);

            }

        }

    }

    // public function atualizarValoresProjeto(ProdutosProjetosVO $dados)
    // {

    //     $produto_proj = $this->rows("produtosprojetos", "corprodutoprojeto", $dados->codprodutoprojeto);
    //     //$projeto = $this->rows("projetos", "codprojeto", $produto_proj->get("codprojeto"));

    //     // if (!empty($projeto->get("codorcamentovenda"))) {
    //     //     $orcamento_venda = $this->rows("orcamentovendas", "codorcamentovenda", $projeto->get("codorcamentovenda"));

    //     // }

    //     $produtosProjetosVO = new ProdutosProjetosVO();
    //     $produtosProjetosVO->codprojeto = $produto_proj->get("codprojeto");

    //     $arr_produtos = (new ProdutosProjetos())->listarDadosAMF($produtosProjetosVO);

    //     $v_total = 0;
    //     foreach ($arr_produtos as $key => $item) {
    //         # code...
    //         $v_total += $item->valortotalcomdesconto;
    //     }

    //     $projetosVO = new ProjetosVO();
    //     $projetosVO->codprojeto = $dados->codprojeto;
    //     $projetosVO->codprojeto = $dados->codprojeto;

    //     $projetos = new Projetos();
    //     $projetos->forceFieldsEmpty();
    //     $projetos->alterarDadosAMF($projetosVO);

    // }

    public function insertNew(ProdutosProjetosVO $dados)
    {
        if (empty($dados->codprodutoprojeto)) {

            $dados->mandatoryProp(array("codprojeto"));

            $dados->codprodutoprojeto = $this->inserirDadosAMF($dados)->proximocodigo;

            $this->copyFilesFromCadastro($dados);

            // Ponto de entrada para função do usuário
            $func = $this->getUserFunction("pdpj001");

            if (!empty($func)) {
                eval("{$func};");
            }
        }

        $dados->mandatoryProp(array("codprodutoprojeto", "codprojeto"));

        $jsonB64 = $this->getValParameter("jsonaberturaprodutoprojeto");

        if (!empty($jsonB64)) {
            $dados->datainfprodproj = $jsonB64;
        }

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function copyFilesFromCadastro(ProdutosProjetosVO $dados)
    {

        $dados->mandatoryProp(array("codprojeto", "codprodutoprojeto"));

        $projeto = $this->row("projetos", "codprojeto", $dados->codprojeto);

        $arr_prod_proj = $this->rows("produtosprojetos", "codprojeto", $dados->codprojeto)->getArray();

        if (getCounter($arr_prod_proj) <= 1) {

            if (!empty($projeto->get("codorcamentovenda"))) {

                $orcamento = $this->row("orcamentovendas", "codorcamentovenda", $projeto->get("codorcamentovenda"));

                $cadastro = $this->row("cadastros", "codcadastro", $orcamento->get("codcliente"));

                if (!empty($cadastro->get("codrelacaocadastro"))) {

                    $obFotoCadastrosVO = new FotosCadastrosVO();
                    $obFotoCadastrosVO->codcadastro = $cadastro->get("codrelacaocadastro");

                    $fotosCadastros = new FotosCadastros();
                    $fotosCadastros->listToServices($obFotoCadastrosVO);

                    for ($i = 0; $i < $fotosCadastros->countResults; $i++) {

                        $fileClass = new FileClass($this->utils->getDefaultFotosPath(ConexaoPadrao::getSchema(), $fotosCadastros->getItem($i, 'fotogd')));

                        $filesVO = new FilesVO();
                        $filesVO->codprodutoprojeto = $dados->codprodutoprojeto;
                        $filesVO->tipo = $fileClass->getExtension();
                        $filesVO->nome = $fotosCadastros->result[$i]->nome;
                        $filesVO->tamanho = $fileClass->getSize();
                        $filesVO->link = $this->imgToFile($fotosCadastros->getItem($i, 'fotogd'));

                        $obFiles = new Files();
                        $obFiles->inserirDadosAMF($filesVO);
                    }

                }
            }
        }

    }

}

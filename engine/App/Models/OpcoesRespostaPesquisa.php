<?php

class OpcoesRespostaPesquisa extends ADAO {

    public function listarDadosAMF(OpcoesRespostaPesquisaVO $dados)
    {
        $this->sql = " SELECT * FROM {$this->getSchema("opcoesrespostapesquisa")} WHERE reciclar = false ";

        if (!empty($dados->codperguntapesquisa)) {
            $this->sql .= " AND codperguntapesquisa = {$dados->codperguntapesquisa} ";
        }

        if (!empty($dados->codopcaorespostapesquisa)) {
            $this->sql .= " AND codopcaorespostapesquisa = {$dados->codopcaorespostapesquisa} ";
        }

        $this->sql .= " ORDER BY codopcaorespostapesquisa ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(OpcoesRespostaPesquisaVO $dados = NULL) {
        $obQuery = new QueryManager();

        $obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codopcaorespostapesquisa) AS codopcaorespostapesquisa 
												FROM {$obQuery->getSchema("opcoesrespostapesquisa")} p
												WHERE p.codperguntapesquisa is null 
												AND p.reciclar = true ");

        $obQuery -> setTable($obQuery -> getSchema("opcoesrespostapesquisa"));
        $obQuery -> setFieldAndValue("descricao", null);
        $obQuery -> setFieldAndValue("codperguntapesquisa", $dados -> codperguntapesquisa, QueryManager::$tipo_number);
        $obQuery -> setReturningFields(array("codopcaorespostapesquisa"));

        return $obQuery -> getNewCodeByInsert($obQuery -> getPreparedInsertStatement());
    }

    public function alterarDadosAMF(OpcoesRespostaPesquisaVO $dados) {

        // se houver virgula na descricao, entao entra em loop
        // para dividir as informacoes
        $par = $this -> utils -> getValParameter("opcresplimit");

        if ($par && !is_bool(strpos($dados -> descricao, $par))) {

            $arr = explode($par, $dados -> descricao);

            $obQuery = new QueryManager();
            $obQuery -> strartTransaction(__METHOD__);

            for ($i = 0; $i < getCounter($arr); $i++) {

                // somente se houver valor na descricao
                if (getCounter($arr) && strlen($arr[$i]) > 0) {

                    $obQuery = new QueryManager();

                    $dados -> codopcaorespostapesquisa = $this -> inserirDadosAMF($dados) -> codopcaorespostapesquisa;

                    $arr[$i] = trim(TrataCaracteres::caracteresParaBanco($arr[$i]));

                    $obQuery -> setTable($obQuery -> getSchema("opcoesrespostapesquisa"));
                    $obQuery -> setFieldAndValue("descricao", $arr[$i], QueryManager::$tipo_char);
                    $obQuery -> setFieldAndValue("inativar", $dados -> inativar);
                    $obQuery -> setFieldAndValue("reciclar", 'false');

                    $obQuery -> setFieldAndValueWhereCondition("codopcaorespostapesquisa", $dados -> codopcaorespostapesquisa);

                    $obQuery -> updateDados($obQuery -> getPreparedUpdateStatement());
                }
            }

            $obQuery = new QueryManager();
            $obQuery->commitTransaction(__METHOD__);

            return $obQuery -> getObjetoDados();

        } else {

            $obQuery = new QueryManager();

            $dados -> descricao = TrataCaracteres::caracteresParaBanco($dados -> descricao);

            $obQuery -> setTable($obQuery -> getSchema("opcoesrespostapesquisa"));
            $obQuery -> setFieldAndValue("descricao", $dados -> descricao, QueryManager::$tipo_char);
            $obQuery -> setFieldAndValue("inativar", $dados -> inativar);
            $obQuery -> setFieldAndValue("reciclar", 'false');

            $obQuery -> setFieldAndValueWhereCondition("codopcaorespostapesquisa", $dados -> codopcaorespostapesquisa);

            $obQuery -> updateDados($obQuery -> getPreparedUpdateStatement());

            return $obQuery -> getObjetoDados();
        }

    }

    public function deletarDadosAMF(OpcoesRespostaPesquisaVO $dados = NULL) {

        $obQuery = new QueryManager();
        $obQuery -> deleteDados(" DELETE FROM {$obQuery->getSchema("opcoesrespostapesquisa")}
            					  WHERE codopcaorespostapesquisa = {$dados->codopcaorespostapesquisa}  
            					  AND codperguntapesquisa = {$dados->codperguntapesquisa} ");

        return $obQuery -> getObjetoDados();

    }

    public function insertNew(OpcoesRespostaPesquisaVO $dados) {
        if (empty($dados->codopcaorespostapesquisa)) {
            $dados->codopcaorespostapesquisa = $this->inserirDadosAMF($dados)->codopcaorespostapesquisa;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codopcaorespostapesquisa", "codperguntapesquisa"));

        $this->alterarDadosAMF($dados);

        return $dados->codopcaorespostapesquisa;

    }
    public function excluir(OpcoesRespostaPesquisaVO $dados) {
        $dados->mandatoryProp(array("codopcaorespostapesquisa"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("opcoesrespostapesquisa")} WHERE codopcaorespostapesquisa = {$dados->codopcaorespostapesquisa} ");
    }

}

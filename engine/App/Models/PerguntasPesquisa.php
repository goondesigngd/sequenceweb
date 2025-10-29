<?php

class PerguntasPesquisa extends ADAO {

    public function listarDadosAMF(PerguntasPesquisasVO $dados)
    {
        $this->sql = " SELECT * FROM {$this->getSchema("perguntaspesquisa")} WHERE reciclar = false ";

        if (!empty($dados->codpesquisa)) {
            $this->sql .= " AND codpesquisa = {$dados->codpesquisa} ";
        }

        if (!empty($dados->codperguntapesquisa)) {
            $this->sql .= " AND codperguntapesquisa = {$dados->codperguntapesquisa} ";
        }

        $this->sql .= " ORDER BY ordenacao ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(PerguntasPesquisasVO $dados = NULL) {
        $obQuery = new QueryManager();

        $obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codperguntapesquisa) AS codperguntapesquisa 
												FROM {$obQuery->getSchema("perguntaspesquisa")} p
												WHERE p.pergunta is null 
												AND p.reciclar = true ");

        $obQuery -> setTable($obQuery -> getSchema("perguntaspesquisa"));
        $obQuery -> setFieldAndValue("pergunta", null);
        $obQuery -> setFieldAndValue("codpesquisa", $dados -> codpesquisa, QueryManager::$tipo_number);
        $obQuery -> setReturningFields(array("codperguntapesquisa"));

        return $obQuery -> getNewCodeByInsert($obQuery -> getPreparedInsertStatement());
    }

    public function alterarDadosAMF(PerguntasPesquisasVO $dados) {
        
        $obQuery = new QueryManager();

        $dados->pergunta = TrataCaracteres::caracteresParaBanco($dados->pergunta);

        $obQuery->setTable($obQuery->getSchema("perguntaspesquisa"));
        $obQuery->setFieldAndValue("tipo", $dados->tipo, QueryManager::$tipo_number);
        $obQuery->setFieldAndValue("pergunta", $dados->pergunta, QueryManager::$tipo_char);
        $obQuery->setFieldAndValue("valorminimo", $dados->valorminimo, QueryManager::$tipo_number, $this->emptyRec, true);
        $obQuery->setFieldAndValue("valormaximo", $dados->valormaximo, QueryManager::$tipo_number, $this->emptyRec, true);
        $obQuery -> setFieldAndValue("obrigatoria", $dados -> obrigatoria, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery -> setFieldAndValue("abreviacao", $dados -> abreviacao, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery -> setFieldAndValue("inativar", $dados -> inativar, QueryManager::$tipo_bool, $this->emptyRec);

        if(empty($dados->ordenacao)) {
            $vo = new PerguntasPesquisasVO();
            $vo->codpesquisa = $dados->codpesquisa;
            $model = new PerguntasPesquisa();
            $model->listarDadosAMF($vo);

            $obQuery->setFieldAndValue("ordenacao", getCounter($model->result) + 1, QueryManager::$tipo_number, $this->emptyRec, true);
        } else {
            $obQuery->setFieldAndValue("ordenacao", $dados->ordenacao, QueryManager::$tipo_number, $this->emptyRec, true);
        }

        $obQuery -> setFieldAndValue("reciclar", 'false');

        $obQuery -> setFieldAndValueWhereCondition("codperguntapesquisa", $dados -> codperguntapesquisa);

        $obQuery -> updateDados($obQuery -> getPreparedUpdateStatement());

        return $obQuery -> getObjetoDados();
    }

    public function deletarDadosAMF(PerguntasPesquisasVO $dados = NULL) {

        $obQuery = new QueryManager();
        $obQuery -> deleteDados(" DELETE FROM {$obQuery->getSchema("perguntaspesquisa")}
            					  WHERE codpesquisa = {$dados->codpesquisa}  
            					  AND codperguntapesquisa = {$dados->codperguntapesquisa} ");

        return $obQuery -> getObjetoDados();

    }

    public function insertNew(PerguntasPesquisasVO $dados) {
        if (empty($dados->codperguntapesquisa)) {
            $dados->codperguntapesquisa = $this->inserirDadosAMF($dados)->codperguntapesquisa;

            if (empty($dados->abreviacao)) {
                $dados->abreviacao = $dados->codperguntapesquisa;
            }
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codperguntapesquisa", "codpesquisa"));

        $this->alterarDadosAMF($dados);

        return $dados->codperguntapesquisa;

    }
    public function excluir(PerguntasPesquisasVO $dados) {
        $dados->mandatoryProp(array("codperguntapesquisa"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("perguntaspesquisa")} WHERE codperguntapesquisa = {$dados->codperguntapesquisa} ");
    }
    
}
<?php

class ClassificacoesProjetos extends ADAO
{

    public function listarDadosAMF(ClassificacoesProjetosVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->selectDados(" SELECT *FROM
								{$obQuery->getSchema("classificacoesprojetos")} c
								WHERE c.reciclar = false ");

        return $obQuery->getObjetoDados();
    }

    public function inserirDadosAMF(ClassificacoesProjetosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codclassificacaoprojeto) AS proximocodigo
												FROM {$obQuery->getSchema("classificacoesprojetos")} c
												WHERE c.descricao is null
												AND c.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("classificacoesprojetos")}(
            									codclassificacaoprojeto, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codclassificacaoprojeto),0)) AS proximocodigo
												FROM {$obQuery->getSchema("classificacoesprojetos")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(ClassificacoesProjetosVO $dados)
    {

        //$dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($this->getSchema("classificacoesprojetos"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codclassificacaoprojeto", $dados->codclassificacaoprojeto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(ClassificacoesProjetosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new ClassificacoesProjetosVO();
                $vo->codclassificacaoprojeto = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(ClassificacoesProjetosVO $dados)
    {

        $dados->mandatoryProp(array("codclassificacaoprojeto"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('classificacoesprojetos')}
								  WHERE codclassificacaoprojeto = {$dados->codclassificacaoprojeto} ");

    }

    /**
     * Load all records
     */
    public function getAll(ClassificacoesProjetosVO $dados = null)
    {

        $sql = " SELECT
                codclassificacaoprojeto as id,
                * " . $this->getFilter($dados);

        if (getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function toggleInativar(ClassificacoesProjetosVO $dados) {
        $dados->mandatoryProp(["codclassificacaoprojeto", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("classificacoesprojetos"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codclassificacaoprojeto", $dados->codclassificacaoprojeto, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(ClassificacoesProjetosVO $dados = null)
    {

        $sql = " SELECT count(codclassificacaoprojeto) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(ClassificacoesProjetosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('classificacoesprojetos')}
	            WHERE reciclar = false ";

        if (!empty($dados->codclassificacaoprojeto)) {
            $sql .= " AND codclassificacaoprojeto = {$dados->codclassificacaoprojeto} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        return $sql;

    }

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(ClassificacoesProjetosVO $dados)
    {
        $dados->mandatoryProp(array("descricao")); // WP

        $model = new ClassificacoesProjetos();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codclassificacaoprojeto)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codclassificacaoprojeto = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

}

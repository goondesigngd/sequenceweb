<?php

class GrupoTelefones extends ADAO {

	public function listarDadosAMF(GrupoTelefonesVO $dados = null) {

		$this -> sql = " SELECT * FROM {$this->getSchema("grupotelefones")} 
								WHERE reciclar = false
								ORDER BY descricao ASC ";

		parent::select($this -> sql);

		return parent::getObjetoDados();
	}

	public function inserirDadosAMF(GrupoTelefonesVO $dados = NULL) {

		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codgrupotelefone) AS proximocodigo 
												FROM {$obQuery->getSchema("grupotelefones")} p
												WHERE p.descricao is null 
												AND p.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("grupotelefones")}(
            									codgrupotelefone, descricao)
    											VALUES (null,null) ");

		$obQuery -> setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codgrupotelefone),0)) AS proximocodigo 
												FROM {$obQuery->getSchema("grupotelefones")} ");

		return $obQuery -> getCodigoRegistro();
	}

	public function alterarDadosAMF(GrupoTelefonesVO $dados) {

		$obQuery = new QueryManager();

		$obQuery -> setTable("grupotelefones");
        $obQuery -> setFieldAndValue("descricao", $dados -> descricao);
        
        if($dados->inativar) {
            $obQuery -> setFieldAndValue("inativar", $dados -> inativar);
        }
        
		$obQuery -> setFieldAndValue("reciclar", 'false');

		$obQuery -> setFieldAndValueWhereCondition("codgrupotelefone", $dados -> codgrupotelefone);

		$obQuery -> updateDados($obQuery -> getPreparedUpdateStatement());

		return $obQuery -> getObjetoDados();
	}

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(GrupoTelefonesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $grupotelefonesVO = new GrupoTelefonesVO();
                $grupotelefonesVO->codgrupotelefone = $dados->selects[$i];
                $this->excluir($grupotelefonesVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(GrupoTelefonesVO $dados)
    {

        $dados->mandatoryProp(array("codgrupotelefone"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('grupotelefones')}
									WHERE codgrupotelefone = {$dados->codgrupotelefone} ");

    }

    /**
     * Load all records
     */
    public function getAll(GrupoTelefonesVO $dados = null)
    {

        $sql = " SELECT
                codgrupotelefone as id,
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

    public function toggleInativar(GrupoTelefonesVO $dados) {
        $dados->mandatoryProp(["codgrupotelefone", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("grupotelefones"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codgrupotelefone", $dados->codgrupotelefone, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(GrupoTelefonesVO $dados = null)
    {

        $sql = " SELECT count(codgrupotelefone) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(GrupoTelefonesVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('grupotelefones')}
	            WHERE reciclar = false ";

        if (!empty($dados->codgrupotelefone)) {
            $sql .= " AND codgrupotelefone = {$dados->codgrupotelefone} ";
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
    public function insertNewBlock(GrupoTelefonesVO $dados)
    {

        $model = new GrupoTelefones();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codgrupotelefone)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codgrupotelefone = $model->inserirDadosAMF()->proximocodigo;

        }

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

}

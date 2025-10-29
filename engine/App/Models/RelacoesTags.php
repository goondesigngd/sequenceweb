<?php

class RelacoesTags extends ADAO
{

    public function listarDadosAMF(RelacoesTagsVO $dados)
    {

        $dados->mandatoryProp(array("codpublicacao"));

        $this->sql = " SELECT
                rt.*,
                (SELECT descricao FROM {$this->getSchema('tags')} where codtag = rt.codtag) as tag
		FROM {$this->getSchema('relacoestags')} rt
                WHERE rt.reciclar = false ";

        $this->sql .= " AND rt.codpublicacao = {$dados->codpublicacao} ";

        if (!empty($dados->codtag)) {
            $this->sql .= " AND rt.codtag = {$dados->codtag} ";
        }

        $this->sql .= " ORDER BY codtag ASC ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listDistinctToAPi(RelacoesTagsVO $dados)
    {

        $this->sql = " SELECT
						*
						FROM
						(SELECT
						DISTINCT ON (rt.codtag) codtag,
						rt.codpublicacao,
						rt.codproduto,
						rt.reciclar,
						(select descricao FROM {$this->getSchema('tags')} where codtag = rt.codtag limit 1) as tag
						FROM {$this->getSchema('relacoestags')} rt ) TB1
						WHERE reciclar = false ";

        if (!empty($dados->codtag)) {
            $this->sql .= " AND tb1.codtag = {$dados->codtag} ";
            $this->lock = false;
        }

        if (!empty($dados->codpublicacao)) {
            $this->sql .= " AND tb1.codpublicacao = {$dados->codpublicacao} ";
            $this->lock = false;
        }

        // Permite que venha todos, pois não é vinculado a página alguma
        if ($this->lock) {
            //    $this -> sql .= " AND codpublicacao = 0 ";
        }

        if (getCounter($dados->ordem) == 0) {
            $dados->ordem = array('tag' => 'ASC');
        }

        $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function listToApi(RelacoesTagsVO $dados)
    {

        $this->sql = " SELECT
						rt.codtag,
						rt.codpublicacao,
						rt.codproduto,
						rt.reciclar,
						(select descricao FROM {$this->getSchema('tags')} where codtag = rt.codtag limit 1) as tag
						FROM {$this->getSchema('relacoestags')} rt
						WHERE reciclar = false ";

        if (!empty($dados->codtag)) {
            $this->sql .= " AND rt.codtag = {$dados->codtag} ";
            $this->lock = false;
        }

        if (!empty($dados->codpublicacao)) {
            $this->sql .= " AND rt.codpublicacao = {$dados->codpublicacao} ";
            $this->lock = false;
        }

        // Permite que venha todos, pois não é vinculado a página alguma
        if ($this->lock) {
            //    $this -> sql .= " AND codpublicacao = 0 ";
        }

        if (getCounter($dados->ordem) == 0) {
            $dados->ordem = array('tag' => 'ASC');
        }

        $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite} ";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    // checa a existência de um nome de cliente para a mesma loja
    public function checkExistentTag(RelacoesTagsVO $dados)
    {

        $dados->mandatoryProp(array('codtag', 'codpublicacao'));

        $this->select("SELECT codrelacaotag
                    FROM {$this->getSchema('relacoestags')} ct
                    WHERE ct.codtag = {$dados->codtag}
                    AND  ct.codpublicacao = {$dados->codpublicacao} ");

        return ($this->countResults > 0);
    }

    public function inserirDadosAMF(RelacoesTagsVO $dados = null)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {

                $dados->codtag = $dados->selects[$i];

                if ($this->checkExistentTag($dados)) {
                    continue;
                }

                $dados->mandatoryProp(array("codtag", "codpublicacao"));

                $obQuery = new QueryManager();

                $obQuery->setTable($this->getSchema("relacoestags"));
                //$obQuery->setFieldAndValue("codrelacaotag", $dados->codrelacaotag, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("codtag", $dados->codtag, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("codpublicacao", $dados->codpublicacao, QueryManager::$tipo_number);
                $obQuery->setFieldAndValue("codproduto", $dados->codproduto, QueryManager::$tipo_number);

                $obQuery->setFieldAndValue("reciclar", 'false');

                $obQuery->setReturningFields(array("codrelacaotag"), array("proximocodigo"));

                //throw new SequenceException($obQuery -> getPreparedInsertStatement());

                $obQuery->getNewCodeByInsert($obQuery->getPreparedInsertStatement());
            }
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);
    }

    // public function alterarDadosAMF(RelacoesTagsVO $dados) {
    //
    // $obQuery = new QueryManager();
    // $obQuery -> updateDados("
    // UPDATE {$obQuery->getSchema('relacoestags')}   SET
    // inativar     =      {$dados->inativar},
    // reciclar     =  false
    // WHERE codrelacaotag = {$dados->codrelacaotag}
    // ");
    //
    // return $obQuery -> getObjetoDados();
    // }

    public function deletarDadosAMF(RelacoesTagsVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $relacoesTagsVO = new RelacoesTagsVO();
                $relacoesTagsVO->codrelacaotag = $dados->selects[$i];
                $this->deleteRow($relacoesTagsVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery -> commitTransaction(__METHOD__);
    }

    public function deleteRow(RelacoesTagsVO $dados)
    {

        //throw new SequenceException($dados -> codrelacaotag);

        $dados->mandatoryProp(array("codrelacaotag"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('relacoestags')}
								 WHERE codrelacaotag = {$dados->codrelacaotag} ");

    }

    // MÉTODOS SEQUENCE ANGULAR

	public function insertDados(RelacoesTagsVO $dados) {
		$obQuery = new QueryManager();

		$obQuery -> setSqlVerificaRegistroPerdido("SELECT MIN(codrelacaotag) AS proximocodigo
												FROM {$obQuery->getSchema("relacoestags")} a
												WHERE a.codpublicacao is null 
												AND a.reciclar = true ");

		$obQuery -> setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("relacoestags")} (
            									codpublicacao, codtag, reciclar)
    											VALUES ($dados->codpublicacao, $dados->codtag, false) ");

		$obQuery -> setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codrelacaotag),0)) AS proximocodigo
												FROM {$obQuery->getSchema("relacoestags")}  ");

		return $obQuery -> getCodigoRegistro();
	}

	public function updateDados(RelacoesTagsVO $dados) {

		$this -> setTable($this -> getSchema("relacoestags"));
		$this -> setFieldAndValue("codproduto", $dados -> codproduto, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("codpublicacao", $dados -> codpublicacao, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("codtag", $dados -> codtag, QueryManager::$tipo_number, $this -> emptyRec);
		$this -> setFieldAndValue("reciclar", 'false');

		$this -> setFieldAndValueWhereCondition("codrelacaotag", $dados -> codrelacaotag, QueryManager::$tipo_number);
		$this -> update($this -> getPreparedUpdateStatement());

		return $this -> getObjetoDados();
    }
    
    public function excluir(RelacoesTagsVO $dados) {
        $dados->mandatoryProp(array("codrelacaotag"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("relacoestags")}
									WHERE codrelacaotag = {$dados->codrelacaotag} ");
        //return $obQuery->getObjetoDados();
    }
    
    public function excluirPorPublicacao(RelacoesTagsVO $dados) {
        $dados->mandatoryProp(array("codpublicacao"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("relacoestags")}
									WHERE codpublicacao = {$dados->codpublicacao} ");
        //return $obQuery->getObjetoDados();
    }

}

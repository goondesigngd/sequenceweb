<?php

class TagsTicketsAtendimento extends ADAO
{

    public function listarDadosAMF(TagsTicketsAtendimentoVO $dados = null)
    {

        $sql = " SELECT
				 p.codtagticketatendimento as id,
                 p.*
				 FROM  {$this->getSchema('tagsticketsatendimento')} p
				 WHERE reciclar = false ";

        if (!empty($dados->codtagticketatendimento)) {
            $sql .= " AND codtagticketatendimento = {$dados->codtagticketatendimento} ";
        }

        $sql .= " ORDER BY descricao ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(TagsTicketsAtendimentoVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("tagsticketsatendimento")} l
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(TagsTicketsAtendimentoVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codtagticketatendimento) AS proximocodigo
												FROM " . $obQuery->getSchema('tagsticketsatendimento') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('tagsticketsatendimento') . "(
            									codtagticketatendimento, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codtagticketatendimento),0)) AS proximocodigo
												FROM  " . $obQuery->getSchema('tagsticketsatendimento'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(TagsTicketsAtendimentoVO $dados)
    {

        $obQuery = new QueryManager();

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($obQuery->getSchema("tagsticketsatendimento"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagticketatendimento", $dados->codtagticketatendimento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    public function insertNewBlock(TagsTicketsAtendimentoVO $dados)
    {

        $model = new TagsTicketsAtendimento();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codtagticketatendimento)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codtagticketatendimento = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        // $dados->inativar = 'false';

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(TagsTicketsAtendimentoVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new TagsTicketsAtendimentoVO();
                $vo->codtagticketatendimento = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(TagsTicketsAtendimentoVO $dados)
    {

        $dados->mandatoryProp(array("codtagticketatendimento"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('tagsticketsatendimento')}
								  WHERE codtagticketatendimento = {$dados->codtagticketatendimento} ");

    }

    /**
     * Load all records
     */
    public function getAll(TagsTicketsAtendimentoVO $dados = null)
    {

        $sql = " SELECT
                codtagticketatendimento as id,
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

    public function toggleInativar(TagsTicketsAtendimentoVO $dados)
    {
        $dados->mandatoryProp(["codtagticketatendimento", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("tagsticketsatendimento"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codtagticketatendimento", $dados->codtagticketatendimento, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(TagsTicketsAtendimentoVO $dados = null)
    {

        $sql = " SELECT count(codtagticketatendimento) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(TagsTicketsAtendimentoVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('tagsticketsatendimento')}
	            WHERE reciclar = false ";

        if (!empty($dados->codtagticketatendimento)) {
            $sql .= " AND codtagticketatendimento = {$dados->codtagticketatendimento} ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%' ";
        }

        if (!empty($dados->ids)) {
            $sql .= " AND codtagticketatendimento in ({$dados->ids}) ";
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

}

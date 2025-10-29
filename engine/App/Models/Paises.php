<?php

class Paises extends ADAO
{

    public function listarDadosAMF(PaisesVO $dados = null)
    {

        $obQuery = new QueryManager();

        $obQuery->selectDados(" SELECT * FROM {$obQuery->getSchema("paises")}
								WHERE reciclar = false
								ORDER BY descricao ASC ");

        return $obQuery->getObjetoDados();
    }

    public function inserirDadosAMF(PaisesVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codpais) AS proximocodigo
												FROM {$obQuery->getSchema("paises")} p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("paises")}(
            									codpais, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codpais),0)) AS proximocodigo
												FROM {$obQuery->getSchema("paises")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(PaisesVO $dados)
    {

        $this->setTable($this->getSchema("paises"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("sigla", $dados->sigla, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codigoarea", $dados->codigoarea, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codigopaisbacen", $dados->codigopaisbacen, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpais", $dados->codpais, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(PaisesVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $paisesVO = new PaisesVO();
                $paisesVO->codpais = $dados->selects[$i];
                $this->excluir($paisesVO);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(PaisesVO $dados)
    {

        $dados->mandatoryProp(array("codpais"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('paises')}
									WHERE codpais = {$dados->codpais} ");

    }

    /**
     * Load all records
     */
    public function getAll(PaisesVO $dados = null)
    {

        $sql = " SELECT
                codpais as id,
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

    public function toggleInativar(PaisesVO $dados) {
        $dados->mandatoryProp(["codpais", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("paises"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codpais", $dados->codpais, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(PaisesVO $dados = null)
    {

        $sql = " SELECT count(codpais) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(PaisesVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('paises')}
	            WHERE reciclar = false ";

        if (!empty($dados->codpais)) {
            $sql .= " AND codpais = {$dados->codpais} ";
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
    public function insertNewBlock(PaisesVO $dados)
    {

        $model = new Paises();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codpais)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codpais = $model->inserirDadosAMF()->proximocodigo;

        }

        $dados->mandatoryProp(array("descricao"));

        $model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

}

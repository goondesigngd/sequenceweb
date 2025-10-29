<?php

class Parametros extends ADAO
{

    /**
     * TIPOS
     */
    const TIPO_PARAMETRO = 1;
    const TIPO_FITRO = 2;
    const TIPO_SELECAO = 3;

    public function listarDadosAMF(ParametrosVO $dados = null)
    {

        $sql = " SELECT
					*
					FROM {$this->getSchema("parametros")}
					WHERE reciclar = false ";

        if (!empty($dados->parametro)) {
            $sql .= " AND parametro = '{$dados->parametro}'";
        }

        if (!empty($dados->valor)) {
            $sql .= " AND valor = '{$dados->valor}'";
        }

        if (!empty($dados->tipo)) {
            $sql .= " AND tipo = {$dados->tipo}";
        }

        if (!empty($dados->chave)) {
            $sql .= " AND chave = {$dados->chave}";
        }

        if (!empty($dados->inativar)) {
            $sql .= " AND inativar = {$dados->inativar}";
        }

        $sql .= " ORDER BY parametro ASC ";

        parent::select($sql);

        $arrRet = parent::getObjetoDados();

        /**
         * SE FOR PARAMETROS DE SELEÇAO ENTAO SERA TRATADO O CONTEUDO DO CAMPO VALOR
         */
        if ((getCounter($this->result) > 0) && (!empty($dados->tipo)) && ($dados->tipo == 3)) {

            $arrRet = array();
            //padrao "codparametro=tabela;"
            $arrObjSel = explode(";", $this->result[0]->valor);

            foreach ($arrObjSel as $key => $value) {
                if (trim($value) != "") {
                    $arrOp = explode("=", $value);

                    $std = new stdClass();
                    $std->codparametro = $arrOp[0];
                    $std->valor = $arrOp[1];
                    $arrRet[] = $std;
                }
            }
        }

        return $arrRet;
    }

    public function inserirDadosAMF(ParametrosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codparametro) AS proximocodigo
												FROM {$obQuery->getSchema("parametros")} p
												WHERE p.parametro is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("parametros")}(
            									codparametro, parametro)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codparametro),0)) AS proximocodigo
												FROM {$obQuery->getSchema("parametros")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(ParametrosVO $dados)
    {

        $dados->mandatoryProp(array("tipo", "codparametro"));

        $obQuery = new QueryManager();

        // valuda parametro de filtro
        if ($dados->tipo == Parametros::TIPO_FITRO) {
            if (!$this->utils->getValidatePatternFilterBrowser($dados->valor)) {
                throw new Exception("Filtro nao cumpre os requisitos [ campo=campo; ]");
            }
        }

        $dados->valor = TrataCaracteres::caracteresParaBancoHtml($dados->valor);
        $dados->parametro = TrataCaracteres::caracteresParaBanco($dados->parametro);

        $obQuery->setTable($obQuery->getSchema("parametros"));
        $obQuery->setFieldAndValue("parametro", $dados->parametro, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("tipo", $dados->tipo, QueryManager::$tipo_number, $this->emptyRec);
        $obQuery->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("chave", $dados->chave, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codparametro", $dados->codparametro, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(ParametrosVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new ParametrosVO();
                $vo->codparametro = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(ParametrosVO $dados)
    {

        $dados->mandatoryProp(array("codparametro"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('parametros')}
								  WHERE codparametro = {$dados->codparametro} ");

    }

    /**
     * Load all records
     */
    public function getAll(ParametrosVO $dados = null)
    {

        $sql = " SELECT
                codparametro as id,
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

    public function toggleInativar(ParametrosVO $dados)
    {
        $dados->mandatoryProp(["codparametro", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("parametros"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codparametro", $dados->codparametro, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(ParametrosVO $dados = null)
    {

        $sql = " SELECT count(codparametro) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(ParametrosVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('parametros')}
	            WHERE reciclar = false ";

        if (!empty($dados->codparametro)) {
            $sql .= " AND codparametro = {$dados->codparametro} ";
        }

        if (!empty($dados->tipo)) {
            $sql .= " AND tipo = {$dados->tipo} ";
        }

        if (!empty($dados->parametro)) {
            $sql .= " AND parametro ilike '%{$dados->parametro}%' ";
        }

        if (!empty($dados->valor)) {
            $sql .= " AND valor = '{$dados->valor}' ";
        }

        if (!empty($dados->chave)) {
            $sql .= " AND chave = '{$dados->chave}' ";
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
    public function insertNewBlock(ParametrosVO $dados)
    {

        $model = new Parametros();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codparametro)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codparametro = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        //$model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);

    }

    public function getParametro(ParametrosVO $dados)
    {

        if (empty($dados->parametro)) {
            throw new Exception("E necessário informar o parâmetro.");
        }

        $dados->parametro = trim($dados->parametro);

        $sql = " SELECT
                    *
                    FROM {$this->getSchema("parametros")}
                    WHERE reciclar = false AND inativar = false
                    AND tipo = 1 ";

        $sql .= " AND lower(parametro) = lower('{$dados->parametro}') ";

        $sql .= " LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

    public function getParametroPorChave(ParametrosVO $dados)
    {

        if (empty($dados->chave)) {
            throw new Exception("E necessário informar uma chave de parâmetro.");
        }

        $dados->chave = trim($dados->chave);

        $sql = " SELECT
                    *
                    FROM {$this->getSchema("parametros")}
                    WHERE reciclar = false AND inativar = false
                    AND tipo = 1 ";

        $sql .= " AND lower(chave) = lower('{$dados->chave}') ";

        //$sql .= " LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

}

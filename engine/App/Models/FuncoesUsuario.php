<?php

class FuncoesUsuario extends ADAO
{

    public function listarDadosAMF(FuncoesUsuarioVO $dados = null)
    {
        $sql = " SELECT
					codfuncaousuario AS id, *
					FROM {$this->getSchema("funcoesusuario")}
					WHERE reciclar = false ";

        if (!empty($dados->funcname)) {
            $sql .= " AND funcname = '{$dados->funcname}'";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ilike '%{$dados->descricao}%'";
        }

        if (!empty($dados->codfuncaousuario)) {
            $sql .= " AND codfuncaousuario = {$dados->codfuncaousuario}";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $sql .= " ORDER BY descricao DESC";
        }

        if (!empty($dados->limite)) {
            $sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $sql .= " OFFSET {$dados->offset}";
        }

        parent::select($sql);

        return  parent::getObjetoDados();

    }

    public function inserirDadosAMF(FuncoesUsuarioVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codfuncaousuario) AS proximocodigo
												FROM {$obQuery->getSchema("funcoesusuario")} p
												WHERE p.funcname is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO {$obQuery->getSchema("funcoesusuario")}(
            									codfuncaousuario, funcname)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codfuncaousuario),0)) AS proximocodigo
												FROM {$obQuery->getSchema("funcoesusuario")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(FuncoesUsuarioVO $dados)
    {

        $dados->mandatoryProp(array("descricao", "codfuncaousuario"));

        $obQuery = new QueryManager();

        // valuda funcname de filtro
        // if ($dados->tipo == Parametros::TIPO_FITRO) {
        //     if (!$this->utils->getValidatePatternFilterBrowser($dados->valor)) {
        //         throw new Exception("Filtro nao cumpre os requisitos [ campo=campo; ]");
        //     }
        // }

        $dados->valor = TrataCaracteres::caracteresParaBancoHtml($dados->valor);
        $dados->funcname = TrataCaracteres::caracteresParaBanco($dados->funcname);

        $obQuery->setTable($obQuery->getSchema("funcoesusuario"));
        $obQuery->setFieldAndValue("funcname", $dados->funcname, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("valor", $dados->valor, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $obQuery->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $obQuery->setFieldAndValue("reciclar", 'false');

        $obQuery->setFieldAndValueWhereCondition("codfuncaousuario", $dados->codfuncaousuario, QueryManager::$tipo_number);

        $obQuery->updateDados($obQuery->getPreparedUpdateStatement());

    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(FuncoesUsuarioVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $vo = new FuncoesUsuarioVO();
                $vo->codfuncaousuario = $dados->selects[$i];
                $this->excluir($vo);
            }
        } else {
            $this->excluir($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function excluir(FuncoesUsuarioVO $dados)
    {

        $dados->mandatoryProp(array("codfuncaousuario"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM  {$obQuery->getSchema('funcoesusuario')}
								  WHERE codfuncaousuario = {$dados->codfuncaousuario} ");

    }

    /**
     * Load all records
     */
    public function getAll(FuncoesUsuarioVO $dados = null)
    {

        $sql = " SELECT
                codfuncaousuario as id,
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

    public function toggleInativar(FuncoesUsuarioVO $dados) {
        $dados->mandatoryProp(["codfuncaousuario", "inativar"]);
        
        $this->forceFieldsEmpty();
        
        $this->setTable($this->getSchema("funcoesusuario"));
        
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codfuncaousuario", $dados->codfuncaousuario, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());
        
        return $dados;
    }

    /**
     * Load record just to count
     */
    public function countData(FuncoesUsuarioVO $dados = null)
    {

        $sql = " SELECT count(codfuncaousuario) " . $this->getFilter($dados);

        parent::select($sql);

        return parent::getObjetoDados();
    }

    /**
     * Filter SQL
     */
    public function getFilter(FuncoesUsuarioVO $dados = null)
    {

        $sql = " FROM  {$this->getSchema('funcoesusuario')}
	            WHERE reciclar = false ";

        if (!empty($dados->codfuncaousuario)) {
            $sql .= " AND codfuncaousuario = {$dados->codfuncaousuario} ";
        }

        if (!empty($dados->funcname)) {
            $sql .= " AND funcname ilike '%{$dados->funcname}%' ";
        }

        if (!empty($dados->valor)) {
            $sql .= " AND valor = '{$dados->valor}' ";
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
    public function insertNewBlock(FuncoesUsuarioVO $dados)
    {

        $model = new FuncoesUsuario();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codfuncaousuario)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codfuncaousuario = $model->inserirDadosAMF($dados)->proximocodigo;

        }

        //$model->forceFieldsEmpty(false);
        $model->alterarDadosAMF($dados);
        return $model->result;
    }

    public function getFuncao(FuncoesUsuarioVO $dados)
    {

        $dados->mandatoryProp(array("funcname"));

        $dados->funcname = trim($dados->funcname);

        $sql = " SELECT
                    *
                    FROM {$this->getSchema("funcoesusuario")}
                    WHERE reciclar = false 
                    AND inativar = false 
                    AND lower(funcname) = lower('{$dados->funcname}') ";

        $sql .= " LIMIT 1 ";

        parent::select($sql);

        return parent::getObjetoDados();

    }

}

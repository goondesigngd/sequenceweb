<?php

class RecursosInterface extends ADAO
{

    public function listarDadosAMF(RecursosInterfaceVO $dados = null)
    {
        $sql = " SELECT codrecursointerface AS id, * FROM  {$this->getSchema('recursosinterface')}  WHERE 1=1 ";

        if (!empty($dados->codrecursointerface)) {
            $sql .= " AND codrecursointerface = {$dados->codrecursointerface} ";
        }

        if (!empty($dados->nomerota)) {
            $sql .= " AND nomerota = '{$dados->nomerota}' ";
        }

        if (!empty($dados->descricao)) {
            $sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $sql .= " AND inativar = true ";
            } else {
                $sql .= " AND inativar = false ";
            }
        }

        $sql .= " ORDER BY codrecursointerface ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(RecursosInterfaceVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codrecursointerface) AS proximocodigo
												FROM " . $obQuery->getSchema('recursosinterface') . " a
												WHERE a.descricao is null
												AND a.nomerota is null ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('recursosinterface') . "(
            									codrecursointerface, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codrecursointerface),0)) AS proximocodigo
                                                FROM  " . $obQuery->getSchema('recursosinterface'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(RecursosInterfaceVO $dados)
    {
        $obQuery = new QueryManager();

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($obQuery->getSchema("recursosinterface"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("nomerota", $dados->nomerota, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("tipoacao", $dados->tipoacao, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("script", $dados->script, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codefront", $dados->codefront, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codrecursointerface", $dados->codrecursointerface, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(RecursosInterfaceVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $RecursosInterfaceVO = new RecursosInterfaceVO();
                $RecursosInterfaceVO->codrecursointerface = $dados->selects[$i];
                $this->deleteRow($RecursosInterfaceVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function deleteRow(RecursosInterfaceVO $dados)
    {

        $dados->mandatoryProp(array("codrecursointerface"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('recursosinterface')}
									WHERE codrecursointerface = {$dados->codrecursointerface} ");

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(RecursosInterfaceVO $dados)
    {
        if (empty($dados->codrecursointerface)) {
            $dados->codrecursointerface = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "nomerota", "codrecursointerface", "tipoacao"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(RecursosInterfaceVO $dados)
    {
        $dados->mandatoryProp(array("codrecursointerface"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("recursosinterface")} WHERE codrecursointerface = {$dados->codrecursointerface} ");
    }

    public function toggleInativar(RecursosInterfaceVO $dados)
    {
        $dados->mandatoryProp(["codrecursointerface", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("recursosinterface"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codrecursointerface", $dados->codrecursointerface, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(RecursosInterfaceVO $dados = null)
    {
        $this->sql = "SELECT count(codrecursointerface) FROM {$this->getSchema("recursosinterface")} WHERE 1=1 ";

        if (!empty($dados->codrecursointerface)) {
            $this->sql .= " AND codrecursointerface = {$dados->codrecursointerface} ";
        }

        if (!empty($dados->nomerota)) {
            $this->sql .= " AND nomerota = '{$dados->nomerota}' ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND inativar = true ";
            } else {
                $this->sql .= " AND inativar = false ";
            }
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

}

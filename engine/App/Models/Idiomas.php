<?php

class Idiomas extends ADAO
{

    public function listarDadosAMF(IdiomasVO $dados = null)
    {
        $sql = " SELECT codidioma AS id, * FROM  {$this->getSchema('idiomas')}  WHERE reciclar = false ";

        if (!empty($dados->codidioma)) {
            $sql .= " AND codidioma = {$dados->codidioma} ";
        }

        if (!empty($dados->sigla)) {
            $sql .= " AND sigla = '{$dados->sigla}' ";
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

        $sql .= " ORDER BY codidioma ASC ";

        parent::select($sql);

        return parent::getObjetoDados();
    }

    public function listToServices(IdiomasVO $dados)
    {

        $this->sql = " SELECT  *
						FROM {$this->getSchema("idiomas")} l
						WHERE inativar = false
						AND reciclar = false ";

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(idiomasVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido("SELECT MIN(codidioma) AS proximocodigo
												FROM " . $obQuery->getSchema('idiomas') . " a
												WHERE a.descricao is null
												AND a.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" 	INSERT INTO  " . $obQuery->getSchema('idiomas') . "(
            									codidioma, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo("SELECT (COALESCE(MAX(codidioma),0)) AS proximocodigo
                                                FROM  " . $obQuery->getSchema('idiomas'));

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(IdiomasVO $dados)
    {
        $obQuery = new QueryManager();

        $dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));

        $this->setTable($obQuery->getSchema("idiomas"));
        $this->setFieldAndValue("descricao", $dados->descricao);
        $this->setFieldAndValue("sigla", $dados->sigla);
        $this->setFieldAndValue("inativar", $dados->inativar);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codidioma", $dados->codidioma, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    /**
     * Funcao usada pelo flex
     */
    public function deletarDadosAMF(IdiomasVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->strartTransaction(__METHOD__);

        if ($dados->countSelects() > 0) {
            for ($i = 0; $i < $dados->countSelects(); $i++) {
                $IdiomasVO = new IdiomasVO();
                $IdiomasVO->codidioma = $dados->selects[$i];
                $this->deleteRow($IdiomasVO);
            }
        } else {
            $this->deleteRow($dados);
        }

        $obQuery = new QueryManager();
        $obQuery->commitTransaction(__METHOD__);

    }

    public function deleteRow(IdiomasVO $dados)
    {

        $dados->mandatoryProp(array("codidioma"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('idiomas')}
									WHERE codidioma = {$dados->codidioma} ");

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(IdiomasVO $dados)
    {
        if (empty($dados->codidioma)) {
            $dados->codidioma = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "sigla", "codidioma"));

        $this->alterarDadosAMF($dados);

        return $dados;

    }

    public function excluir(IdiomasVO $dados)
    {
        $dados->mandatoryProp(array("codidioma"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("idiomas")} WHERE codidioma = {$dados->codidioma} ");
    }

    public function toggleInativar(IdiomasVO $dados)
    {
        $dados->mandatoryProp(["codidioma", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("idiomas"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codidioma", $dados->codidioma, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(IdiomasVO $dados = null)
    {
        $this->sql = "SELECT count(codidioma) FROM {$this->getSchema("idiomas")} WHERE 1=1 ";

        if (!empty($dados->codidioma)) {
            $this->sql .= " AND codidioma = {$dados->codidioma} ";
        }

        if (!empty($dados->sigla)) {
            $this->sql .= " AND sigla = '{$dados->sigla}' ";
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

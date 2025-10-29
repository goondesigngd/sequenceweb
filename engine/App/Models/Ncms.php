<?php

class Ncms extends ADAO
{

    public function listarDadosAMF(NcmsVO $dados = null)
    {
        $this->sql = " SELECT codncm as id, * FROM {$this->getSchema('ncms')}
				WHERE reciclar = false ";

        if (!empty($dados->codncm)) {
            $this->sql .= " AND codncm = {$dados->codncm} ";
        }

        if (!empty($dados->ncm)) {
            $this->sql .= " AND ncm ILIKE '%{$dados->ncm}%' ";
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

        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY descricao ASC";
        }

        if (!empty($dados->limite)) {
            $this->sql .= " LIMIT {$dados->limite}";
        }

        if (!empty($dados->offset)) {
            $this->sql .= " OFFSET {$dados->offset}";
        }

        parent::select($this->sql);

        return parent::getObjetoDados();
    }

    public function inserirDadosAMF(NcmsVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codncm) AS proximocodigo
												FROM {$obQuery->getSchema("ncms")} p
												WHERE p.descricao is null
												AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema("ncms")}(
            									codncm, descricao)
    											VALUES (null,null) ");

        $obQuery->setSqlRecuperaProximoCodigo(" SELECT (COALESCE(MAX(codncm),0)) AS proximocodigo
												FROM {$obQuery->getSchema("ncms")} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(NcmsVO $dados)
    {

        //$dados->descricao = trim(TrataCaracteres::caracteresParaBanco($dados->descricao));
        //$dados->ncm = trim($dados->ncm);

        $this->setTable($this->getSchema("ncms"));
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("ncm", $dados->ncm, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codncm", $dados->codncm, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(NcmsVO $dados)
    {

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("ncms")}
								WHERE codncm = {$dados->codncm} ");

        return $obQuery->getObjetoDados();

    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewNcms(NcmsVO $dados)
    {
        if (empty($dados->codncm)) {
            $dados->codncm = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "ncm", "codncm"));

        $this->alterarDadosAMF($dados);

        return $dados->codncm;

    }
    public function excluir(NcmsVO $dados)
    {
        $dados->mandatoryProp(array("codncm"));

        $obQuery = new QueryManager();

        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("ncms")}
									WHERE codncm = {$dados->codncm} ");
        //return $obQuery->getObjetoDados();
    }

    public function toggleInativar(NcmsVO $dados)
    {
        $dados->mandatoryProp(["codncm", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("ncms"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codncm", $dados->codncm, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(NcmsVO $dados = null)
    {

        $this->sql = "SELECT count(codncm) FROM {$this->getSchema("ncms")} WHERE reciclar = false ";

        if (!empty($dados->codncm)) {
            $this->sql .= " AND codncm = {$dados->codncm} ";
        }

        if (!empty($dados->ncm)) {
            $this->sql .= " AND ncm ILIKE '%{$dados->ncm}%' ";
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

    /**
     * Insert or update pagians by ID does not send notify to admin
     * @param Variable type of ItensOpenCartVO
     */
    public function insertNewBlock(NcmsVO $dados)
    {

        $model = new Ncms();

        $model->lastOperation = QueryManager::$update_op;

        if (empty($dados->codncm)) {

            $model->lastOperation = QueryManager::$insert_op;
            $dados->codncm = $model->inserirDadosAMF()->proximocodigo;

            if (empty($dados->descricao)) {
                $dados->descricao = $dados->ncm;
            }

        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "ncm"));
        $model->alterarDadosAMF($dados);

        return $dados;
    }

}

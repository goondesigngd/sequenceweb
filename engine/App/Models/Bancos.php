<?php

class Bancos extends ADAO
{

    public function listarDadosAMF(BancosVO $dados = null)
    {
        $this->sql = " SELECT codbanco as id, * FROM {$this->getSchema('bancos')}
				WHERE reciclar = false ";

        if (!empty($dados->codbanco)) {
            $this->sql .= " AND codbanco = {$dados->codbanco} ";
        }

        if (!empty($dados->codigo)) {
            $this->sql .= " AND codigo ILIKE '%{$dados->codigo}%' ";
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

    public function inserirDadosAMF(BairrosVO $dados = null)
    {
        $obQuery = new QueryManager();

        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codbanco) AS proximocodigo FROM {$obQuery->getSchema('bancos')} p WHERE p.descricao IS NULL AND p.reciclar = true ");

        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO {$obQuery->getSchema('bancos')} (codbanco, descricao) VALUES (null, null) ");

        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codbanco),0)) AS proximocodigo FROM {$obQuery->getSchema('bancos')} ");

        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(BancosVO $dados)
    {

        $this->setTable($this->getSchema("bancos"));

        $this->setFieldAndValue("codigo", $dados->codigo, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("dv", $dados->dv, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("codgatewaypagamento", $dados->codgatewaypagamento, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("mensagemboleto", $dados->mensagemboleto, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("diascancelamentoboleto", $dados->diascancelamentoboleto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipomultaboleto", $dados->tipomultaboleto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("percmultaboleto", $dados->percmultaboleto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valormultaboleto", $dados->valormultaboleto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("tipomoraboleto", $dados->tipomoraboleto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("percmoraboleto", $dados->percmoraboleto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("valormoraboleto", $dados->valormoraboleto, QueryManager::$tipo_number, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codbanco", $dados->codbanco, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

    }

    public function deletarDadosAMF(BancosVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema('bancos')} WHERE codbanco = {$dados->codbanco} ");
        return $obQuery->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNewBancos(BancosVO $dados)
    {
        if (empty($dados->codbanco)) {
            $dados->codbanco = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("codigo", "descricao", "dv", "codbanco"));

        $this->alterarDadosAMF($dados);

        return $dados->codbanco;

    }
    public function excluir(BancosVO $dados)
    {
        $dados->mandatoryProp(array("codbanco"));
        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("bancos")} WHERE codbanco = {$dados->codbanco} ");
    }

    public function toggleInativar(BancosVO $dados)
    {
        $dados->mandatoryProp(["codbanco", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("bancos"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);
        $this->setFieldAndValue("reciclar", 'false');

        $this->setFieldAndValueWhereCondition("codbanco", $dados->codbanco, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(BancosVO $dados = null)
    {
        $this->sql = "SELECT count(codbanco) FROM {$this->getSchema("bancos")} WHERE reciclar = false ";

        if (!empty($dados->codbanco)) {
            $this->sql .= " AND codbanco = {$dados->codbanco} ";
        }

        if (!empty($dados->codigo)) {
            $this->sql .= " AND codigo ILIKE '%{$dados->codigo}%' ";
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

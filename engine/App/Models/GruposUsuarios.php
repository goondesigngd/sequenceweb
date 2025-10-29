<?php

class GruposUsuarios extends ADAO
{

    public function listarDadosAMF(GruposUsuarioVO $dados = null)
    {
        $this->sql = " SELECT
        gu.codgrupousuario as id,
        (SELECT count(codgrupousuario) FROM {$this->getSchema("concessoespermissoesgrupousuario")} WHERE codgrupousuario = gu.codgrupousuario ) AS totalpermissoes,
        *
        FROM {$this->getSchema('gruposusuario')} gu
        WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND gu.codgrupousuario = {$dados->id} ";
        }

        if (!empty($dados->codgrupousuario)) {
            $this->sql .= " AND gu.codgrupousuario = {$dados->codgrupousuario} ";
        }

        if (!empty($dados->descricao)) {
            $this->sql .= " AND gu.descricao ILIKE '%{$dados->descricao}%' ";
        }

        // Inativos
        if (isset($dados->inativar)) {
            if ($this->getBoolean($dados->inativar)) {
                $this->sql .= " AND gu.inativar = true ";
            } else {
                $this->sql .= " AND gu.inativar = false ";
            }
        }
        if (isset($dados->ordem) && getCounter($dados->ordem) > 0) {
            $this->sql .= $this->queryManager->getPreparedOrder($dados->ordem);
        } else {
            $this->sql .= " ORDER BY gu.descricao ASC";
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

    public function inserirDadosAMF(GruposUsuarioVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(codgrupousuario) AS proximocodigo FROM {$obQuery->getSchema('gruposusuario')} i WHERE i.descricao is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('gruposusuario')}(codgrupousuario, descricao) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(codgrupousuario),0)) AS proximocodigo FROM {$obQuery->getSchema('gruposusuario')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(GruposUsuarioVO $dados)
    {
        $this->setTable($this->getSchema("gruposusuario"));

        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codgrupousuario", $dados->codgrupousuario, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(GruposUsuarioVO $dados)
    {
        if (empty($dados->codgrupousuario)) {
            $dados->codgrupousuario = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "codgrupousuario"));

        $this->alterarDadosAMF($dados);

        return $dados->codgrupousuario;

    }

    public function excluir(GruposUsuarioVO $dados)
    {
        $dados->mandatoryProp(array("codgrupousuario"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("gruposusuario")} WHERE codgrupousuario = {$dados->codgrupousuario} ");
    }

    public function toggleInativar(GruposUsuarioVO $dados)
    {
        $dados->mandatoryProp(["codgrupousuario", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("gruposusuario"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("codgrupousuario", $dados->codgrupousuario, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(GruposUsuarioVO $dados = null)
    {
        $this->sql = "SELECT count(codgrupousuario) FROM {$this->getSchema("gruposusuario")} WHERE 1=1 ";

        if (!empty($dados->id)) {
            $this->sql .= " AND codgrupousuario = {$dados->id} ";
        }

        if (!empty($dados->codgrupousuario)) {
            $this->sql .= " AND codgrupousuario = {$dados->codgrupousuario} ";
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

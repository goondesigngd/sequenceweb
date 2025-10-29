<?php

class DeficienciaPacientes extends ADAO
{

    public function listarDadosAMF(DeficienciaPacientesVO $dados = null)
    {
        $this->sql = " SELECT coddeficienciapaciente as id, * FROM {$this->getSchema('deficienciapacientes')} WHERE 1=1 ";

        if (!empty($dados->coddeficienciapaciente)) {
            $this->sql .= " AND coddeficienciapaciente = {$dados->coddeficienciapaciente} ";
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

    public function inserirDadosAMF(DeficienciaPacientesVO $dados = null)
    {
        $obQuery = new QueryManager();
        $obQuery->setSqlVerificaRegistroPerdido(" SELECT MIN(coddeficienciapaciente) AS proximocodigo FROM {$obQuery->getSchema('deficienciapacientes')} i WHERE i.descricao is null ");
        $obQuery->setSqlGeraProximoCodigo(" INSERT INTO  {$obQuery->getSchema('deficienciapacientes')}(coddeficienciapaciente, descricao) VALUES (null,null) ");
        $obQuery->setSqlRecuperaProximoCodigo("	SELECT (COALESCE(MAX(coddeficienciapaciente),0)) AS proximocodigo FROM {$obQuery->getSchema('deficienciapacientes')} ");
        return $obQuery->getCodigoRegistro();
    }

    public function alterarDadosAMF(DeficienciaPacientesVO $dados)
    {
        $this->setTable($this->getSchema("deficienciapacientes"));

        $this->setFieldAndValue("descricao", $dados->descricao, QueryManager::$tipo_char, $this->emptyRec);
        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddeficienciapaciente", $dados->coddeficienciapaciente, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $this->getObjetoDados();
    }

    // MÉTODOS SEQUENCE ANGULAR
    public function insertNew(DeficienciaPacientesVO $dados)
    {
        if (empty($dados->coddeficienciapaciente)) {
            $dados->coddeficienciapaciente = $this->inserirDadosAMF()->proximocodigo;
        }

        if (empty($dados->inativar)) {
            $dados->inativar = 'f';
        }

        $dados->mandatoryProp(array("descricao", "coddeficienciapaciente"));

        $this->alterarDadosAMF($dados);

        return $dados->coddeficienciapaciente;

    }

    public function excluir(DeficienciaPacientesVO $dados)
    {
        $dados->mandatoryProp(array("coddeficienciapaciente"));

        $obQuery = new QueryManager();
        $obQuery->deleteDados(" DELETE FROM {$obQuery->getSchema("deficienciapacientes")} WHERE coddeficienciapaciente = {$dados->coddeficienciapaciente} ");
    }

    public function toggleInativar(DeficienciaPacientesVO $dados)
    {
        $dados->mandatoryProp(["coddeficienciapaciente", "inativar"]);

        $this->forceFieldsEmpty();

        $this->setTable($this->getSchema("deficienciapacientes"));

        $this->setFieldAndValue("inativar", $dados->inativar, QueryManager::$tipo_bool, $this->emptyRec);

        $this->setFieldAndValueWhereCondition("coddeficienciapaciente", $dados->coddeficienciapaciente, QueryManager::$tipo_number);

        $this->update($this->getPreparedUpdateStatement());

        return $dados;
    }

    public function countData(DeficienciaPacientesVO $dados = null)
    {
        $this->sql = "SELECT count(coddeficienciapaciente) FROM {$this->getSchema("deficienciapacientes")} WHERE 1=1 ";

        if (!empty($dados->coddeficienciapaciente)) {
            $this->sql .= " AND coddeficienciapaciente = {$dados->coddeficienciapaciente} ";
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
